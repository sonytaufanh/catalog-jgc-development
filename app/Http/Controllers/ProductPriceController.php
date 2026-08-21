<?php

namespace App\Http\Controllers;

use App\Models\ProductPrice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ProductPriceController extends Controller
{
    // ✅ FIX #4: Controller ini sebelumnya memanggil API eksternal (URL_BE)
    // yang menyebabkan form "Harga Produk" gagal submit jika backend API tidak aktif.
    // Sekarang langsung ke database lokal, konsisten dengan ManageProductController.
    public function updatePriceFe(Request $request, $parentId, $id)
    {
        $request->validate([
            'price_prefix' => 'nullable|string|max:100',
            'price'        => 'required|numeric|min:0',
        ]);

        $productPrice = ProductPrice::where('parent_id', $id)->first();

        if ($productPrice) {
            $productPrice->update([
                'prefix'     => $request->price_prefix,
                'price'      => $request->price,
                'updated_by' => Auth::id(),
            ]);
        } else {
            ProductPrice::create([
                'parent_id'  => $id,
                'prefix'     => $request->price_prefix,
                'price'      => $request->price,
                'created_by' => Auth::id(),
            ]);
        }

        return redirect('cms/manage-product?returned=1')
            ->with('success', 'Harga berhasil diupdate!');
    }
}
