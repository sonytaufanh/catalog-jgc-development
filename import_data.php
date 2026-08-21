<?php
/**
 * Import products from CSV files
 * 1. Fill import_clusters.csv and import_products.csv
 * 2. Run: php import_data.php
 */

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Cluster;
use App\Models\Product;
use App\Models\ProductDetail;
use App\Models\ProductPrice;
use App\Models\FasilitasTransaction;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

echo "=== IMPORTING CLUSTERS ===\n";
$clusterFile = __DIR__ . '/import_clusters.csv';
if (!file_exists($clusterFile)) die("import_clusters.csv not found!\n");

$handle = fopen($clusterFile, 'r');
$headers = fgetcsv($handle);
$clusterMap = [];

while (($row = fgetcsv($handle)) !== false) {
    $data = array_combine($headers, $row);
    if (empty($data['name'])) continue;

    $cluster = Cluster::firstOrCreate(
        ['name' => $data['name']],
        [
            'category' => $data['category'] ?? 'perumahan',
            'description' => $data['description'] ?? null,
            'status' => $data['status'] ?? 'draft',
        ]
    );
    $clusterMap[$data['name']] = $cluster->id;
    echo "  Cluster: {$data['name']} (id: {$cluster->id})\n";
}
fclose($handle);

echo "\n=== IMPORTING PRODUCTS ===\n";
$productFile = __DIR__ . '/import_products.csv';
if (!file_exists($productFile)) die("import_products.csv not found!\n");

$handle = fopen($productFile, 'r');
$headers = fgetcsv($handle);
$count = 0;

while (($row = fgetcsv($handle)) !== false) {
    $data = array_combine($headers, array_pad($row, count($headers), ''));
    if (empty($data['cluster_name']) || empty($data['category_name'])) continue;

    $clusterId = $clusterMap[$data['cluster_name']] ?? null;
    if (!$clusterId) {
        echo "  SKIP: Cluster '{$data['cluster_name']}' not found\n";
        continue;
    }

    // Build promo
    $promo = null;
    $isBestDeal = !empty($data['is_best_deal']) && $data['is_best_deal'] == '1';
    $promoText = str_replace('|', "\n", $data['promo'] ?? '');
    if ($isBestDeal && $promoText) $promo = 'BEST_DEAL||' . $promoText;
    elseif ($isBestDeal) $promo = 'BEST_DEAL';
    elseif ($promoText) $promo = $promoText;

    // Create product
    $product = Product::create([
        'cluster_id' => $clusterId,
        'parent_name' => $data['cluster_name'],
        'category_name' => $data['category_name'],
        'block_unit' => $data['block_unit'] ?: null,
        'description' => null,
        'promo' => $promo,
        'status' => $data['status'] ?? 'draft',
    ]);

    // Create detail
    ProductDetail::create([
        'parent_id' => $product->uuid,
        'luas_tanah' => $data['luas_tanah'] ?: null,
        'luas_bangunan' => $data['luas_bangunan'] ?: null,
        'luas_unit' => $data['luas_unit'] ?: null,
        'floor' => $data['floor'] ?: null,
        'electricity' => $data['electricity'] ?: null,
        'bedroom' => $data['bedroom'] ?: 0,
        'bedroom_bonus' => $data['bedroom_bonus'] ?: 0,
        'bathroom' => $data['bathroom'] ?: 0,
        'bathroom_bonus' => $data['bathroom_bonus'] ?: 0,
        'kitchen' => $data['kitchen'] ?: 0,
        'living_room' => $data['living_room'] ?: 0,
        'ruang_keluarga' => $data['ruang_keluarga'] ?: 0,
        'carport' => $data['carport'] ?: 0,
        'sumber_air' => $data['sumber_air'] ?: null,
        'furnished' => $data['furnished'] ?: null,
        'view_direction' => $data['view_direction'] ?: null,
        'tower' => $data['tower'] ?: null,
        'balkon' => $data['balkon'] ?: null,
        'parkir' => $data['parkir'] ?: null,
        'parkir_bayar' => $data['parkir_bayar'] ?: null,
        'panjang_tanah' => $data['panjang_tanah'] ?: null,
        'lebar_tanah' => $data['lebar_tanah'] ?: null,
        'kontur_tanah' => $data['kontur_tanah'] ?: null,
        'bentuk_tanah' => $data['bentuk_tanah'] ?: null,
        'building_length' => $data['building_length'] ?: null,
        'ruang_usaha' => $data['ruang_usaha'] ?: 0,
        'stock_status' => $data['stock_status'] ?? 'available',
        'map_embed_code' => $data['map_embed_code'] ?: null,
    ]);

    // Create price
    if (!empty($data['price'])) {
        ProductPrice::create([
            'parent_id' => $product->uuid,
            'price' => intval($data['price']),
        ]);
    }

    $count++;
    echo "  Product: {$data['cluster_name']} - {$data['category_name']} {$data['block_unit']}\n";
}
fclose($handle);

echo "\n=== DONE! Imported {$count} products ===\n";
