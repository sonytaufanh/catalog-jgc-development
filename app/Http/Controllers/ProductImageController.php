<?php

namespace App\Http\Controllers;

use App\Models\ProductImage;
use Illuminate\Http\Request;

class ProductImageController extends Controller
{
    public function manageImages($parentId)
    {
        $images = ProductImage::where('parent_id', $parentId)->orderBy('position')->get();
        return view('manage_product.images', compact('images', 'parentId'));
    }
}
