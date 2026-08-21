<?php

namespace App\Http\Controllers;

use App\Models\MySlider;
use App\Models\Product;
use App\Models\Fasilitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __construct()
    {
    }

    public function index()
    {
        return redirect('/admin');
    }

    public function admin()
    {
        $totalProducts = Product::count();
        $totalPublished = Product::where('status', 'published')->count();
        $totalDraft = Product::where('status', '!=', 'published')->count();
        $totalBanners = MySlider::count();
        $totalFasilitas = Fasilitas::count();

        $recentProducts = Product::with('price')
            ->orderBy('updated_at', 'desc')
            ->take(5)
            ->get();

        return view('home.admin', compact(
            'totalProducts',
            'totalPublished',
            'totalDraft',
            'totalBanners',
            'totalFasilitas',
            'recentProducts'
        ));
    }
}
