<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductDetailController;

Route::get('/', [App\Http\Controllers\MyMainProfileController::class, 'index']);

// Share link redirect - track views
Route::get('/s/{code}', function ($code) {
    $link = App\Models\ShareLink::where('code', $code)->first();
    if (!$link || !$link->is_active) return redirect('/');
    $link->increment('views');
    $product = App\Models\Product::where('uuid', $link->product_uuid)->first();
    if (!$product) return redirect('/');
    $clusterSlug = \Illuminate\Support\Str::slug($product->parent_name);
    $titleSlug = $product->slug ?? $product->uuid;
    return redirect("/detail/{$clusterSlug}/{$titleSlug}");
});

Route::get('/detail/{cluster_slug}/{title_slug}', [App\Http\Controllers\ProductDetailController::class, 'show']);

Route::get("/user-info", [AuthController::class, 'getUserInfo']);

Route::post("/login-action", [AuthController::class, 'login'])->name('login-action');

Route::get("/login", [AuthController::class, 'loginView'])->name('login');

Route::view("/detail", 'catalog/detail');
Route::view("/detailjg", 'catalog/detailjg');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::group(['middleware' => ['auth', 'block.sales']], function () {

    Route::get('/admin', [App\Http\Controllers\HomeController::class, 'admin']);
    Route::get('/staff', [App\Http\Controllers\HomeController::class, 'index']);

    Route::get("/inbox/manage", [App\Http\Controllers\MessageFromClientController::class, 'manage']);
    Route::post('/user/store', [App\Http\Controllers\StaffController::class, 'store']);
    Route::post('/user/update', [App\Http\Controllers\StaffController::class, 'update']);
    Route::get('/user/{id}/delete', [App\Http\Controllers\StaffController::class, 'destroy']);
    Route::post('/user/{id}/reset-password', function ($id) {
        $user = App\Models\User::findOrFail($id);
        $user->update(['password' => \Illuminate\Support\Facades\Hash::make('modern888')]);
        return back()->with('success', 'Password berhasil direset ke modern888.');
    });

    // Change own password
    Route::get('/change-password', function () {
        return view('auth.change_password');
    });

    // Notifications
    Route::get('/notifications', function (\Illuminate\Http\Request $request) {
        $query = \App\Models\CmsNotification::where('user_id', auth()->id());
        if ($request->from) $query->whereDate('created_at', '>=', $request->from);
        if ($request->to) $query->whereDate('created_at', '<=', $request->to);
        $notifications = $query->orderBy('created_at', 'desc')->get();
        // Auto mark as read
        \App\Models\CmsNotification::where('user_id', auth()->id())->where('is_read', 0)->update(['is_read' => 1]);
        return view('notifications.index', compact('notifications'));
    });
    Route::post('/notifications/{id}/read', function ($id) {
        \App\Models\CmsNotification::where('id', $id)->where('user_id', auth()->id())->update(['is_read' => 1]);
        return back();
    });
    Route::post('/notifications/read-all', function () {
        \App\Models\CmsNotification::where('user_id', auth()->id())->update(['is_read' => 1]);
        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    });
    Route::post('/change-password', function (\Illuminate\Http\Request $request) {
        $request->validate(['current_password' => 'required', 'new_password' => 'required|min:6|confirmed']);
        if (!\Illuminate\Support\Facades\Hash::check($request->current_password, auth()->user()->password)) {
            return back()->with('error', 'Password saat ini salah.');
        }
        auth()->user()->update(['password' => \Illuminate\Support\Facades\Hash::make($request->new_password)]);
        return back()->with('success', 'Password berhasil diubah.');
    });

    // Approval settings
    Route::post('/cms/approval-settings/update', function (\Illuminate\Http\Request $request) {
        $request->validate(['pin' => 'required|string|min:4|max:6', 'is_open' => 'required|boolean']);
        $setting = App\Models\ApprovalSetting::first();
        $setting->update(['pin' => $request->pin, 'is_open' => $request->is_open, 'updated_by' => auth()->id()]);
        return back()->with('success', 'PIN Approval berhasil diperbarui.');
    });

    // API: verify PIN (for publish bypass)
    Route::post('/api/verify-pin', function (\Illuminate\Http\Request $request) {
        $setting = App\Models\ApprovalSetting::first();
        if (!$setting || !$setting->is_open) {
            return response()->json(['success' => false, 'message' => 'PIN bypass sedang ditutup. Kirim permintaan approve.', 'closed' => true]);
        }
        if ($request->pin === $setting->pin) {
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false, 'message' => 'PIN salah.']);
    });

    // API: request approval
    Route::post('/api/request-approval', function (\Illuminate\Http\Request $request) {
        $existing = App\Models\ApprovalRequest::where('product_uuid', $request->product_uuid)
            ->where('status', 'pending')->first();
        if ($existing) {
            return response()->json(['success' => false, 'message' => 'Sudah ada permintaan pending untuk produk ini.']);
        }
        App\Models\ApprovalRequest::create([
            'product_uuid' => $request->product_uuid,
            'requested_by' => auth()->id(),
            'status' => 'pending',
        ]);
        // Notify all approval & super_admin users
        $approvers = App\Models\User::whereIn('role', ['approval', 'super_admin'])->get();
        $product = App\Models\Product::where('uuid', $request->product_uuid)->first();
        $productName = $product ? ($product->parent_name . ' - ' . $product->category_name) : 'Unknown';
        foreach ($approvers as $approver) {
            App\Models\CmsNotification::create([
                'user_id' => $approver->id,
                'type' => 'approval_request',
                'title' => 'Permintaan Publish Baru',
                'message' => auth()->user()->name . ' meminta approve untuk ' . $productName,
                'link' => url('cms/approvals'),
            ]);
        }
        return response()->json(['success' => true, 'message' => 'Permintaan approve berhasil dikirim.']);
    });

    Route::middleware('auth')->group(function () {

        Route::get('/admin/user/create', [App\Http\Controllers\StaffController::class, 'viewAdminCreate']);
        Route::get('/admin/user/manage', [App\Http\Controllers\StaffController::class, 'viewAdminManage']);
        Route::get('/admin/user/{id}/edit', [App\Http\Controllers\StaffController::class, 'viewAdminEdit']);

        Route::prefix('cms-user')->group(function () {
            Route::get('manage-product-details/{parent_id}', [App\Http\Controllers\ManageProductDetailController::class, 'index'])->name('manage-product-details.index');
            Route::post('manage-product-details/{parent_id}', [App\Http\Controllers\ManageProductDetailController::class, 'storeOrUpdate'])->name('manage-product-details.storeOrUpdate');
            Route::delete('manage-product-details/{parent_id}', [App\Http\Controllers\ManageProductDetailController::class, 'destroy'])->name('manage-product-details.destroy');

            // Image management - local DB
            Route::post('product-images/{parentId}/upload', function (\Illuminate\Http\Request $request, $parentId) {
                $request->validate(['images.*' => 'image|mimes:jpg,jpeg,png,webp|max:5120']);
                $maxPos = \App\Models\ProductImage::where('parent_id', $parentId)->max('position') ?? 0;
                foreach ($request->file('images', []) as $image) {
                    $maxPos++;
                    \App\Models\ProductImage::create([
                        'parent_id' => $parentId,
                        'image' => $image->store('product-images', 'public'),
                        'type' => $request->input('type', 'exterior'),
                        'position' => $maxPos,
                        'created_by' => auth()->id(),
                    ]);
                }
                return back()->with('success', 'Gambar berhasil diupload.');
            })->name('product-images.upload');

            Route::delete('product-images/{id}/delete', function ($id) {
                $img = \App\Models\ProductImage::findOrFail($id);
                $img->delete();
                return back()->with('success', 'Gambar berhasil dihapus.');
            })->name('product-images.delete');

            Route::get('product-images/{parentId}/manage', [App\Http\Controllers\ProductImageController::class, 'manageImages'])->name('product-images.manage');
            Route::post('product-images/reorder', function (\Illuminate\Http\Request $request) {
                $request->validate(['images' => 'required|array']);
                foreach ($request->images as $item) {
                    \App\Models\ProductImage::where('id', $item['id'])->update(['position' => $item['position']]);
                }
                return response()->json(['success' => true]);
            })->name('product-images.reorder');

            Route::post('product-images/{id}/update-label', function (\Illuminate\Http\Request $request, $id) {
                $img = \App\Models\ProductImage::findOrFail($id);
                $img->description = $request->input('description', '');
                $img->save();
                return response()->json(['success' => true]);
            })->name('product-images.update-label');
        });

        Route::prefix('cms')->group(function () {

            // ✅ FIX #1: Tambahkan 'use' untuk FasilitasTransactionController
            Route::resource('fasilitas-transactions', 'FasilitasTransactionController');

            Route::prefix("manage-product")->group(function () {
                // Cluster management (new flow)
                Route::get('/', [App\Http\Controllers\ClusterController::class, 'index']);
                Route::get('/cluster/create', [App\Http\Controllers\ClusterController::class, 'create']);
                Route::post('/cluster/store', [App\Http\Controllers\ClusterController::class, 'store']);
                Route::get('/cluster/{id}', [App\Http\Controllers\ClusterController::class, 'show']);
                Route::get('/cluster/{id}/edit', [App\Http\Controllers\ClusterController::class, 'edit']);
                Route::post('/cluster/{id}/update', [App\Http\Controllers\ClusterController::class, 'update']);
                Route::delete('/cluster/{id}/delete', [App\Http\Controllers\ClusterController::class, 'destroy']);

                // Unit management within cluster
                Route::get('/cluster/{clusterId}/unit/create', [App\Http\Controllers\ClusterController::class, 'createUnit']);
                Route::post('/cluster/{clusterId}/unit/store', [App\Http\Controllers\ClusterController::class, 'storeUnit']);

                // Legacy routes (keep for existing edit flow)
                Route::get('/create', [App\Http\Controllers\ManageProductController::class, 'viewCreate']);
                Route::post('/store', [App\Http\Controllers\ManageProductController::class, 'store']);
                Route::get('/edit/{parentId}/{id}/', [App\Http\Controllers\ManageProductController::class, 'viewEdit']);
                Route::post('/info/{uuid}/update', [App\Http\Controllers\ManageProductController::class, 'updateInfo']);
                Route::post('/all/{uuid}/update', [App\Http\Controllers\ManageProductController::class, 'updateAll']);
                Route::post('/status/{uuid}/update', [App\Http\Controllers\ManageProductController::class, 'updateStatus']);
                Route::delete('/delete/{uuid}', [App\Http\Controllers\ManageProductController::class, 'destroy'])->name('manage-product.destroy');
                Route::post('/price/{parentId}/{id}/update', [App\Http\Controllers\ProductPriceController::class, 'updatePriceFe']);
                Route::post('/unit-facilities/{parentId}/{id}/update', [App\Http\Controllers\ManageProductController::class, 'updateFacility']);
                Route::post('/visibility/{parentId}/{id}/update', [App\Http\Controllers\ManageProductDetailController::class, 'updateVisibility']);
            });

            Route::get('fasilitas', [App\Http\Controllers\FasilitasController::class, 'index'])->name('fasilitas.index');
            Route::get('fasilitas/create', [App\Http\Controllers\FasilitasController::class, 'create'])->name('fasilitas.create');
            Route::post('fasilitas/store', [App\Http\Controllers\FasilitasController::class, 'store'])->name('fasilitas.store');
            Route::get('fasilitas/edit/{id}', [App\Http\Controllers\FasilitasController::class, 'edit'])->name('fasilitas.edit');
            Route::put('fasilitas/{id}/update/', [App\Http\Controllers\FasilitasController::class, 'update'])->name('fasilitas.update');
            Route::get('fasilitas/{id}/destroy', [App\Http\Controllers\FasilitasController::class, 'destroy'])->name('fasilitas.destroy');

            // Sales management
            Route::get('sales', function () {
                $sales = \App\Models\Sales::orderBy('name')->get();
                return view('sales.index', compact('sales'));
            });
            Route::post('sales/store', function (\Illuminate\Http\Request $request) {
                $request->validate(['name' => 'required|string|max:255', 'phone' => 'nullable|string|max:50']);
                \App\Models\Sales::create($request->only('name', 'phone'));
                return back()->with('success', 'Sales berhasil ditambahkan.');
            });
            Route::post('sales/{id}/update', function (\Illuminate\Http\Request $request, $id) {
                $request->validate(['name' => 'required|string|max:255', 'phone' => 'nullable|string|max:50']);
                \App\Models\Sales::findOrFail($id)->update($request->only('name', 'phone'));
                return back()->with('success', 'Sales berhasil diperbarui.');
            });
            Route::post('sales/{id}/toggle', function ($id) {
                $sales = \App\Models\Sales::findOrFail($id);
                $sales->update(['is_active' => !$sales->is_active]);
                return back()->with('success', 'Status sales berhasil diubah.');
            });
            Route::delete('sales/{id}/delete', function ($id) {
                \App\Models\Sales::findOrFail($id)->delete();
                return back()->with('success', 'Sales berhasil dihapus.');
            });

            // Leads / Share Links
            Route::get('leads', function () {
                $leads = \App\Models\ShareLink::with(['sales', 'product'])->orderBy('created_at', 'desc')->get();
                return view('leads.index', compact('leads'));
            });
            Route::post('leads/{id}/toggle', function ($id) {
                $link = \App\Models\ShareLink::findOrFail($id);
                $link->update(['is_active' => !$link->is_active]);
                return back()->with('success', 'Status link berhasil diubah.');
            });

            // Approvals
            Route::get('approvals', function () {
                $requests = \App\Models\ApprovalRequest::with(['requester', 'product'])->orderByRaw("FIELD(status, 'pending', 'approved', 'rejected')")->orderBy('created_at', 'desc')->get();
                return view('approvals.index', compact('requests'));
            });
            Route::get('approvals/{id}/review', function ($id) {
                $request = \App\Models\ApprovalRequest::with(['requester', 'product'])->findOrFail($id);
                $product = $request->product;
                $cluster = \App\Models\Cluster::find($product->cluster_id);
                $detail = \App\Models\ProductDetail::where('parent_id', $product->uuid)->first();
                $price = \App\Models\ProductPrice::where('parent_id', $product->uuid)->first();
                $unitImages = \App\Models\ProductImage::where('parent_id', $product->uuid)->where(function($q) { $q->where('type', '!=', 'fasad')->orWhereNull('type'); })->orderBy('position')->get();
                $fasadImages = \App\Models\ProductImage::where('parent_id', $product->uuid)->where('type', 'fasad')->orderBy('position')->get();
                $fasilitas = \App\Models\FasilitasTransaction::with('fasilitas')->where('parent_id', (string)($product->cluster_id ?? $product->uuid))->get();
                return view('approvals.review', compact('request', 'product', 'cluster', 'detail', 'price', 'unitImages', 'fasadImages', 'fasilitas'));
            });
            Route::post('approvals/{id}/approve', function ($id) {
                $req = \App\Models\ApprovalRequest::findOrFail($id);
                if ($req->status !== 'pending') return redirect('cms/approvals')->with('error', 'Request sudah diproses sebelumnya.');
                $req->update(['status' => 'approved', 'handled_by' => auth()->id()]);
                \App\Models\Product::where('uuid', $req->product_uuid)->update(['status' => 'published']);
                \App\Models\CmsNotification::create([
                    'user_id' => $req->requested_by,
                    'type' => 'approval_approved',
                    'title' => 'Produk Disetujui ✓',
                    'message' => 'Disetujui oleh ' . auth()->user()->name . '. Produk sudah tayang di website.',
                    'link' => url('cms/manage-product/edit/' . $req->product_uuid . '/' . $req->product_uuid),
                ]);
                return redirect('cms/approvals')->with('success', 'Produk berhasil di-approve dan dipublish.');
            });
            Route::post('approvals/{id}/reject', function (\Illuminate\Http\Request $request, $id) {
                $req = \App\Models\ApprovalRequest::findOrFail($id);
                if ($req->status !== 'pending') return redirect('cms/approvals')->with('error', 'Request sudah diproses sebelumnya.');
                $note = $request->input('rejection_note', '');
                $req->update(['status' => 'rejected', 'handled_by' => auth()->id(), 'rejection_note' => $note]);
                \App\Models\CmsNotification::create([
                    'user_id' => $req->requested_by,
                    'type' => 'approval_rejected',
                    'title' => 'Produk Ditolak ✕',
                    'message' => 'Ditolak oleh ' . auth()->user()->name . '. Alasan: ' . ($note ?: '-'),
                    'link' => url('cms/manage-product/edit/' . $req->product_uuid . '/' . $req->product_uuid),
                ]);
                return redirect('cms/approvals')->with('success', 'Permintaan ditolak. Notifikasi terkirim ke Admin.');
            });
        });
    });

    Route::prefix('company-profile')->group(function () {
        Route::prefix('basic-info')->group(function () {
            Route::get("/", [App\Http\Controllers\BasicInfoController::class, 'index']);
            Route::post('store', [App\Http\Controllers\BasicInfoController::class, 'store']);
        });

        Route::middleware("killa")->prefix('slider')->group(function () {
            Route::get('/', [App\Http\Controllers\MyProfileSliderController::class, 'manageSlider']);
            Route::post('store', [App\Http\Controllers\MyProfileSliderController::class, 'store']);
            Route::get('{id}/delete', [App\Http\Controllers\MyProfileSliderController::class, 'destroy']);
            Route::get('{id}/edit', [App\Http\Controllers\MyProfileSliderController::class, 'viewEdit']);
            Route::post('update', [App\Http\Controllers\MyProfileSliderController::class, 'update']);
        });
    });

    // E-Catalog Settings (disclaimer, KPR config, etc.)
    Route::prefix('cms/settings')->group(function () {
        Route::get('/', function () {
            $disclaimer = \App\Models\CatalogSetting::get('price_disclaimer', '');
            $kprConfig = json_decode(\App\Models\CatalogSetting::get('kpr_config', json_encode([
                'dp' => ['min' => 5, 'max' => 100, 'default' => 5],
                'jangkaWaktu' => ['min' => 3, 'max' => 30, 'default' => 3],
                'periodeBunga' => ['min' => 1, 'max' => 5, 'default' => 1],
                'sukuBungaTetap' => ['min' => 0, 'max' => 15, 'default' => 4, 'step' => 0.1],
                'sukuBungaFloating' => ['min' => 0, 'max' => 15, 'default' => 11, 'step' => 0.1],
            ])), true);
            return view('cms.settings', compact('disclaimer', 'kprConfig'));
        })->name('cms.settings');

        Route::post('/disclaimer', function (\Illuminate\Http\Request $request) {
            $request->validate(['price_disclaimer' => 'nullable|string|max:1000']);
            \App\Models\CatalogSetting::set('price_disclaimer', $request->price_disclaimer, auth()->id());
            return back()->with('success', 'Disclaimer berhasil diperbarui.');
        })->name('cms.settings.disclaimer');

        Route::post('/kpr', function (\Illuminate\Http\Request $request) {
            $request->validate([
                'dp_min' => 'required|numeric|min:0|max:100',
                'dp_max' => 'required|numeric|min:0|max:100',
                'dp_default' => 'required|numeric|min:0|max:100',
                'jangka_waktu_min' => 'required|integer|min:1|max:30',
                'jangka_waktu_max' => 'required|integer|min:1|max:30',
                'jangka_waktu_default' => 'required|integer|min:1|max:30',
                'periode_bunga_min' => 'required|integer|min:1|max:10',
                'periode_bunga_max' => 'required|integer|min:1|max:10',
                'periode_bunga_default' => 'required|integer|min:1|max:10',
                'suku_bunga_tetap_min' => 'required|numeric|min:0|max:100',
                'suku_bunga_tetap_max' => 'required|numeric|min:0|max:100',
                'suku_bunga_tetap_default' => 'required|numeric|min:0|max:100',
                'suku_bunga_tetap_step' => 'required|numeric|min:0.01|max:10',
                'suku_bunga_floating_min' => 'required|numeric|min:0|max:100',
                'suku_bunga_floating_max' => 'required|numeric|min:0|max:100',
                'suku_bunga_floating_default' => 'required|numeric|min:0|max:100',
                'suku_bunga_floating_step' => 'required|numeric|min:0.01|max:10',
            ]);

            $kprConfig = [
                'dp' => [
                    'min' => (float) $request->dp_min,
                    'max' => (float) $request->dp_max,
                    'default' => (float) $request->dp_default,
                ],
                'jangkaWaktu' => [
                    'min' => (int) $request->jangka_waktu_min,
                    'max' => (int) $request->jangka_waktu_max,
                    'default' => (int) $request->jangka_waktu_default,
                ],
                'periodeBunga' => [
                    'min' => (int) $request->periode_bunga_min,
                    'max' => (int) $request->periode_bunga_max,
                    'default' => (int) $request->periode_bunga_default,
                ],
                'sukuBungaTetap' => [
                    'min' => (float) $request->suku_bunga_tetap_min,
                    'max' => (float) $request->suku_bunga_tetap_max,
                    'default' => (float) $request->suku_bunga_tetap_default,
                    'step' => (float) $request->suku_bunga_tetap_step,
                ],
                'sukuBungaFloating' => [
                    'min' => (float) $request->suku_bunga_floating_min,
                    'max' => (float) $request->suku_bunga_floating_max,
                    'default' => (float) $request->suku_bunga_floating_default,
                    'step' => (float) $request->suku_bunga_floating_step,
                ],
            ];

            \App\Models\CatalogSetting::set('kpr_config', json_encode($kprConfig), auth()->id());
            return back()->with('success', 'Pengaturan simulasi KPR berhasil disimpan.');
        })->name('cms.settings.kpr');
    });
});

Route::get('logout', function () {
    auth()->logout();
    Session()->flush();
    $cookie = cookie()->forget('killaToken');
    return Redirect::to('/')->withCookie($cookie);
})->name('logout');

// ✅ FIX #3: Hapus route duplikat di bawah ini — sudah ditangani di dalam group auth di atas
// Route ini ada di luar middleware 'auth', menyebabkan konflik dan halaman tidak terbuka
// Route::post('/cms/manage-product/unit-facilities/{parentId}/{childId}/update', [ProductDetailController::class, 'update']);