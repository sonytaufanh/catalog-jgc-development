<?php

namespace App\Http\Controllers;

use App\Models\Cluster;
use App\Models\Fasilitas;
use App\Models\FasilitasTransaction;
use App\Models\Product;
use App\Models\ProductDetail;
use App\Models\ProductImage;
use App\Models\ProductPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ClusterController extends Controller
{
    /**
     * List all clusters (Products main page)
     */
    public function index()
    {
        $clusters = Cluster::withCount('products')->orderBy('name')->get();
        return view('manage_product.clusters', compact('clusters'));
    }

    /**
     * Create cluster form
     */
    public function create()
    {
        $fasilitas = Fasilitas::all();
        return view('manage_product.cluster_create', compact('fasilitas'));
    }

    /**
     * Store new cluster
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:perumahan,apartemen,komersil,kavling',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,webp,svg|max:2048',
            'status' => 'required|in:draft,published',
        ]);

        $data = [
            'name' => $request->name,
            'category' => $request->category,
            'description' => $request->description,
            'status' => $request->status,
            'created_by' => Auth::id(),
        ];

        if ($request->hasFile('logo')) {
            $data['logo_path'] = 'storage/' . $request->file('logo')->store('cluster-logos', 'public');
        }

        $cluster = Cluster::create($data);

        // Save fasilitas
        if ($request->has('fasilitas')) {
            foreach ($request->fasilitas as $fId) {
                FasilitasTransaction::create([
                    'parent_id' => (string) $cluster->id,
                    'fasilitas_id' => $fId,
                    'created_by' => Auth::id(),
                ]);
            }
        }

        return redirect('cms/manage-product')->with('success', 'Cluster berhasil dibuat.');
    }

    /**
     * Show units within a cluster
     */
    public function show($id)
    {
        $cluster = Cluster::findOrFail($id);
        $products = Product::with('price')->where('cluster_id', $id)->orderBy('category_name')->get();
        return view('manage_product.cluster_detail', compact('cluster', 'products'));
    }

    /**
     * Edit cluster
     */
    public function edit($id)
    {
        $cluster = Cluster::findOrFail($id);
        $fasilitas = Fasilitas::all();
        $selectedFasilitas = FasilitasTransaction::where('parent_id', (string) $id)->pluck('fasilitas_id')->toArray();
        return view('manage_product.cluster_edit', compact('cluster', 'fasilitas', 'selectedFasilitas'));
    }

    /**
     * Update cluster
     */
    public function update(Request $request, $id)
    {
        $cluster = Cluster::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:perumahan,apartemen,komersil,kavling',
            'description' => 'nullable|string',
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,webp,svg|max:2048',
            'status' => 'required|in:draft,published',
        ]);

        $cluster->name = $request->name;
        $cluster->category = $request->category;
        $cluster->description = $request->description;
        $cluster->status = $request->status;

        if ($request->hasFile('logo')) {
            $cluster->logo_path = 'storage/' . $request->file('logo')->store('cluster-logos', 'public');
        }

        $cluster->save();

        // Update fasilitas
        FasilitasTransaction::where('parent_id', (string) $id)->delete();
        if ($request->has('fasilitas')) {
            foreach ($request->fasilitas as $fId) {
                FasilitasTransaction::create([
                    'parent_id' => (string) $id,
                    'fasilitas_id' => $fId,
                    'created_by' => Auth::id(),
                ]);
            }
        }

        // Also update parent_name on all products in this cluster
        Product::where('cluster_id', $id)->update(['parent_name' => $request->name]);

        return redirect('cms/manage-product/cluster/' . $id)->with('success', 'Cluster berhasil diperbarui.');
    }

    /**
     * Delete cluster
     */
    public function destroy($id)
    {
        $cluster = Cluster::findOrFail($id);

        // Delete all products and their related data
        $products = Product::where('cluster_id', $id)->get();
        foreach ($products as $product) {
            ProductDetail::where('parent_id', $product->uuid)->delete();
            ProductPrice::where('parent_id', $product->uuid)->delete();
            ProductImage::where('parent_id', $product->uuid)->delete();
            FasilitasTransaction::where('parent_id', $product->uuid)->delete();
            $product->delete();
        }

        FasilitasTransaction::where('parent_id', (string) $id)->delete();
        $cluster->delete();

        return redirect('cms/manage-product')->with('success', 'Cluster beserta seluruh unit berhasil dihapus.');
    }

    /**
     * Create unit within cluster
     */
    public function createUnit($clusterId)
    {
        $cluster = Cluster::findOrFail($clusterId);
        $fasilitas = Fasilitas::all();
        return view('manage_product.unit_create', compact('cluster', 'fasilitas'));
    }

    /**
     * Store new unit
     */
    public function storeUnit(Request $request, $clusterId)
    {
        $cluster = Cluster::findOrFail($clusterId);

        $request->validate([
            'category_name' => 'required|string|max:255',
            'block_unit' => 'nullable|string|max:100',
            'status' => 'required|in:draft,published',
            'images' => 'required|array|min:1',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
            'fasad_images' => 'nullable|array',
            'fasad_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'images.required' => 'Gambar unit wajib diisi minimal 1.',
            'images.min' => 'Gambar unit wajib diisi minimal 1.',
        ]);

        $product = Product::create([
            'cluster_id' => $cluster->id,
            'parent_name' => $cluster->name,
            'category_name' => $request->category_name,
            'block_unit' => $request->block_unit,
            'description' => $cluster->description,
            'promo' => $this->buildPromo($request),
            'status' => $request->status,
        ]);

        // Detail
        $detailFields = $request->only([
            'floor', 'electricity', 'luas_tanah', 'luas_bangunan', 'luas_unit',
            'panjang_tanah', 'lebar_tanah', 'building_length',
            'bedroom', 'bedroom_bonus', 'bathroom', 'bathroom_bonus',
            'garage', 'garage_bonus', 'carport',
            'kitchen', 'kitchen_bonus', 'living_room', 'living_room_bonus',
            'ruang_keluarga', 'ruang_usaha',
            'additional_room', 'additional_room_bonus',
            'sumber_air', 'furnished', 'view_direction',
            'tower', 'balkon', 'parkir', 'parkir_bayar',
            'kontur_tanah', 'bentuk_tanah', 'stock_status', 'map_embed_code',
        ]);
        // Ensure numeric fields default to 0 instead of null
        $numericFields = ['floor', 'electricity', 'luas_tanah', 'luas_bangunan', 'luas_unit',
            'panjang_tanah', 'lebar_tanah', 'building_length',
            'bedroom', 'bedroom_bonus', 'bathroom', 'bathroom_bonus',
            'garage', 'garage_bonus', 'carport',
            'kitchen', 'kitchen_bonus', 'living_room', 'living_room_bonus',
            'ruang_keluarga', 'ruang_usaha', 'additional_room', 'additional_room_bonus'];
        foreach ($numericFields as $f) {
            $detailFields[$f] = $detailFields[$f] ?? 0;
        }
        $detailFields['parent_id'] = $product->uuid;
        $detailFields['created_by'] = Auth::id();
        ProductDetail::create($detailFields);

        // Price
        if ($request->filled('price')) {
            ProductPrice::create([
                'parent_id' => $product->uuid,
                'prefix' => $request->prefix,
                'price' => str_replace(['.', ','], '', $request->price),
                'created_by' => Auth::id(),
            ]);
        }

        // Images
        if ($request->hasFile('images')) {
            $pos = 1;
            foreach ($request->file('images') as $image) {
                ProductImage::create([
                    'parent_id' => $product->uuid,
                    'image' => $image->store('product-images', 'public'),
                    'type' => 'exterior',
                    'position' => $pos++,
                    'created_by' => Auth::id(),
                ]);
            }
        }

        // Fasad Images
        if ($request->hasFile('fasad_images')) {
            $pos = 1;
            foreach ($request->file('fasad_images') as $image) {
                ProductImage::create([
                    'parent_id' => $product->uuid,
                    'image' => $image->store('product-images', 'public'),
                    'type' => 'fasad',
                    'position' => $pos++,
                    'created_by' => Auth::id(),
                ]);
            }
        }

        return redirect('cms/manage-product/cluster/' . $clusterId)->with('success', 'Unit berhasil ditambahkan.');
    }

    private function buildPromo(Request $request): ?string
    {
        $isBestDeal = $request->has('is_best_deal');
        $promoText = trim($request->promo_text ?? '');

        if ($isBestDeal && $promoText !== '') {
            return 'BEST_DEAL||' . $promoText;
        } elseif ($isBestDeal) {
            return 'BEST_DEAL';
        } elseif ($promoText !== '') {
            return $promoText;
        }
        return null;
    }
}
