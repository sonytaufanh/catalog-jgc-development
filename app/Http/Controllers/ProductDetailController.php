<?php

namespace App\Http\Controllers;

use App\Helpers\Killa;
use App\Models\FasilitasTransaction;
use App\Models\Product;
use App\Models\ProductDetail;
use App\Models\ProductImage;
use App\Models\ProductPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use stdClass;

class ProductDetailController extends Controller
{
    public function show(Request $request, $clusterSlug, $titleSlug)
    {
        // Cari produk berdasarkan slug
        $product = Product::with(['detail', 'price'])
            ->where('slug', $titleSlug)
            ->orWhere('slug', 'LIKE', '%' . $titleSlug . '%')
            ->first();

        if (!$product) {
            return redirect('/')->with('error', 'Produk tidak ditemukan');
        }

        $detail = $product->detail;
        $price = $product->price;

        // Build $typeDetail
        $typeDetail = new stdClass();
        $typeDetail->id = $product->uuid;
        $typeDetail->name_en = $product->category_name;
        $typeDetail->name_id = $product->category_name;
        $typeDetail->luas_tanah = $detail->luas_tanah ?? ($detail ? ($detail->land_length * $detail->land_width) : 0);
        $typeDetail->luas_bangunan = $detail->luas_bangunan ?? ($detail ? ($detail->building_length * $detail->building_width) : 0);
        $typeDetail->bedroom = $detail->bedroom ?? 0;
        $typeDetail->bedroom_bonus = $detail->bedroom_bonus ?? 0;
        $typeDetail->bathroom = $detail->bathroom ?? 0;
        $typeDetail->bathroom_bonus = $detail->bathroom_bonus ?? 0;
        $typeDetail->kitchen = $detail->kitchen ?? 0;
        $typeDetail->kitchen_bonus = $detail->kitchen_bonus ?? 0;
        $typeDetail->living_room = $detail->living_room ?? 0;
        $typeDetail->living_room_bonus = $detail->living_room_bonus ?? 0;
        $typeDetail->garage = $detail->garage ?? 0;
        $typeDetail->floor = $detail->floor ?? 0;
        $typeDetail->electricity = $detail->electricity ?? 0;
        $typeDetail->furnish = $detail->furnished ?? null;
        $typeDetail->sumber_air = $detail->sumber_air ?? null;
        $typeDetail->view_direction = $detail->view_direction ?? null;
        $typeDetail->tower = $detail->tower ?? null;
        $typeDetail->balkon = $detail->balkon ?? null;
        $typeDetail->parkir = $detail->parkir ?? null;
        $typeDetail->parkir_bayar = $detail->parkir_bayar ?? null;
        $typeDetail->ruang_keluarga = $detail->ruang_keluarga ?? 0;
        $typeDetail->ruang_usaha = $detail->ruang_usaha ?? 0;
        $typeDetail->carport = $detail->carport ?? 0;
        $typeDetail->luas_unit = $detail->luas_unit ?? 0;
        $typeDetail->panjang_tanah = $detail->panjang_tanah ?? 0;
        $typeDetail->lebar_tanah = $detail->lebar_tanah ?? 0;
        $typeDetail->kontur_tanah = $detail->kontur_tanah ?? null;
        $typeDetail->bentuk_tanah = $detail->bentuk_tanah ?? null;
        $typeDetail->building_length = $detail->building_length ?? 0;
        // Ambil logo cluster dari Cluster table (bukan dari product detail)
        $cluster = \App\Models\Cluster::where('id', $product->cluster_id)->first();
        $logoPath = $cluster->logo_path ?? ($detail->cluster_logo_path ?? null);
        if (!empty($logoPath)) {
            $typeDetail->cluster_logo_path = str_starts_with($logoPath, 'http') ? $logoPath : asset($logoPath);
        } else {
            $typeDetail->cluster_logo_path = null;
        }
        $typeDetail->cluster_icon_path = null;

        // Build $product properties
        $product->name = $product->parent_name;
        $product->display_name = $product->parent_name . ' - ' . $product->category_name;
        if (!empty($product->block_unit)) {
            $product->display_name .= ' - ' . $product->block_unit;
        }
        $product->propertyTypeName = 'Perumahan';

        // Cluster data
        $product->cluster_description = $cluster->description ?? '';
        // Parse promo dari kolom 'promo' di tabel products
        $promoRaw = $product->getRawOriginal('promo') ?? $product->promo ?? null;
        $promoText = null;
        if (!empty($promoRaw)) {
            if (str_starts_with($promoRaw, 'BEST_DEAL||')) {
                $promoText = substr($promoRaw, strlen('BEST_DEAL||'));
            } elseif ($promoRaw !== 'BEST_DEAL') {
                $promoText = $promoRaw;
            }
        }
        $product->promo_text = $promoText ?? '';
        $product->promos = [];
        $product->parent_id = $product->uuid;
        $product->child_id = $product->uuid;

        // Price
        if ($price) {
            $priceObj = new stdClass();
            $priceObj->prefix = 'Mulai dari';
            $priceObj->formatted_price = number_format($price->price, 0, ',', '.');
            $product->price = $priceObj;
        } else {
            $product->price = null;
        }

        // Build $productInformationDetail
        $productInformationDetail = $detail;

        // Build $facilitiesTransaction — ambil dari cluster level
        $clusterId = $product->cluster_id;
        $facilitiesTransaction = collect();
        if ($clusterId) {
            $facilitiesTransaction = FasilitasTransaction::with('fasilitas')
                ->where('parent_id', (string) $clusterId)
                ->get();
        }
        // Fallback: jika cluster level kosong, coba dari product level (legacy)
        if ($facilitiesTransaction->isEmpty()) {
            $facilitiesTransaction = FasilitasTransaction::with('fasilitas')
                ->where('parent_id', $product->uuid)
                ->get();
        }

        // Build $productImages
        $images = ProductImage::where('parent_id', $product->uuid)->where(function($q) {
            $q->where('type', '!=', 'fasad')->orWhereNull('type');
        })->orderBy('position')->get();
        $productImages = $images->map(function ($img) {
            $obj = new stdClass();
            $obj->full_img_path = asset('storage/' . $img->image);
            $obj->type = $img->type;
            $obj->from = 'local';
            return $obj;
        })->toArray();

        // Convert to array of objects
        $productImages = array_map(function ($item) {
            return (object) $item;
        }, $productImages);

        // Build $fasadImages
        $fasadImages = ProductImage::where('parent_id', $product->uuid)
            ->where('type', 'fasad')
            ->orderBy('position')
            ->get()
            ->map(function ($img) {
                $obj = new stdClass();
                $obj->full_img_path = asset('storage/' . $img->image);
                $obj->label = $img->description ?? '';
                return $obj;
            });

        $category = $cluster->category ?? 'perumahan';

        return view('catalog.detail', compact(
            'product',
            'typeDetail',
            'productInformationDetail',
            'facilitiesTransaction',
            'productImages',
            'fasadImages',
            'category'
        ));
    }

    public function getDetailInformation(Request $request)
    {
        $response = new stdClass();
        $response->information = 0;

        $productInfo = ProductDetail::where('parent_id', $request->id)->first();

        if ($productInfo != null) {
            $response->information = $productInfo;
            $response->floor = $productInfo->floor ?? 0;
        }

        return Killa::responseSuccessWithMetaAndResult(200, 1, 'Success', $response);
    }

    public function update(Request $request, $productId)
    {
        $request->validate([
            'is_visible' => 'nullable|boolean',
        ]);

        $product = ProductDetail::findOrFail($productId);
        $product->is_visible = $request->input('is_visible', 0);
        $product->save();

        return response()->json(['status' => 'success', 'message' => 'Product visibility updated successfully']);
    }
}
