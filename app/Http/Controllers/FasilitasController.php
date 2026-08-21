<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use Illuminate\Http\Request;

class FasilitasController extends Controller
{
    public function index(Request $request)
    {
        $fasilitas = Fasilitas::all();
        return view('fasilitas.index', compact('fasilitas'));
    }

    public function create()
    {
        return redirect()->route('fasilitas.index');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'required|file|mimes:svg|max:2048',
        ], [
            'icon.mimes' => 'Ikon harus berformat SVG.',
        ]);

        $data = ['name' => $request->name];

        if ($request->hasFile('icon')) {
            $data['icon'] = $this->processIcon($request->file('icon'));
        }

        Fasilitas::create($data);

        return redirect()->route('fasilitas.index')->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function edit(Request $request, $id)
    {
        $fasilitas = Fasilitas::findOrFail($id);
        return view('fasilitas.edit', compact('fasilitas'));
    }

    public function update(Request $request, $id)
    {
        $fasilitas = Fasilitas::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|file|mimes:svg|max:2048',
        ], [
            'icon.mimes' => 'Ikon harus berformat SVG.',
        ]);

        $data = ['name' => $request->name];

        if ($request->hasFile('icon')) {
            $data['icon'] = $this->processIcon($request->file('icon'));
        }

        $fasilitas->update($data);

        return redirect()->route('fasilitas.index')->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Request $request, $id)
    {
        Fasilitas::findOrFail($id)->delete();
        return redirect()->route('fasilitas.index')->with('success', 'Fasilitas berhasil dihapus.');
    }

    /**
     * Process icon: SVG → recolor to #448352 & normalize size. PNG/JPG → resize 64x64 & recolor.
     */
    private function processIcon($file)
    {
        $extension = strtolower($file->getClientOriginalExtension());

        // SVG — recolor all fills/strokes to #448352 and normalize
        if ($extension === 'svg') {
            $content = file_get_contents($file->getPathname());

            // Remove fixed width/height so CSS controls size
            $content = preg_replace('/(<svg[^>]*)\s+width="[^"]*"/', '$1', $content);
            $content = preg_replace('/(<svg[^>]*)\s+height="[^"]*"/', '$1', $content);

            // Replace all fill attribute colors to #448352 (except fill="none")
            $content = preg_replace('/fill="(?!none)[^"]*"/', 'fill="#448352"', $content);

            // Replace all stroke attribute colors to #448352 (except stroke="none")
            $content = preg_replace('/stroke="(?!none)[^"]*"/', 'stroke="#448352"', $content);

            // Handle inline style fill/stroke with hex colors
            $content = preg_replace('/fill:\s*#[0-9a-fA-F]{3,6}/', 'fill:#448352', $content);
            $content = preg_replace('/stroke:\s*#[0-9a-fA-F]{3,6}/', 'stroke:#448352', $content);

            // Handle inline style fill/stroke with rgb() colors
            $content = preg_replace('/fill:\s*rgb\([^)]+\)/', 'fill:#448352', $content);
            $content = preg_replace('/stroke:\s*rgb\([^)]+\)/', 'stroke:#448352', $content);

            // Handle currentColor → replace with #448352
            $content = str_replace('currentColor', '#448352', $content);

            // Handle fill/stroke with named colors (black, red, blue, etc)
            $content = preg_replace('/fill="(black|white|red|blue|green|gray|grey|orange|yellow|purple|pink|brown|navy|teal|maroon|silver)"/', 'fill="#448352"', $content);
            $content = preg_replace('/stroke="(black|white|red|blue|green|gray|grey|orange|yellow|purple|pink|brown|navy|teal|maroon|silver)"/', 'stroke="#448352"', $content);

            // Handle style="fill:colorname" or style="stroke:colorname"
            $content = preg_replace('/fill:\s*(black|white|red|blue|green|gray|grey|orange|yellow|purple|pink|brown|navy|teal|maroon|silver)/', 'fill:#448352', $content);
            $content = preg_replace('/stroke:\s*(black|white|red|blue|green|gray|grey|orange|yellow|purple|pink|brown|navy|teal|maroon|silver)/', 'stroke:#448352', $content);

            // If SVG has no fill attribute at all, add fill="#448352" to the root <svg>
            if (!preg_match('/fill=/', $content)) {
                $content = preg_replace('/<svg/', '<svg fill="#448352"', $content, 1);
            }

            // Save processed SVG
            $filename = 'fasilitas/' . uniqid('icon_') . '.svg';
            $fullPath = storage_path('app/public/' . $filename);
            $dir = dirname($fullPath);
            if (!is_dir($dir)) mkdir($dir, 0755, true);
            file_put_contents($fullPath, $content);

            return $filename;
        }

        // Kalau GD tidak tersedia, simpan apa adanya
        if (!function_exists('imagecreatefrompng')) {
            return $file->store('fasilitas', 'public');
        }

        // Load image based on type
        $source = null;
        if (in_array($extension, ['jpg', 'jpeg'])) {
            $source = @imagecreatefromjpeg($file->getPathname());
        } elseif ($extension === 'png') {
            $source = @imagecreatefrompng($file->getPathname());
        }

        if (!$source) {
            return $file->store('fasilitas', 'public');
        }

        $origW = imagesx($source);
        $origH = imagesy($source);

        // Make it square — crop to center square
        $squareSize = min($origW, $origH);
        $offsetX = (int)(($origW - $squareSize) / 2);
        $offsetY = (int)(($origH - $squareSize) / 2);

        // Create final 64x64 image with transparency
        $size = 64;
        $output = imagecreatetruecolor($size, $size);
        imagesavealpha($output, true);
        $transparent = imagecolorallocatealpha($output, 0, 0, 0, 127);
        imagefill($output, 0, 0, $transparent);

        // Resize from cropped square to 64x64
        imagecopyresampled($output, $source, 0, 0, $offsetX, $offsetY, $size, $size, $squareSize, $squareSize);

        // Recolor all non-transparent pixels to #448352
        $targetR = 0x44; // 68
        $targetG = 0x83; // 131
        $targetB = 0x52; // 82

        for ($x = 0; $x < $size; $x++) {
            for ($y = 0; $y < $size; $y++) {
                $rgba = imagecolorat($output, $x, $y);
                $alpha = ($rgba >> 24) & 0x7F;

                // Only recolor visible pixels (alpha < 100 = not fully transparent)
                if ($alpha < 100) {
                    $newColor = imagecolorallocatealpha($output, $targetR, $targetG, $targetB, $alpha);
                    imagesetpixel($output, $x, $y, $newColor);
                }
            }
        }

        // Save as PNG
        $filename = 'fasilitas/' . uniqid('icon_') . '.png';
        $fullPath = storage_path('app/public/' . $filename);

        $dir = dirname($fullPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        imagepng($output, $fullPath);
        imagedestroy($source);
        imagedestroy($output);

        return $filename;
    }
}
