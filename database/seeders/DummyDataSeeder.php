<?php

namespace Database\Seeders;

use App\Models\Cluster;
use App\Models\Fasilitas;
use App\Models\FasilitasTransaction;
use App\Models\MySlider;
use App\Models\Product;
use App\Models\ProductDetail;
use App\Models\ProductImage;
use App\Models\ProductPrice;
use App\Models\Sales;
use App\Models\ShareLink;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DummyDataSeeder extends Seeder
{
    public function run()
    {
        // ===================== USERS =====================
        User::updateOrCreate(['email' => 'admin@modernland.co.id'], [
            'name' => 'Super Admin',
            'password' => Hash::make('modern888'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        User::updateOrCreate(['email' => 'staff@modernland.co.id'], [
            'name' => 'Staff Marketing',
            'password' => Hash::make('modern888'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        User::updateOrCreate(['email' => 'approver@modernland.co.id'], [
            'name' => 'Approval Manager',
            'password' => Hash::make('modern888'),
            'role' => 'approval',
            'is_active' => true,
        ]);

        // ===================== SLIDERS =====================
        $sliders = [
            ['title' => 'Granada', 'description' => 'Hidup nyaman di cluster eksklusif Granada dengan fasilitas lengkap.', 'action' => 'Lihat Produk', 'action_link' => '/detail/granada', 'image' => 'sliders/granada.jpg', 'order' => 1],
            ['title' => 'Bukit Golf', 'description' => 'Hunian premium dengan view golf course yang menenangkan.', 'action' => 'Lihat Produk', 'action_link' => '/detail/bukit-golf', 'image' => 'sliders/bukit-golf.jpg', 'order' => 2],
            ['title' => 'The Wave', 'description' => 'Apartemen modern dengan konsep resort di tengah kota.', 'action' => 'Lihat Produk', 'action_link' => '/detail/the-wave', 'image' => 'sliders/the-wave.jpg', 'order' => 3],
        ];
        foreach ($sliders as $s) {
            MySlider::updateOrCreate(['title' => $s['title']], $s);
        }

        // ===================== FASILITAS (Master) =====================
        $fasilitasList = [
            ['icon' => 'bi bi-house-door', 'name' => 'Club House'],
            ['icon' => 'bi bi-water', 'name' => 'Kolam Renang'],
            ['icon' => 'bi bi-bicycle', 'name' => 'Jogging Track'],
            ['icon' => 'bi bi-tree', 'name' => 'Taman Bermain Anak'],
            ['icon' => 'bi bi-shield-check', 'name' => 'Security 24 Jam'],
            ['icon' => 'bi bi-droplet', 'name' => 'Smart Gate Access'],
            ['icon' => 'bi bi-cup-hot', 'name' => 'Coffee Shop'],
            ['icon' => 'bi bi-shop', 'name' => 'Commercial Area'],
            ['icon' => 'bi bi-person-walking', 'name' => 'Pedestrian Walkway'],
            ['icon' => 'bi bi-lightning-charge', 'name' => 'Masjid'],
            ['icon' => 'bi bi-globe', 'name' => 'Rumah Sakit Terdekat'],
            ['icon' => 'bi bi-bank', 'name' => 'Mini Market'],
            ['icon' => 'bi bi-bicycle', 'name' => 'Gym'],
        ];
        $fasMap = [];
        foreach ($fasilitasList as $f) {
            $fas = Fasilitas::updateOrCreate(['name' => $f['name']], $f);
            $fasMap[$f['name']] = $fas->id;
        }

        // ===================== CLUSTERS =====================
        $clustersData = [
            ['name' => 'Granada', 'category' => 'perumahan', 'description' => 'Cluster Granada menawarkan hunian modern dengan desain tropis dan fasilitas keluarga yang lengkap. Strategis dekat dengan akses tol dan pusat kota.', 'logo' => 'cluster-logos/granada.png', 'status' => 'published', 'fasilitas' => ['Club House', 'Kolam Renang', 'Jogging Track', 'Security 24 Jam', 'Smart Gate Access']],
            ['name' => 'Bukit Golf', 'category' => 'perumahan', 'description' => 'Bukit Golf adalah cluster eksklusif berhadapan langsung dengan golf course 18 hole. Hunian premium untuk gaya hidup prestisius.', 'logo' => 'cluster-logos/bukit-golf.png', 'status' => 'published', 'fasilitas' => ['Club House', 'Kolam Renang', 'Jogging Track', 'Taman Bermain Anak', 'Security 24 Jam', 'Smart Gate Access', 'Coffee Shop']],
            ['name' => 'The Wave', 'category' => 'apartemen', 'description' => 'The Wave adalah apartemen resort-style dengan konsep tropical modern. Dilengkapi sky garden dan infinity pool di lantai atas.', 'logo' => 'cluster-logos/the-wave.png', 'status' => 'published', 'fasilitas' => ['Kolam Renang', 'Security 24 Jam', 'Smart Gate Access', 'Gym', 'Coffee Shop', 'Commercial Area']],
            ['name' => 'Mahakam Residences', 'category' => 'perumahan', 'description' => 'Mahakam Residences menghadirkan hunian berkode rumah modern tropis dengan luas tanah yang luas untuk kenyamanan keluarga.', 'logo' => 'cluster-logos/mahakam.png', 'status' => 'published', 'fasilitas' => ['Club House', 'Kolam Renang', 'Jogging Track', 'Taman Bermain Anak', 'Security 24 Jam', 'Pedestrian Walkway']],
            ['name' => 'JGC Commercial', 'category' => 'komersil', 'description' => 'JGC Commercial adalah kawasan komersil strategis untuk ruko dan kantor. Lokasi premium dengan traffic tinggi.', 'logo' => 'cluster-logos/jgc-commercial.png', 'status' => 'published', 'fasilitas' => ['Security 24 Jam', 'Commercial Area', 'Smart Gate Access', 'Mini Market', 'Pedestrian Walkway']],
            ['name' => 'Kavling Premium', 'category' => 'kavling', 'description' => 'Kavling Premium tersedia untuk Anda yang ingin membangun rumah impian sesuai desain sendiri. Siap bangun, siap pakai.', 'logo' => 'cluster-logos/kavling.png', 'status' => 'draft', 'fasilitas' => ['Security 24 Jam', 'Smart Gate Access']],
        ];

        $clusterIds = [];
        foreach ($clustersData as $cd) {
            $cluster = Cluster::updateOrCreate(['name' => $cd['name']], [
                'category' => $cd['category'],
                'description' => $cd['description'],
                'logo_path' => $cd['logo'],
                'status' => $cd['status'],
                'created_by' => 1,
            ]);
            $clusterIds[$cd['name']] = $cluster->id;

            FasilitasTransaction::where('parent_id', (string) $cluster->id)->delete();
            foreach ($cd['fasilitas'] as $fname) {
                if (isset($fasMap[$fname])) {
                    FasilitasTransaction::create([
                        'parent_id' => (string) $cluster->id,
                        'fasilitas_id' => $fasMap[$fname],
                        'created_by' => 1,
                    ]);
                }
            }
        }

        // ===================== PRODUCTS (Units) =====================
        $productsData = [
            // Granada
            ['cluster' => 'Granada', 'category' => 'Tipe 60', 'block' => 'A-01', 'price' => 1850000000, 'promo' => null, 'stock' => 'ready_stock', 'status' => 'published',
             'detail' => ['luas_tanah' => 60, 'luas_bangunan' => 50, 'bedroom' => 2, 'bathroom' => 1, 'carport' => 1, 'floor' => 1, 'electricity' => 1300, 'sumber_air' => 'PDAM', 'furnished' => 'Semi Furnished', 'view_direction' => 'Timur', 'stock_status' => 'ready_stock']],
            ['cluster' => 'Granada', 'category' => 'Tipe 72', 'block' => 'B-05', 'price' => 2350000000, 'promo' => 'BEST_DEAL||Cashback 50 Juta', 'stock' => 'ready_stock', 'status' => 'published',
             'detail' => ['luas_tanah' => 72, 'luas_bangunan' => 60, 'bedroom' => 3, 'bedroom_bonus' => 1, 'bathroom' => 2, 'carport' => 1, 'floor' => 1, 'electricity' => 1300, 'sumber_air' => 'PDAM', 'furnished' => 'Semi Furnished', 'view_direction' => 'Selatan', 'stock_status' => 'ready_stock']],
            ['cluster' => 'Granada', 'category' => 'Tipe 90', 'block' => 'C-03', 'price' => 3100000000, 'promo' => null, 'stock' => 'available', 'status' => 'published',
             'detail' => ['luas_tanah' => 90, 'luas_bangunan' => 80, 'bedroom' => 4, 'bathroom' => 3, 'carport' => 2, 'floor' => 1, 'electricity' => 2200, 'sumber_air' => 'PDAM', 'furnished' => null, 'view_direction' => 'Utara', 'stock_status' => 'available']],

            // Bukit Golf
            ['cluster' => 'Bukit Golf', 'category' => 'Tipe 120', 'block' => 'G-02', 'price' => 4250000000, 'promo' => 'BEST_DEAL', 'stock' => 'ready_stock', 'status' => 'published',
             'detail' => ['luas_tanah' => 120, 'luas_bangunan' => 100, 'bedroom' => 4, 'bedroom_bonus' => 1, 'bathroom' => 3, 'carport' => 2, 'floor' => 1, 'electricity' => 2200, 'sumber_air' => 'PDAM', 'furnished' => 'Full Furnished', 'view_direction' => 'Timur', 'stock_status' => 'ready_stock']],
            ['cluster' => 'Bukit Golf', 'category' => 'Tipe 150', 'block' => 'G-08', 'price' => 5750000000, 'promo' => null, 'stock' => 'available', 'status' => 'published',
             'detail' => ['luas_tanah' => 150, 'luas_bangunan' => 130, 'bedroom' => 5, 'bathroom' => 4, 'carport' => 2, 'garage' => 1, 'floor' => 1, 'electricity' => 3500, 'sumber_air' => 'PDAM', 'furnished' => null, 'view_direction' => 'Barat', 'stock_status' => 'available']],

            // The Wave (Apartemen)
            ['cluster' => 'The Wave', 'category' => 'Studio', 'block' => 'Tower A-0810', 'price' => 850000000, 'promo' => 'BEST_DEAL||Free IPTV 1 Tahun', 'stock' => 'ready_stock', 'status' => 'published',
             'detail' => ['luas_unit' => 28, 'bedroom' => 1, 'bathroom' => 1, 'floor' => 8, 'electricity' => 1300, 'furnished' => 'Semi Furnished', 'view_direction' => 'Timur', 'tower' => 'Tower A', 'stock_status' => 'ready_stock']],
            ['cluster' => 'The Wave', 'category' => '2 Bedroom', 'block' => 'Tower B-1505', 'price' => 1750000000, 'promo' => null, 'stock' => 'available', 'status' => 'published',
             'detail' => ['luas_unit' => 52, 'bedroom' => 2, 'bathroom' => 2, 'floor' => 15, 'electricity' => 2200, 'furnished' => null, 'view_direction' => 'Selatan', 'tower' => 'Tower B', 'balkon' => 'Ya', 'stock_status' => 'available']],
            ['cluster' => 'The Wave', 'category' => 'Penthouse', 'block' => 'Tower A-PH01', 'price' => 4200000000, 'promo' => 'BEST_DEAL', 'stock' => 'ready_stock', 'status' => 'published',
             'detail' => ['luas_unit' => 120, 'bedroom' => 3, 'bathroom' => 3, 'floor' => 20, 'electricity' => 3500, 'furnished' => 'Full Furnished', 'view_direction' => 'Utara', 'tower' => 'Tower A', 'balkon' => 'Ya', 'parkir' => '2 Mobil', 'stock_status' => 'ready_stock']],

            // Mahakam Residences
            ['cluster' => 'Mahakam Residences', 'category' => 'Tipe 100', 'block' => 'M-07', 'price' => 3650000000, 'promo' => null, 'stock' => 'available', 'status' => 'published',
             'detail' => ['luas_tanah' => 100, 'luas_bangunan' => 90, 'bedroom' => 4, 'bathroom' => 3, 'carport' => 2, 'floor' => 1, 'electricity' => 2200, 'sumber_air' => 'PDAM', 'furnished' => null, 'view_direction' => 'Timur', 'stock_status' => 'available']],
            ['cluster' => 'Mahakam Residences', 'category' => 'Tipe 130', 'block' => 'M-12', 'price' => 4850000000, 'promo' => 'BEST_DEAL||Free Renovation Package', 'stock' => 'ready_stock', 'status' => 'published',
             'detail' => ['luas_tanah' => 130, 'luas_bangunan' => 120, 'bedroom' => 5, 'bedroom_bonus' => 1, 'bathroom' => 4, 'garage' => 1, 'carport' => 2, 'floor' => 1, 'electricity' => 3500, 'sumber_air' => 'PDAM', 'furnished' => 'Semi Furnished', 'view_direction' => 'Utara', 'stock_status' => 'ready_stock']],

            // JGC Commercial
            ['cluster' => 'JGC Commercial', 'category' => 'Ruko 3 Lantai', 'block' => 'CB-01', 'price' => 2950000000, 'promo' => null, 'stock' => 'ready_stock', 'status' => 'published',
             'detail' => ['luas_tanah' => 72, 'luas_bangunan' => 180, 'floor' => 3, 'electricity' => 3500, 'sumber_air' => 'PDAM', 'stock_status' => 'ready_stock', 'ruang_usaha' => 1]],
            ['cluster' => 'JGC Commercial', 'category' => 'Ruko 2 Lantai', 'block' => 'CB-06', 'price' => 2200000000, 'promo' => null, 'stock' => 'available', 'status' => 'published',
             'detail' => ['luas_tanah' => 60, 'luas_bangunan' => 120, 'floor' => 2, 'electricity' => 3500, 'sumber_air' => 'PDAM', 'stock_status' => 'available', 'ruang_usaha' => 1]],
        ];

        $productUuids = [];
        foreach ($productsData as $pd) {
            $clusterId = $clusterIds[$pd['cluster']];
            $cluster = Cluster::find($clusterId);

            $product = Product::where('cluster_id', $clusterId)
                ->where('category_name', $pd['category'])
                ->where('block_unit', $pd['block'])
                ->first();

            if (!$product) {
                $product = Product::create([
                    'cluster_id' => $clusterId,
                    'parent_name' => $cluster->name,
                    'category_name' => $pd['category'],
                    'block_unit' => $pd['block'],
                    'description' => $cluster->description,
                    'promo' => $pd['promo'],
                    'status' => $pd['status'],
                ]);
            } else {
                $product->update([
                    'promo' => $pd['promo'],
                    'status' => $pd['status'],
                    'description' => $cluster->description,
                ]);
            }

            $productUuids[] = $product->uuid;

            // Product Detail
            $detailData = $pd['detail'];
            $detailData['parent_id'] = $product->uuid;
            $detailData['created_by'] = 1;
            $detailData['is_visible'] = true;
            ProductDetail::updateOrCreate(['parent_id' => $product->uuid], $detailData);

            // Product Price
            ProductPrice::updateOrCreate(['parent_id' => $product->uuid], [
                'prefix' => 'Mulai dari',
                'price' => $pd['price'],
                'created_by' => 1,
            ]);

            // Product Images (using placeholder)
            ProductImage::where('parent_id', $product->uuid)->delete();
            $numImages = rand(2, 4);
            for ($i = 1; $i <= $numImages; $i++) {
                ProductImage::create([
                    'parent_id' => $product->uuid,
                    'image' => 'product-images/placeholder_' . $i . '.jpg',
                    'type' => 'exterior',
                    'position' => $i,
                    'created_by' => 1,
                ]);
            }
            ProductImage::create([
                'parent_id' => $product->uuid,
                'image' => 'product-images/placeholder_fasad.jpg',
                'type' => 'fasad',
                'position' => 1,
                'description' => 'Fasad ' . $pd['category'],
                'created_by' => 1,
            ]);
        }

        // ===================== SALES =====================
        $salesData = [
            ['name' => 'Andi Pratama', 'phone' => '081234567890', 'is_active' => true],
            ['name' => 'Budi Santoso', 'phone' => '081298765432', 'is_active' => true],
            ['name' => 'Citra Dewi', 'phone' => '085712345678', 'is_active' => true],
            ['name' => 'Dimas Anggara', 'phone' => '081345678901', 'is_active' => true],
            ['name' => 'Eka Putri', 'phone' => '082156789012', 'is_active' => false],
        ];
        $salesIds = [];
        foreach ($salesData as $sd) {
            $sales = Sales::updateOrCreate(['name' => $sd['name']], $sd);
            $salesIds[] = $sales->id;
        }

        // ===================== SHARE LINKS =====================
        $shareData = [
            ['product' => 0, 'sales' => 0, 'customer' => 'Rudi Hartono', 'phone' => '+6281234567001', 'views' => 5],
            ['product' => 1, 'sales' => 0, 'customer' => 'Siti Aminah', 'phone' => '+6281234567002', 'views' => 12],
            ['product' => 3, 'sales' => 1, 'customer' => 'Joko Widodo', 'phone' => '+6281234567003', 'views' => 3],
            ['product' => 5, 'sales' => 2, 'customer' => 'Maya Sari', 'phone' => '+6281234567004', 'views' => 8],
            ['product' => 9, 'sales' => 1, 'customer' => 'Bambang Susilo', 'phone' => '+6281234567005', 'views' => 1],
            ['product' => 7, 'sales' => 3, 'customer' => 'Nita Kusuma', 'phone' => '+6281234567006', 'views' => 0],
            ['product' => 0, 'sales' => 2, 'customer' => 'Agus Setiawan', 'phone' => '+6281234567007', 'views' => 15],
            ['product' => 3, 'sales' => 0, 'customer' => 'Dewi Lestari', 'phone' => '+6281234567008', 'views' => 7],
        ];
        foreach ($shareData as $sd) {
            $uuid = $productUuids[$sd['product']] ?? null;
            $salesId = $salesIds[$sd['sales']] ?? null;
            if (!$uuid || !$salesId) continue;

            $sales = Sales::find($salesId);
            $code = strtolower(Str::random(8));

            ShareLink::create([
                'code' => $code,
                'product_uuid' => $uuid,
                'sales_id' => $salesId,
                'sales_name' => $sales ? $sales->name : '-',
                'sales_phone' => $sales ? $sales->phone : '',
                'customer_name' => $sd['customer'],
                'customer_phone' => $sd['phone'],
                'views' => $sd['views'],
                'is_active' => true,
            ]);
        }
    }
}
