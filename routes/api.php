<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Catalog API
// Route::get('/our-clients', [App\Http\Controllers\MyProfileClientController::class, 'getClientList']);
// Route::get('/find-id-by-slug', [App\Http\Controllers\MyBrandContentController::class, 'find']);

// Share link API
Route::get('/sales', function () {
    return response()->json(App\Models\Sales::where('is_active', 1)->get(['id', 'name', 'phone']));
});

Route::post('/share', function (Request $request) {
    $request->validate([
        'product_uuid' => 'required|string',
        'sales_id' => 'required|integer',
        'sales_name' => 'nullable|string|max:255',
        'sales_phone' => 'nullable|string',
        'customer_name' => 'required|string|max:255',
        'customer_phone' => 'required|string|max:16|regex:/^\+62\d{1,13}$/',
    ]);

    // Check duplicate phone globally (1 customer = 1 nomor, regardless of product)
    $exists = App\Models\ShareLink::where('customer_phone', $request->customer_phone)->first();
    if ($exists) {
        return response()->json(['success' => false, 'message' => 'Nomor customer ini sudah terdaftar oleh sales lain.']);
    }

    $code = strtolower(\Illuminate\Support\Str::random(8));
    $sales = App\Models\Sales::find($request->sales_id);

    // If sales_id is 0 but sales_name is provided, find or create the sales record
    if (!$sales && $request->sales_name) {
        $sales = App\Models\Sales::firstOrCreate(
            ['name' => $request->sales_name],
            ['phone' => $request->sales_phone ?? '', 'is_active' => 1]
        );
    }

    $link = App\Models\ShareLink::create([
        'code' => $code,
        'product_uuid' => $request->product_uuid,
        'sales_id' => $sales ? $sales->id : 0,
        'sales_name' => $sales ? $sales->name : 'Unknown',
        'sales_phone' => $sales ? $sales->phone : '',
        'customer_name' => $request->customer_name,
        'customer_phone' => $request->customer_phone,
        'views' => 0,
    ]);

    return response()->json([
        'success' => true,
        'link' => url('/s/' . $code),
        'code' => $code,
    ]);
});
