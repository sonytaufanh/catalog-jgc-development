<?php

namespace App\Http\Controllers;

use App\Models\MySlider;
use Illuminate\Http\Request;

class MyProfileSliderController extends Controller
{
    public function manageSlider(Request $request)
    {
        $datas = MySlider::orderBy('order')->get();
        return view('slider.manage', compact('datas'));
    }

    public function viewEdit(Request $request, $id)
    {
        $data = MySlider::findOrFail($id);
        $totalBanners = MySlider::count();
        return view('slider.edit', compact('data', 'totalBanners'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'order' => 'required|integer|min:1',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'image.max' => 'Ukuran foto banner maksimal 5MB.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
        ]);

        $slider = MySlider::findOrFail($request->id);
        $newOrder = (int) $request->order;
        $oldOrder = (int) $slider->order;

        // Swap logic: jika urutan berubah, geser banner lain
        if ($newOrder !== $oldOrder) {
            // Cari banner yang saat ini menempati posisi tujuan
            $existing = MySlider::where('order', $newOrder)->where('id', '!=', $slider->id)->first();

            if ($existing) {
                // Swap: banner yang dituju pindah ke posisi lama
                $existing->update(['order' => $oldOrder]);
            }
        }

        $data = ['order' => $newOrder];

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('sliders', 'public');
            $data['image'] = $path;
        }

        $slider->update($data);

        // Re-normalize semua urutan agar sequential (1, 2, 3, ...)
        $this->normalizeOrder();

        return redirect(url('company-profile/slider'))->with('success', 'Banner berhasil diperbarui.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'image.required' => 'Foto banner wajib diupload.',
            'image.max' => 'Ukuran foto banner maksimal 5MB.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
        ]);

        // Auto-increment: urutan baru = terakhir + 1
        $lastOrder = MySlider::max('order') ?? 0;

        $data = ['order' => $lastOrder + 1];

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('sliders', 'public');
            $data['image'] = $path;
        }

        MySlider::create($data);

        return back()->with('success', 'Banner berhasil ditambahkan.');
    }

    public function destroy(Request $request, $id)
    {
        MySlider::findOrFail($id)->delete();

        // Re-normalize urutan setelah hapus agar tidak ada gap
        $this->normalizeOrder();

        return back()->with('success', 'Banner berhasil dihapus.');
    }

    /**
     * Re-normalize semua urutan banner agar sequential 1, 2, 3, ...
     * Dipanggil setelah swap atau delete.
     */
    private function normalizeOrder()
    {
        $banners = MySlider::orderBy('order')->get();
        $i = 1;
        foreach ($banners as $banner) {
            if ($banner->order !== $i) {
                $banner->update(['order' => $i]);
            }
            $i++;
        }
    }
}
