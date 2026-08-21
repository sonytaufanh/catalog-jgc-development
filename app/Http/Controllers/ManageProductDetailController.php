<?php

namespace App\Http\Controllers;

use App\Models\ProductDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ManageProductDetailController extends Controller
{
    // ✅ FIX #7: Controller ini sebelumnya memanggil API eksternal (URL_BE)
    // sehingga form "Facilities and Product Information" gagal submit
    // jika backend API tidak jalan. Sekarang langsung ke DB lokal.

    public function index(Request $request, $parent_id)
    {
        $productDetails = ProductDetail::where('parent_id', $parent_id)->get();
        return view('manage_product_details.index', compact('productDetails', 'parent_id'));
    }

    public function storeOrUpdate(Request $request, $parent_id)
    {
        $data = $request->validate([
            'floor'                 => 'nullable|string|max:50',
            'electricity'           => 'nullable|string|max:50',
            'land_length'           => 'nullable|numeric|min:0',
            'land_width'            => 'nullable|numeric|min:0',
            'building_length'       => 'nullable|numeric|min:0',
            'building_width'        => 'nullable|numeric|min:0',
            'bedroom'               => 'nullable|integer|min:0',
            'bedroom_bonus'         => 'nullable|integer|min:0',
            'bathroom'              => 'nullable|integer|min:0',
            'bathroom_bonus'        => 'nullable|integer|min:0',
            'garage'                => 'nullable|integer|min:0',
            'garage_bonus'          => 'nullable|integer|min:0',
            'kitchen'               => 'nullable|integer|min:0',
            'kitchen_bonus'         => 'nullable|integer|min:0',
            'living_room'           => 'nullable|integer|min:0',
            'living_room_bonus'     => 'nullable|integer|min:0',
            'additional_room'       => 'nullable|integer|min:0',
            'additional_room_bonus' => 'nullable|integer|min:0',
            'map_embed_code'        => 'nullable|string',
        ]);

        $data['updated_by'] = Auth::id();

        $detail = ProductDetail::where('parent_id', $parent_id)->first();

        if ($detail) {
            $detail->update($data);
        } else {
            $data['parent_id']   = $parent_id;
            $data['created_by']  = Auth::id();
            ProductDetail::create($data);
        }

        return redirect('cms/manage-product?returned=1')
            ->with('success', 'Detail produk berhasil disimpan!');
    }

    public function destroy(Request $request, $parent_id)
    {
        try {
            ProductDetail::where('parent_id', $parent_id)->delete();
            return back()->with('success', 'Product Detail deleted successfully');
        } catch (\Exception $e) {
            Log::error('Error deleting product detail', ['error' => $e->getMessage()]);
            return back()->with('error', 'Error during delete: ' . $e->getMessage());
        }
    }

    public function updateVisibility(Request $request, $parentId, $id)
    {
        $request->validate([
            'is_visible' => 'nullable|boolean',
        ]);

        $detail = ProductDetail::where('parent_id', $id)->first();

        if ($detail) {
            $detail->update(['is_visible' => $request->input('is_visible', 0)]);
        }

        return redirect('cms/manage-product?returned=1')
            ->with('success', 'Visibilitas produk berhasil diupdate!');
    }
}
