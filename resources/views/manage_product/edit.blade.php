@extends('template')

@section('page-heading')
    <h4>Edit Unit — {{ $product->parent_name }}</h4>
    <p>{{ $product->category_name }} {{ $product->block_unit }}</p>
@endsection

@section('style')
    <style>
        .form-card { border: none; border-radius: 14px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
        .section-title { font-size: 14px; font-weight: 700; color: #1a1a1a; margin-bottom: 16px; padding-bottom: 8px; border-bottom: 1px solid #f0f0f0; }
        .spec-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        @media(max-width: 768px) { .spec-grid { grid-template-columns: 1fr; } }
        .img-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 12px; }
        .img-card {
            width: 100%; aspect-ratio: 1; border-radius: 10px; overflow: hidden;
            position: relative; background: #f5f5f5; border: 1px solid #eee;
        }
        .img-card img { width: 100%; height: 100%; object-fit: cover; }
        .img-card .remove-btn {
            position: absolute; top: 4px; right: 4px; width: 22px; height: 22px;
            border-radius: 50%; background: rgba(0,0,0,0.6); color: #fff; border: none;
            font-size: 12px; display: flex; align-items: center; justify-content: center; cursor: pointer;
        }
        .img-add-card {
            width: 100%; aspect-ratio: 1; border-radius: 10px; border: 2px dashed #ddd;
            display: flex; align-items: center; justify-content: center; cursor: pointer;
            background: #fafafa; transition: border-color 0.2s; position: relative;
        }
        .img-add-card:hover { border-color: #3a7d44; }
        .img-add-card i { font-size: 24px; color: #bbb; }
    </style>
@endsection

@section('page-content')
    <section class="section">
        @include('components.message')
    </section>

    <form id="mainForm" action="{{ url('cms/manage-product/all/' . $product->uuid . '/update') }}" method="POST">
        @csrf

        <!-- IDENTITAS -->
        <div class="card form-card mb-3">
            <div class="card-body p-4">
                <div class="section-title">Identitas Unit</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Tipe</label>
                        <input type="text" name="category_name" class="form-control" value="{{ $product->category_name }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Blok / No. Unit</label>
                        <input type="text" name="block_unit" class="form-control" value="{{ $product->block_unit }}">
                    </div>
                </div>

                <!-- Promo -->
                <div class="mt-3 p-3" style="background:#fffbf0; border-radius:10px; border:1px solid #ffe0b2;">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="is_best_deal" name="is_best_deal" value="1"
                            {{ $product->is_best_deal ? 'checked' : '' }}>
                        <label class="form-check-label fw-medium" for="is_best_deal"><span class="badge bg-danger">BEST DEAL</span></label>
                    </div>

                    <label class="form-label fw-medium" style="font-size:13px;">List Promo</label>
                    <div id="promoList" class="d-flex flex-wrap gap-2 mb-2">
                        @php $promoItems = array_filter(array_map('trim', explode("\n", $product->promo_text ?? ''))); @endphp
                        @foreach($promoItems as $item)
                            <span class="badge d-flex align-items-center gap-1" style="background:#eaf5ec;color:#2e7d32;font-size:12px;padding:6px 10px;border-radius:20px;">
                                {{ $item }}
                                <button type="button" onclick="this.parentElement.remove();syncPromo()" style="background:none;border:none;color:#2e7d32;font-size:14px;cursor:pointer;line-height:1;">&times;</button>
                            </span>
                        @endforeach
                    </div>
                    <div class="d-flex gap-2">
                        <input type="text" id="promoInput" class="form-control form-control-sm" placeholder="Ketik promo lalu Enter" style="max-width:220px;" onkeydown="if(event.key==='Enter'){event.preventDefault();addPromo();}">
                        <button type="button" class="btn btn-sm" style="background:#eaf5ec;color:#2e7d32;border-radius:8px;" onclick="addPromo()">+ Tambah</button>
                    </div>
                    <textarea name="promo_text" id="promoHidden" style="display:none;">{{ $product->promo_text }}</textarea>
                </div>
            </div>
        </div>

        <!-- HARGA -->
        <div class="card form-card mb-3">
            <div class="card-body p-4">
                <div class="section-title">Harga</div>
                <label class="form-label fw-medium">Harga (Rupiah)</label>
                <input type="text" id="priceInput" name="price" class="form-control" value="{{ $product->price ? intval($product->price->price) : '' }}" placeholder="1.250.000.000">
            </div>
        </div>

        <!-- SPESIFIKASI -->
        <div class="card form-card mb-3">
            <div class="card-body p-4">
                <div class="section-title">Detail & Spesifikasi</div>
                @php
                    $d = $productInformationDetail;
                    $category = $product->cluster->category ?? 'perumahan';
                @endphp
                @include('manage_product.specs.' . $category)
            </div>
        </div>

    </form>

    <!-- GAMBAR -->
    <div class="card form-card mb-3">
        <div class="card-body p-4">
            <div class="section-title">Gambar Unit</div>
            <div class="img-grid" id="sortableImages">
                @php
                    $images = App\Models\ProductImage::where('parent_id', $product->uuid)->where(function($q) { $q->where('type', '!=', 'fasad')->orWhereNull('type'); })->orderBy('position')->get();
                @endphp
                @foreach($images as $img)
                    <div class="img-card" data-id="{{ $img->id }}" draggable="true" style="cursor:grab;">
                        <img src="{{ asset('storage/' . $img->image) }}" alt="Unit image" draggable="false">
                        <div style="position:absolute;top:4px;left:4px;background:rgba(0,0,0,0.6);color:#fff;width:20px;height:20px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;" class="pos-badge">{{ $loop->iteration }}</div>
                        <form action="{{ url('cms-user/product-images/'.$img->id.'/delete') }}" method="POST" class="delete-img-form">
                            @csrf @method('DELETE')
                            <button type="button" class="remove-btn btn-delete-img">&times;</button>
                        </form>
                    </div>
                @endforeach

                <form action="{{ url('cms-user/product-images/'.$product->uuid.'/upload') }}" method="POST" enctype="multipart/form-data" id="uploadForm" style="display:none;">
                    @csrf
                    <input type="hidden" name="type" value="exterior">
                    <input type="file" name="images[]" multiple accept="image/*" id="newImageInput">
                </form>
                <div class="img-add-card" onclick="document.getElementById('newImageInput').click()" style="cursor:pointer;">
                    <i class="bi bi-plus-lg"></i>
                </div>
            </div>
            <div id="newImagePreview" class="img-grid mt-2" style="display:none;"></div>
            <small class="text-muted mt-2 d-block">Drag gambar untuk ubah urutan. Urutan 1 = tampil pertama. Gambar baru disimpan saat klik "Simpan Semua".</small>
        </div>
    </div>

    <!-- GAMBAR FASAD -->
    <div class="card form-card mb-3">
        <div class="card-body p-4">
            <div class="section-title">Gambar Fasad (Denah Lantai)</div>
            <p class="text-muted" style="font-size:13px; margin-top:-8px; margin-bottom:12px;">Upload denah per lantai. Urutan upload = urutan lantai (1, 2, 3, dst).</p>
            <div id="fasadGrid" class="img-grid">
                @php
                    $fasadImages = App\Models\ProductImage::where('parent_id', $product->uuid)->where('type', 'fasad')->orderBy('position')->get();
                @endphp
                @foreach($fasadImages as $fImg)
                    <div class="img-card" data-id="{{ $fImg->id }}" draggable="true" style="cursor:grab;">
                        <img src="{{ asset('storage/' . $fImg->image) }}" alt="Fasad" draggable="false">
                        <div style="position:absolute;bottom:0;left:0;right:0;background:rgba(0,0,0,0.6);color:#fff;padding:4px 8px;font-size:11px;text-align:center;" class="fasad-pos-badge">Lantai {{ $loop->iteration }}</div>
                        <form action="{{ url('cms-user/product-images/'.$fImg->id.'/delete') }}" method="POST" class="delete-img-form">
                            @csrf @method('DELETE')
                            <button type="button" class="remove-btn btn-delete-img">&times;</button>
                        </form>
                    </div>
                @endforeach

                <form action="{{ url('cms-user/product-images/'.$product->uuid.'/upload') }}" method="POST" enctype="multipart/form-data" id="uploadFasadForm" style="display:none;">
                    @csrf
                    <input type="hidden" name="type" value="fasad">
                    <input type="file" name="images[]" multiple accept="image/*" id="newFasadInput">
                </form>
                <div class="img-add-card" onclick="document.getElementById('newFasadInput').click()" style="cursor:pointer;">
                    <i class="bi bi-plus-lg"></i>
                </div>
            </div>
            <div id="newFasadPreview" class="img-grid mt-2" style="display:none;"></div>
            <small class="text-muted mt-2 d-block">Drag untuk ubah urutan. Urutan 1 = Lantai 1. Gambar baru disimpan saat klik "Simpan Semua".</small>
        </div>
    </div>

    <!-- SAVE BAR (paling bawah) -->
    <div class="card form-card mb-5">
        <div class="card-body p-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <a href="{{ $product->cluster_id ? url('cms/manage-product/cluster/'.$product->cluster_id) : url('cms/manage-product') }}" class="btn btn-light px-3">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
                <div class="d-flex align-items-center gap-3">
                    <span class="fw-medium" style="font-size:14px;">Status:</span>
                    <label class="d-flex align-items-center gap-2" style="cursor:pointer;">
                        <input type="radio" name="status" value="draft" form="mainForm" {{ $product->status === 'draft' ? 'checked' : '' }} class="form-check-input m-0">
                        <span class="badge bg-secondary px-2 py-1">Draft</span>
                    </label>
                    <label class="d-flex align-items-center gap-2" style="cursor:pointer;">
                        <input type="radio" name="status" value="published" form="mainForm" {{ $product->status === 'published' ? 'checked' : '' }} class="form-check-input m-0" id="publishRadio">
                        <span class="badge text-white px-2 py-1" style="background:#3a7d44;">Published</span>
                    </label>
                    <button type="button" id="btnSaveAll" class="btn text-white px-4" style="background:#3a7d44; border-radius:10px;">
                        <i class="bi bi-check-circle me-1"></i> Simpan Semua
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- PIN Modal (for Admin trying to publish) -->
    @if(Auth::user()->role === 'admin')
    @php $pinSetting = \App\Models\ApprovalSetting::first(); @endphp
    <div class="modal fade" id="pinModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content" style="border-radius:14px;border:none;">
                <div class="modal-body text-center p-4">
                    <i class="bi bi-shield-lock" style="font-size:36px;color:#3a7d44;"></i>
                    <h6 class="fw-bold mt-2">Publish Produk</h6>

                    @if($pinSetting && $pinSetting->is_open)
                        <p class="text-muted" style="font-size:13px;">Masukkan PIN atau kirim permintaan approve.</p>
                        <div id="pinSection">
                            <input type="text" id="pinInput" class="form-control text-center fw-bold mb-2" maxlength="6" placeholder="PIN" style="font-size:20px;letter-spacing:6px;">
                            <div id="pinError" class="text-danger mb-2" style="font-size:12px;display:none;"></div>
                            <button type="button" class="btn text-white w-100 mb-2" style="background:#3a7d44;border-radius:8px;" onclick="verifyPin()">Verifikasi PIN</button>
                        </div>
                    @else
                        <p class="text-muted" style="font-size:13px;">PIN sedang ditutup. Kirim permintaan ke Approval atau simpan sebagai Draft.</p>
                    @endif

                    <div style="border-top:1px solid #eee;padding-top:12px;margin-top:8px;">
                        <button type="button" class="btn btn-outline-primary btn-sm w-100 mb-2" onclick="requestApproval()">
                            <i class="bi bi-send me-1"></i>Kirim ke Approval
                        </button>
                        <div id="reqSuccess" class="text-success mt-1 mb-2" style="font-size:12px;display:none;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Modal Hapus Gambar -->
    <div class="modal fade" id="deleteImageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content" style="border-radius:14px;border:none;">
                <div class="modal-body text-center p-4">
                    <i class="bi bi-exclamation-triangle" style="font-size:36px;color:#e65100;"></i>
                    <h6 class="fw-bold mt-2">Hapus Gambar?</h6>
                    <p class="text-muted" style="font-size:13px;">Gambar yang dihapus tidak bisa dikembalikan.</p>
                    <div class="d-flex gap-2 justify-content-center mt-3">
                        <button type="button" class="btn btn-light px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-danger px-3" id="confirmDeleteImg">Hapus</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Delete image modal
            let deleteForm = null;
            document.querySelectorAll('.btn-delete-img').forEach(btn => {
                btn.addEventListener('click', function() {
                    deleteForm = this.closest('.delete-img-form');
                    $('#deleteImageModal').modal('show');
                });
            });
            document.getElementById('confirmDeleteImg').addEventListener('click', function() {
                if (deleteForm) deleteForm.submit();
            });

            // Save button with PIN check for admin
            const userRole = '{{ Auth::user()->role }}';
            document.getElementById('btnSaveAll').addEventListener('click', function() {
                const publishRadio = document.getElementById('publishRadio');
                const isPublishing = publishRadio && publishRadio.checked;
                const wasPublished = '{{ $product->status }}' === 'published';

                // Admin needs PIN: when publishing OR when editing already-published product
                if (userRole === 'admin' && (isPublishing || wasPublished)) {
                    $('#pinModal').modal('show');
                } else {
                    submitAllForms();
                }
            });

            async function submitAllForms() {
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                // Upload new unit images if any
                const imgInput = document.getElementById('newImageInput');
                if (imgInput && imgInput.files.length > 0) {
                    const fd = new FormData();
                    fd.append('_token', token);
                    fd.append('type', 'exterior');
                    for (let f of imgInput.files) fd.append('images[]', f);
                    await fetch('{{ url("cms-user/product-images/".$product->uuid."/upload") }}', { method: 'POST', body: fd });
                }

                // Upload new fasad images if any
                const fasadInp = document.getElementById('newFasadInput');
                if (fasadInp && fasadInp.files.length > 0) {
                    const fd2 = new FormData();
                    fd2.append('_token', token);
                    fd2.append('type', 'fasad');
                    for (let f of fasadInp.files) fd2.append('images[]', f);
                    await fetch('{{ url("cms-user/product-images/".$product->uuid."/upload") }}', { method: 'POST', body: fd2 });
                }

                // Submit main form
                document.getElementById('mainForm').submit();
            }

            // Price formatter
            const priceInput = document.getElementById('priceInput');
            if (priceInput) {
                let rawValue = String(priceInput.value).replace(/[^\d]/g, '');
                if (rawValue && rawValue !== '0') {
                    priceInput.value = rawValue.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                } else {
                    priceInput.value = '';
                }
                priceInput.addEventListener('input', function() {
                    let raw = this.value.replace(/[^\d]/g, '');
                    if (raw) { this.value = raw.replace(/\B(?=(\d{3})+(?!\d))/g, '.'); }
                });
                document.getElementById('mainForm').addEventListener('submit', function() {
                    priceInput.value = priceInput.value.replace(/[^\d]/g, '');
                });
            }

            // Image upload - preview only, submit on save
            document.getElementById('newImageInput').addEventListener('change', function() {
                if (this.files.length > 0) {
                    const preview = document.getElementById('newImagePreview');
                    preview.style.display = 'grid';
                    preview.innerHTML = '';
                    for (let file of this.files) {
                        const reader = new FileReader();
                        reader.onload = function(ev) {
                            const card = document.createElement('div');
                            card.className = 'img-card';
                            card.style.border = '2px solid #3a7d44';
                            card.innerHTML = '<img src="' + ev.target.result + '" style="width:100%;height:100%;object-fit:cover;"><div style="position:absolute;bottom:0;left:0;right:0;background:#3a7d44;color:#fff;padding:2px;font-size:10px;text-align:center;">Baru</div>';
                            preview.appendChild(card);
                        };
                        reader.readAsDataURL(file);
                    }
                }
            });

            // Drag & Drop reorder
            const grid = document.getElementById('sortableImages');
            let dragEl = null;

            grid.addEventListener('dragstart', function(e) {
                if (!e.target.classList.contains('img-card')) return;
                dragEl = e.target;
                dragEl.style.opacity = '0.4';
                e.dataTransfer.effectAllowed = 'move';
            });

            grid.addEventListener('dragend', function(e) {
                if (!e.target.classList.contains('img-card')) return;
                e.target.style.opacity = '1';
                grid.querySelectorAll('.img-card').forEach(c => c.style.borderColor = '');
                if (dragEl) saveOrder();
                dragEl = null;
            });

            grid.addEventListener('dragover', function(e) { e.preventDefault(); });

            grid.addEventListener('dragenter', function(e) {
                const target = e.target.closest('.img-card');
                if (target && target !== dragEl) {
                    target.style.borderColor = '#3a7d44';
                    target.style.borderStyle = 'solid';
                    target.style.borderWidth = '2px';
                }
            });

            grid.addEventListener('dragleave', function(e) {
                const target = e.target.closest('.img-card');
                if (target) target.style.borderColor = '';
            });

            grid.addEventListener('drop', function(e) {
                e.preventDefault();
                const target = e.target.closest('.img-card');
                if (!target || !dragEl || target === dragEl) return;
                target.style.borderColor = '';

                const cards = [...grid.querySelectorAll('.img-card')];
                const fromIdx = cards.indexOf(dragEl);
                const toIdx = cards.indexOf(target);
                if (fromIdx < toIdx) {
                    target.after(dragEl);
                } else {
                    target.before(dragEl);
                }
            });

            async function saveOrder() {
                const cards = grid.querySelectorAll('.img-card');
                const order = [];
                cards.forEach((c, i) => {
                    c.querySelector('.pos-badge').textContent = i + 1;
                    order.push({ id: parseInt(c.dataset.id), position: i + 1 });
                });

                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                try {
                    const resp = await fetch('/cms-user/product-images/reorder', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
                        body: JSON.stringify({ images: order })
                    });
                    const data = await resp.json();
                    if (!data.success) alert('Gagal simpan urutan');
                } catch (err) {
                    alert('Error: ' + err.message);
                }
            }
        });

        function verifyPin() {
            const pin = document.getElementById('pinInput').value;
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            fetch('/api/verify-pin', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                body: JSON.stringify({ pin: pin })
            }).then(r=>r.json()).then(data => {
                if (data.success) {
                    $('#pinModal').modal('hide');
                    submitAllForms();
                } else {
                    document.getElementById('pinError').style.display = 'block';
                    document.getElementById('pinError').textContent = data.message || 'PIN salah';
                    if (data.closed) {
                        document.getElementById('pinSection').style.opacity = '0.4';
                        document.getElementById('pinSection').style.pointerEvents = 'none';
                    }
                }
            });
        }

        function requestApproval() {
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            fetch('/api/request-approval', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                body: JSON.stringify({ product_uuid: '{{ $product->uuid }}' })
            }).then(r=>r.json()).then(data => {
                if (data.success) {
                    // Redirect to notifications with success
                    window.location.href = '/notifications?sent=1';
                } else {
                    const el = document.getElementById('reqSuccess');
                    el.style.display = 'block';
                    el.style.color = '#e65100';
                    el.textContent = data.message;
                }
            });
        }

        // Promo tag management
        function addPromo() {
            const input = document.getElementById('promoInput');
            const val = input.value.trim();
            if (!val) return;

            const list = document.getElementById('promoList');
            const tag = document.createElement('span');
            tag.className = 'badge d-flex align-items-center gap-1';
            tag.style.cssText = 'background:#eaf5ec;color:#2e7d32;font-size:12px;padding:6px 10px;border-radius:20px;';
            tag.innerHTML = val + '<button type="button" onclick="this.parentElement.remove();syncPromo()" style="background:none;border:none;color:#2e7d32;font-size:14px;cursor:pointer;line-height:1;">&times;</button>';
            list.appendChild(tag);

            input.value = '';
            syncPromo();
        }

        function syncPromo() {
            const tags = document.querySelectorAll('#promoList .badge');
            const values = [];
            tags.forEach(t => {
                const text = t.childNodes[0].textContent.trim();
                if (text) values.push(text);
            });
            document.getElementById('promoHidden').value = values.join('\n');
        }

        function saveFasadLabel(btn) {
            const input = btn.parentElement.querySelector('.fasad-label-input');
            const id = input.dataset.id;
            const label = input.value;
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            fetch('/cms-user/product-images/' + id + '/update-label', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
                body: JSON.stringify({ description: label })
            }).then(r => r.json()).then(data => {
                if (data.success) {
                    btn.textContent = '✓';
                    btn.style.background = '#3a7d44';
                    btn.style.color = '#fff';
                    setTimeout(() => { btn.textContent = 'Simpan'; btn.style.background = '#eaf5ec'; btn.style.color = '#3a7d44'; }, 1500);
                }
            });
        }

        // Fasad upload - preview only, submit on save
        const fasadInput = document.getElementById('newFasadInput');
        if (fasadInput) {
            fasadInput.addEventListener('change', function() {
                if (this.files.length > 0) {
                    const preview = document.getElementById('newFasadPreview');
                    preview.style.display = 'grid';
                    preview.innerHTML = '';
                    for (let file of this.files) {
                        const reader = new FileReader();
                        reader.onload = function(ev) {
                            const card = document.createElement('div');
                            card.className = 'img-card';
                            card.style.border = '2px solid #3a7d44';
                            card.innerHTML = '<img src="' + ev.target.result + '" style="width:100%;height:100%;object-fit:cover;"><div style="position:absolute;bottom:0;left:0;right:0;background:#3a7d44;color:#fff;padding:2px;font-size:10px;text-align:center;">Baru</div>';
                            preview.appendChild(card);
                        };
                        reader.readAsDataURL(file);
                    }
                }
            });
        }
        const fasadGridEl = document.getElementById('fasadGrid');
        let fasadDragEl = null;

        if (fasadGridEl) {
            fasadGridEl.addEventListener('dragstart', function(e) {
                if (!e.target.classList.contains('img-card')) return;
                fasadDragEl = e.target;
                fasadDragEl.style.opacity = '0.4';
                e.dataTransfer.effectAllowed = 'move';
            });
            fasadGridEl.addEventListener('dragend', function(e) {
                if (!e.target.classList.contains('img-card')) return;
                e.target.style.opacity = '1';
                fasadGridEl.querySelectorAll('.img-card').forEach(c => c.style.borderColor = '');
                if (fasadDragEl) saveFasadOrder();
                fasadDragEl = null;
            });
            fasadGridEl.addEventListener('dragover', function(e) { e.preventDefault(); });
            fasadGridEl.addEventListener('dragenter', function(e) {
                const target = e.target.closest('.img-card');
                if (target && target !== fasadDragEl) {
                    target.style.borderColor = '#3a7d44';
                    target.style.borderStyle = 'solid';
                    target.style.borderWidth = '2px';
                }
            });
            fasadGridEl.addEventListener('dragleave', function(e) {
                const target = e.target.closest('.img-card');
                if (target) target.style.borderColor = '';
            });
            fasadGridEl.addEventListener('drop', function(e) {
                e.preventDefault();
                const target = e.target.closest('.img-card');
                if (!target || !fasadDragEl || target === fasadDragEl) return;
                target.style.borderColor = '';
                const cards = [...fasadGridEl.querySelectorAll('.img-card')];
                const fromIdx = cards.indexOf(fasadDragEl);
                const toIdx = cards.indexOf(target);
                if (fromIdx < toIdx) { target.after(fasadDragEl); } else { target.before(fasadDragEl); }
            });
        }

        async function saveFasadOrder() {
            const cards = fasadGridEl.querySelectorAll('.img-card');
            const order = [];
            cards.forEach((c, i) => {
                c.querySelector('.fasad-pos-badge').textContent = 'Lantai ' + (i + 1);
                order.push({ id: parseInt(c.dataset.id), position: i + 1 });
            });
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            try {
                await fetch('/cms-user/product-images/reorder', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token, 'Accept': 'application/json' },
                    body: JSON.stringify({ images: order })
                });
            } catch (err) { /* silent */ }
        }

        // Sync on form submit
        document.getElementById('mainForm').addEventListener('submit', function() {
            syncPromo();
        });
    </script>
@endpush
