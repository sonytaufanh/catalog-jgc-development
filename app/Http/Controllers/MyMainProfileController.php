<?php

namespace App\Http\Controllers;

use App\Models\MySlider;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MyMainProfileController extends Controller
{
    public function index()
    {
        $sliders = MySlider::orderBy('order')->get()->map(function ($slider) {
            $slider->full_img_path = 'storage/' . $slider->image;
            return $slider;
        });

        $products = Product::with(['detail', 'price'])
            ->where('status', 'published')
            ->get()
            ->map(function ($product) {
                $detail = $product->detail;
                $price = $product->price;

                $product->luas_tanah = $detail->luas_tanah ?? ($detail ? ($detail->land_length * $detail->land_width) : 0);
                $product->luas_bangunan = $detail->luas_bangunan ?? ($detail ? ($detail->building_length * $detail->building_width) : 0);
                $product->bedroom = $detail->bedroom ?? 0;
                $product->bedroom_bonus = $detail->bedroom_bonus ?? 0;
                $product->bathroom = $detail->bathroom ?? 0;
                $product->bathroom_bonus = $detail->bathroom_bonus ?? 0;
                $product->carport = $detail->carport ?? 0;
                $product->view_direction = $detail->view_direction ?? null;
                $product->stock_status = $detail->stock_status ?? 'available';
                $product->kitchen = $detail->kitchen ?? 0;
                $product->floor = $detail->floor ?? null;
                $product->living_room = $detail->living_room ?? 0;
                $product->living_room_bonus = $detail->living_room_bonus ?? 0;
                $product->is_visible = $detail->is_visible ?? 1;

                // ✅ FIX: Baca kolom promo dari database.
                // Jika isinya "BEST_DEAL" atau "BEST_DEAL||teks", maka is_promo = true.
                // Jika kosong atau teks biasa, maka is_promo = false.
                $promoValue = $product->promo ?? '';
                $product->is_promo = str_starts_with($promoValue, 'BEST_DEAL');

                $product->property_type = 'Perumahan';
                $product->price_prefix = 'Mulai dari';
                $product->price_formatted = $price ? 'Rp ' . number_format($price->price, 0, ',', '.') : null;

                // Nama tampil: Cluster - Tipe - Blok/Unit
                $product->display_name = $product->parent_name . ' - ' . $product->category_name;
                if (!empty($product->block_unit)) {
                    $product->display_name .= ' - ' . $product->block_unit;
                }

                $clusterSlug = Str::slug($product->parent_name);
                $titleSlug = $product->slug ?? $product->uuid;
                $product->full_slug = $clusterSlug . '/' . $titleSlug;

                $images = ProductImage::where('parent_id', $product->uuid)
                    ->where(function($q) { $q->where('type', '!=', 'fasad')->orWhereNull('type'); })
                    ->orderBy('position')->get();
                $product->images = $images->map(function ($img) {
                    return ['full_image_path' => asset('storage/' . $img->image)];
                })->toArray();

                return $product;
            });

        return view('catalog.index', compact('sliders', 'products'));
    }
}
