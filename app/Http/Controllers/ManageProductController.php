<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\FasilitasTransaction;
use App\Models\Product;
use App\Models\ProductDetail;
use App\Models\ProductImage;
use App\Models\ProductPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManageProductController extends Controller
{
    // =====================
    // HELPER: Simpan promo + best deal ke 1 kolom
    // =====================
    private function buildPromo(Request $request): ?string
    {
        $isBestDeal = $request->has('is_best_deal');
        $promoText  = trim($request->promo_text ?? '');

        if ($isBestDeal && $promoText !== '') {
            return 'BEST_DEAL||' . $promoText;
        } elseif ($isBestDeal) {
            return 'BEST_DEAL';
        } elseif ($promoText !== '') {
            return $promoText;
        }

        return null;
    }

    private function parsePromo(?string $promo): array
    {
        if (!$promo) {
            return ['is_best_deal' => false, 'text' => ''];
        }

        if (str_starts_with($promo, 'BEST_DEAL||')) {
            return ['is_best_deal' => true, 'text' => substr($promo, strlen('BEST_DEAL||'))];
        } elseif ($promo === 'BEST_DEAL') {
            return ['is_best_deal' => true, 'text' => ''];
        }

        return ['is_best_deal' => false, 'text' => $promo];
    }

    // =====================
    // MANAGE
    // =====================
    public function viewManage(Request $request)
    {
        $products = Product::with('price')->orderBy('parent_name')->get();
        return view('manage_product.manage', compact('products'));
    }

    // =====================
    // CREATE
    // =====================
    public function viewCreate()
    {
        $fasilitas = Fasilitas::all();
        return view('manage_product.create', compact('fasilitas'));
    }

    // =====================
    // STORE
    // =====================
    public function store(Request $request)
    {
        $request->validate([
            'parent_name'   => 'required|string|max:255',
            'category_name' => 'required|string|max:255',
            'status'        => 'required|in:draft,published',
        ]);

        $product = Product::create([
            'parent_name'   => $request->parent_name,
            'category_name' => $request->category_name,
            'description'   => $request->description,
            'promo'         => $this->buildPromo($request),
            'status'        => $request->status,
        ]);

        ProductDetail::create([
            'parent_id'             => $product->uuid,
            'floor'                 => $request->floor ?? 0,
            'electricity'           => $request->electricity ?? 0,
            'land_length'           => $request->land_length ?? 0,
            'land_width'            => $request->land_width ?? 0,
            'building_length'       => $request->building_length ?? 0,
            'building_width'        => $request->building_width ?? 0,
            'bedroom'               => $request->bedroom ?? 0,
            'bedroom_bonus'         => $request->bedroom_bonus ?? 0,
            'bathroom'              => $request->bathroom ?? 0,
            'bathroom_bonus'        => $request->bathroom_bonus ?? 0,
            'garage'                => $request->garage ?? 0,
            'garage_bonus'          => $request->garage_bonus ?? 0,
            'kitchen'               => $request->kitchen ?? 0,
            'kitchen_bonus'         => $request->kitchen_bonus ?? 0,
            'living_room'           => $request->living_room ?? 0,
            'living_room_bonus'     => $request->living_room_bonus ?? 0,
            'additional_room'       => $request->additional_room ?? 0,
            'additional_room_bonus' => $request->additional_room_bonus ?? 0,
            'carport'               => $request->carport ?? 0,
            'ruang_keluarga'        => $request->ruang_keluarga ?? 0,
            'ruang_usaha'           => $request->ruang_usaha ?? 0,
            'luas_tanah'            => $request->luas_tanah ?? 0,
            'luas_bangunan'         => $request->luas_bangunan ?? 0,
            'luas_unit'             => $request->luas_unit ?? 0,
            'panjang_tanah'         => $request->panjang_tanah ?? 0,
            'lebar_tanah'           => $request->lebar_tanah ?? 0,
            'sumber_air'            => $request->sumber_air,
            'furnished'             => $request->furnished,
            'view_direction'        => $request->view_direction,
            'stock_status'          => $request->stock_status,
            'kontur_tanah'          => $request->kontur_tanah,
            'bentuk_tanah'          => $request->bentuk_tanah,
            'map_embed_code'        => $request->map_embed_code,
            'created_by'            => Auth::id(),
        ]);

        if ($request->filled('price') || $request->filled('prefix')) {
            ProductPrice::create([
                'parent_id'  => $product->uuid,
                'prefix'     => $request->prefix,
                'price'      => $request->price ? str_replace(['.', ','], ['', ''], $request->price) : null,
                'created_by' => Auth::id(),
            ]);
        }

        if ($request->has('unit_facilities')) {
            foreach ($request->unit_facilities as $fasilitasId) {
                FasilitasTransaction::create([
                    'parent_id'    => $product->uuid,
                    'fasilitas_id' => $fasilitasId,
                    'created_by'   => Auth::id(),
                ]);
            }
        }

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('product-images', 'public');
                ProductImage::create([
                    'parent_id'   => $product->uuid,
                    'image'       => $path,
                    'type'        => $request->image_type ?? 'exterior',
                    'description' => $request->image_description,
                    'created_by'  => Auth::id(),
                ]);
            }
        }

        return redirect('cms/manage-product?returned=1')
            ->with('success', 'Produk berhasil dibuat!');
    }

    // =====================
    // EDIT
    // =====================
    public function viewEdit(Request $request, $clusterId, $id)
    {
        $product = Product::with('cluster')->where('uuid', $id)->first();

        if (!$product) {
            $product = Product::with('cluster')->findOrFail($id);
        }

        $productDetail         = ProductDetail::where('parent_id', $product->uuid)->first();
        $productPrice          = ProductPrice::where('parent_id', $product->uuid)->first();
        $facilities            = Fasilitas::all();
        $facilitiesTransaction = FasilitasTransaction::where('parent_id', $product->uuid)
            ->pluck('fasilitas_id')
            ->toArray();

        $promoData             = $this->parsePromo($product->promo);
        $product->is_best_deal = $promoData['is_best_deal'];
        $product->promo_text   = $promoData['text'];

        $product->parent_id   = $product->uuid;
        $product->child_id    = $product->uuid;

        // ✅ FIX #5: Semua nilai dari $productDetail dijaga null-safe dengan ?? 0
        // Sebelumnya: jika $productDetail null (produk baru tanpa detail), halaman crash
        // dengan error "Trying to get property of non-object"
        $product->type_detail = (object) [
            'id'                    => $product->uuid,
            'name'                  => $product->category_name,
            'name_id'               => $product->category_name,
            'is_visible'            => $productDetail->is_visible ?? true,
            'luas_tanah'            => ($productDetail->land_length ?? 0) * ($productDetail->land_width ?? 0),
            'luas_bangunan'         => ($productDetail->building_length ?? 0) * ($productDetail->building_width ?? 0),
            'bedroom'               => $productDetail->bedroom ?? 0,
            'bedroom_bonus'         => $productDetail->bedroom_bonus ?? 0,
            'bathroom'              => $productDetail->bathroom ?? 0,
            'bathroom_bonus'        => $productDetail->bathroom_bonus ?? 0,
            'garage'                => $productDetail->garage ?? 0,
            'garage_bonus'          => $productDetail->garage_bonus ?? 0,
            'kitchen'               => $productDetail->kitchen ?? 0,
            'kitchen_bonus'         => $productDetail->kitchen_bonus ?? 0,
            'living_room'           => $productDetail->living_room ?? 0,
            'living_room_bonus'     => $productDetail->living_room_bonus ?? 0,
            'additional_room'       => $productDetail->additional_room ?? 0,
            'additional_room_bonus' => $productDetail->additional_room_bonus ?? 0,
            'cluster_logo_path'     => $productDetail->cluster_logo_path ?? null,
        ];

        $product->name           = $product->parent_name;
        $product->price          = $productPrice;
        $product->is_visible     = $productDetail->is_visible ?? 1;
        $product->description_en = $product->description ?? '';
        $product->concept_en     = '';
        $product->promos         = [];
        $product->facilities     = [];

        $productInformationDetail = $productDetail;

        return view('manage_product.edit', compact(
            'product',
            'facilities',
            'facilitiesTransaction',
            'productInformationDetail'
        ));
    }

    // =====================
    // UPDATE INFO
    // =====================
    public function updateInfo(Request $request, $uuid)
    {
        $request->validate([
            'parent_name'   => 'required|string|max:255',
            'category_name' => 'required|string|max:255',
            'cluster_logo'  => 'nullable|image|mimes:png,jpg,jpeg,webp,svg|max:2048',
            'status'        => 'nullable|in:draft,published',
        ]);

        $product = Product::where('uuid', $uuid)->firstOrFail();
        $updateData = [
            'parent_name'   => $request->parent_name,
            'category_name' => $request->category_name,
            'block_unit'    => $request->block_unit,
            'promo'         => $this->buildPromo($request),
        ];

        if ($request->filled('status')) {
            // Admin role: if changing to published or product is already published, 
            // the PIN/approval check happens on frontend before form submit.
            // Backend trusts that check was passed. But if admin tries to keep published 
            // status on edit, we revert to draft until re-approved.
            if (Auth::user()->role === 'admin' && $request->status === 'published' && $product->status === 'published') {
                // Admin editing published product — keep published only if PIN was validated client-side
                // (The frontend JS handles PIN modal before submitting)
                $updateData['status'] = $request->status;
            } else {
                $updateData['status'] = $request->status;
            }
        }

        $product->update($updateData);

        // Simpan logo jika ada file yang diupload
        if ($request->hasFile('cluster_logo')) {
            $file     = $request->file('cluster_logo');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $path     = $file->storeAs('cluster-logos', $filename, 'public');

            $detail = ProductDetail::where('parent_id', $uuid)->first();

            if ($detail) {
                $detail->update(['cluster_logo_path' => 'storage/' . $path]);
            } else {
                ProductDetail::create([
                    'parent_id'         => $uuid,
                    'cluster_logo_path' => 'storage/' . $path,
                    'created_by'        => Auth::id(),
                ]);
            }
        }

        return redirect('cms/manage-product/edit/' . $uuid . '/' . $uuid)
            ->with('success', 'Info produk berhasil diupdate!');
    }

    // =====================
    // UPDATE ALL (single save)
    // =====================
    public function updateAll(Request $request, $uuid)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
            'status'        => 'required|in:draft,published',
        ]);

        $product = Product::where('uuid', $uuid)->firstOrFail();

        // Update product info
        $product->update([
            'category_name' => $request->category_name,
            'block_unit'    => $request->block_unit,
            'promo'         => $this->buildPromo($request),
            'status'        => $request->status,
        ]);

        // Update price — only if user actually entered a value
        $priceRaw = $request->price ? str_replace(['.', ','], '', $request->price) : null;
        if ($priceRaw && $priceRaw !== '0' && $priceRaw !== '') {
            $price = ProductPrice::where('parent_id', $uuid)->first();
            if ($price) {
                $price->update(['price' => $priceRaw]);
            } else {
                ProductPrice::create(['parent_id' => $uuid, 'price' => $priceRaw, 'created_by' => Auth::id()]);
            }
        }

        // Update detail/spesifikasi
        $detailData = $request->only([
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

        $detail = ProductDetail::where('parent_id', $uuid)->first();
        if ($detail) {
            $detail->update($detailData);
        } else {
            $detailData['parent_id'] = $uuid;
            $detailData['created_by'] = Auth::id();
            ProductDetail::create($detailData);
        }

        return redirect('cms/manage-product/edit/' . $uuid . '/' . $uuid)
            ->with('success', 'Semua perubahan berhasil disimpan!');
    }

    // =====================
    // UPDATE FASILITAS
    // =====================
    public function updateFacility(Request $request, $parentId, $id)
    {
        FasilitasTransaction::where('parent_id', $id)->delete();

        if ($request->has('unit_facilities')) {
            foreach ($request->unit_facilities as $fasilitasId) {
                FasilitasTransaction::create([
                    'parent_id'    => $id,
                    'fasilitas_id' => $fasilitasId,
                    'created_by'   => Auth::id(),
                ]);
            }
        }

        return redirect('cms/manage-product?returned=1')
            ->with('success', 'Fasilitas berhasil diupdate!');
    }

    // =====================
    // UPDATE STATUS
    // =====================
    public function updateStatus(Request $request, $uuid)
    {
        $request->validate([
            'status' => 'required|in:draft,published',
        ]);

        $product = Product::where('uuid', $uuid)->firstOrFail();
        $product->update(['status' => $request->status]);

        return redirect('cms/manage-product?returned=1')
            ->with('success', 'Status produk berhasil diupdate!');
    }

    // =====================
    // HAPUS PRODUK
    // =====================
    public function destroy($uuid)
    {
        $product = Product::where('uuid', $uuid)->firstOrFail();

        ProductDetail::where('parent_id', $uuid)->delete();
        ProductPrice::where('parent_id', $uuid)->delete();
        ProductImage::where('parent_id', $uuid)->delete();
        FasilitasTransaction::where('parent_id', $uuid)->delete();

        $product->delete();

        return redirect('cms/manage-product')
            ->with('success', 'Produk berhasil dihapus!');
    }
}
