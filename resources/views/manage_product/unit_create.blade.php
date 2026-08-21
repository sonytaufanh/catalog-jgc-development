@extends('template')

@section('page-heading')
    <h4>Tambah Unit — {{ $cluster->name }}</h4>
    <p>Tambah tipe unit baru di cluster ini</p>
@endsection

@section('style')
    <style>
        .form-card { border: none; border-radius: 14px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
        .section-title { font-size: 14px; font-weight: 700; color: #1a1a1a; margin-bottom: 16px; padding-bottom: 8px; border-bottom: 1px solid #f0f0f0; }
        .spec-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        @media(max-width: 768px) { .spec-grid { grid-template-columns: 1fr; } }
        .img-upload-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 12px; }
        .img-upload-card {
            width: 100%; aspect-ratio: 1; border-radius: 10px; border: 2px dashed #ddd;
            display: flex; align-items: center; justify-content: center; cursor: pointer;
            overflow: hidden; position: relative; background: #fafafa; transition: border-color 0.2s;
        }
        .img-upload-card:hover { border-color: #3a7d44; }
        .img-upload-card img { width: 100%; height: 100%; object-fit: cover; position: absolute; top: 0; left: 0; }
        .img-upload-card .placeholder-icon { font-size: 24px; color: #ccc; }
        .img-upload-card .remove-btn {
            position: absolute; top: 4px; right: 4px; width: 20px; height: 20px;
            border-radius: 50%; background: rgba(0,0,0,0.6); color: #fff; border: none;
            font-size: 12px; display: flex; align-items: center; justify-content: center;
            cursor: pointer; z-index: 2;
        }
        .img-upload-card .pos-badge {
            position: absolute; top: 4px; left: 4px; width: 20px; height: 20px;
            border-radius: 50%; background: rgba(0,0,0,0.6); color: #fff;
            font-size: 11px; font-weight: 700; display: flex; align-items: center; justify-content: center;
        }
    </style>
@endsection

@section('page-content')
    <section class="section">
        @include('components.message')
    </section>

    <form action="{{ url('cms/manage-product/cluster/'.$cluster->id.'/unit/store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- IDENTITAS UNIT -->
        <div class="card form-card mb-3">
            <div class="card-body p-4">
                <div class="section-title">Identitas Unit</div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Tipe Produk <span class="text-danger">*</span></label>
                        <input type="text" name="category_name" class="form-control" placeholder="contoh: L5" value="{{ old('category_name') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-medium">Blok / No. Unit</label>
                        <input type="text" name="block_unit" class="form-control" placeholder="contoh: i8" value="{{ old('block_unit') }}">
                    </div>
                </div>
            </div>
        </div>

        <!-- PROMO -->
        <div class="card form-card mb-3">
            <div class="card-body p-4">
                <div class="section-title">Promo</div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="is_best_deal" name="is_best_deal" value="1">
                    <label class="form-check-label" for="is_best_deal"><span class="badge bg-danger">BEST DEAL</span></label>
                </div>

                <label class="form-label fw-medium" style="font-size:13px;">List Promo</label>
                <div id="promoList" class="d-flex flex-wrap gap-2 mb-2"></div>
                <div class="d-flex gap-2">
                    <input type="text" id="promoInput" class="form-control form-control-sm" placeholder="Ketik promo lalu Enter" style="max-width:220px;" onkeydown="if(event.key==='Enter'){event.preventDefault();addPromo();}">
                    <button type="button" class="btn btn-sm" style="background:#eaf5ec;color:#2e7d32;border-radius:8px;" onclick="addPromo()">+ Tambah</button>
                </div>
                <textarea name="promo_text" id="promoHidden" style="display:none;">{{ old('promo_text') }}</textarea>
            </div>
        </div>

        <!-- HARGA -->
        <div class="card form-card mb-3">
            <div class="card-body p-4">
                <div class="section-title">Harga</div>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-medium">Harga (Rupiah)</label>
                        <input type="text" name="price" id="price_input" class="form-control" placeholder="1.250.000.000" value="{{ old('price') }}">
                    </div>
                </div>
            </div>
        </div>

        <!-- SPESIFIKASI -->
        <div class="card form-card mb-3">
            <div class="card-body p-4">
                <div class="section-title">Detail & Spesifikasi</div>
                @php $d = (object)[]; @endphp
                @include('manage_product.specs.' . ($cluster->category ?? 'perumahan'))
            </div>
        </div>

        <!-- GAMBAR -->
        <div class="card form-card mb-3">
            <div class="card-body p-4">
                <div class="section-title">Gambar Unit</div>
                <div class="img-upload-grid" id="imageGrid">
                    <!-- Preview cards will be inserted here by JS -->
                    <label class="img-upload-card" id="addImageBtn">
                        <input type="file" name="images[]" multiple accept="image/*" style="position:absolute;width:1px;height:1px;opacity:0;overflow:hidden;" id="imageInput">
                        <span class="placeholder-icon"><i class="bi bi-plus-lg"></i></span>
                    </label>
                </div>
                <small class="text-muted mt-2 d-block">Drag gambar untuk ubah urutan. Urutan 1 = tampil pertama.</small>
            </div>
        </div>

        <!-- GAMBAR FASAD -->
        <div class="card form-card mb-3">
            <div class="card-body p-4">
                <div class="section-title">Gambar Fasad (Denah Lantai)</div>
                <p class="text-muted" style="font-size:13px; margin-top:-8px; margin-bottom:12px;">Upload denah per lantai. Urutan upload = urutan lantai (1, 2, 3, dst).</p>
                <div class="img-upload-grid" id="fasadGrid">
                    <label class="img-upload-card" id="addFasadBtn">
                        <input type="file" name="fasad_images[]" multiple accept="image/*" style="position:absolute;width:1px;height:1px;opacity:0;overflow:hidden;" id="fasadInput">
                        <span class="placeholder-icon"><i class="bi bi-plus-lg"></i></span>
                    </label>
                </div>
                <small class="text-muted mt-2 d-block">Drag untuk ubah urutan. Urutan 1 = Lantai 1.</small>
            </div>
        </div>

        <!-- STATUS + SUBMIT -->
        <div class="card form-card mb-5">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="fw-medium" style="font-size:14px;">Simpan sebagai:</span>
                        <label class="d-flex align-items-center gap-2" style="cursor:pointer;">
                            <input type="radio" name="status" value="draft" checked class="form-check-input m-0">
                            <span class="badge bg-secondary px-2 py-1">Draft</span>
                        </label>
                        <label class="d-flex align-items-center gap-2" style="cursor:pointer;">
                            <input type="radio" name="status" value="published" class="form-check-input m-0" id="publishRadioCreate">
                            <span class="badge text-white px-2 py-1" style="background:#3a7d44;">Published</span>
                        </label>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ url('cms/manage-product/cluster/'.$cluster->id) }}" class="btn btn-light px-3">Batal</a>
                        <button type="button" id="btnSaveCreate" class="btn text-white px-4" style="background:#3a7d44; border-radius:10px;">
                            <i class="bi bi-check-circle me-1"></i> Simpan Unit
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- PIN Modal for Admin -->
    @if(Auth::user()->role === 'admin')
    @php $pinSetting = \App\Models\ApprovalSetting::first(); @endphp
    <div class="modal fade" id="pinModalCreate" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content" style="border-radius:14px;border:none;">
                <div class="modal-body text-center p-4">
                    <i class="bi bi-shield-lock" style="font-size:36px;color:#3a7d44;"></i>
                    <h6 class="fw-bold mt-2">Publish Produk</h6>

                    @if($pinSetting && $pinSetting->is_open)
                        {{-- PIN Open — bisa bypass --}}
                        <p class="text-muted" style="font-size:13px;">Masukkan PIN untuk publish atau simpan Draft.</p>
                        <div id="pinSectionCreate">
                            <input type="text" id="pinInputCreate" class="form-control text-center fw-bold mb-2" maxlength="6" placeholder="PIN" style="font-size:20px;letter-spacing:6px;">
                            <div id="pinErrorCreate" class="text-danger mb-2" style="font-size:12px;display:none;"></div>
                            <button type="button" class="btn text-white w-100 mb-2" style="background:#3a7d44;border-radius:8px;" onclick="verifyPinCreate()">Verifikasi PIN</button>
                        </div>
                    @else
                        {{-- PIN Closed — harus minta approve --}}
                        <p class="text-muted" style="font-size:13px;">PIN sedang ditutup. Simpan sebagai Draft dan minta Approval untuk publish.</p>
                    @endif

                    <div style="border-top:1px solid #eee;padding-top:12px;margin-top:8px;">
                        <button type="button" class="btn btn-outline-secondary btn-sm w-100" onclick="submitAsDraft()">
                            Simpan sebagai Draft
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
@endsection

@push('script')
    <script>
        // Price formatter
        const priceInput = document.getElementById('price_input');
        if (priceInput) {
            priceInput.addEventListener('input', function() {
                let raw = this.value.replace(/\D/g, '');
                this.value = raw.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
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
            tags.forEach(t => { const text = t.childNodes[0].textContent.trim(); if (text) values.push(text); });
            document.getElementById('promoHidden').value = values.join('\n');
        }

        // Save button with PIN check for admin
        const userRole = '{{ Auth::user()->role }}';
        document.getElementById('btnSaveCreate').addEventListener('click', function() {
            syncPromo();
            const publishRadio = document.getElementById('publishRadioCreate');
            const isPublishing = publishRadio && publishRadio.checked;

            if (userRole === 'admin' && isPublishing) {
                $('#pinModalCreate').modal('show');
            } else {
                document.querySelector('form').submit();
            }
        });

        function verifyPinCreate() {
            const pin = document.getElementById('pinInputCreate').value;
            const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            fetch('/api/verify-pin', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                body: JSON.stringify({ pin: pin })
            }).then(r=>r.json()).then(data => {
                if (data.success) {
                    $('#pinModalCreate').modal('hide');
                    document.querySelector('form').submit();
                } else {
                    document.getElementById('pinErrorCreate').style.display = 'block';
                    document.getElementById('pinErrorCreate').textContent = data.message || 'PIN salah';
                    if (data.closed) {
                        // PIN closed — disable PIN input, only allow draft
                        document.getElementById('pinSectionCreate').style.opacity = '0.3';
                        document.getElementById('pinSectionCreate').style.pointerEvents = 'none';
                    }
                }
            });
        }

        function submitAsDraft() {
            // Set status to draft and submit
            document.querySelectorAll('input[name="status"]').forEach(r => r.checked = r.value === 'draft');
            $('#pinModalCreate').modal('hide');
            document.querySelector('form').submit();
        }

        // Image upload preview as square cards with drag reorder
        const imageInput = document.getElementById('imageInput');
        const imageGrid = document.getElementById('imageGrid');
        const addBtn = document.getElementById('addImageBtn');
        let selectedFiles = new DataTransfer();

        imageInput.addEventListener('change', function(e) {
            for (let file of e.target.files) {
                selectedFiles.items.add(file);
                const fileIdx = selectedFiles.files.length - 1;

                const reader = new FileReader();
                reader.onload = function(ev) {
                    const card = document.createElement('div');
                    card.className = 'img-upload-card';
                    card.draggable = true;
                    card.style.cursor = 'grab';
                    card.dataset.fileIdx = fileIdx;
                    const posNum = imageGrid.querySelectorAll('.img-upload-card:not(#addImageBtn)').length;
                    card.innerHTML = '<img src="' + ev.target.result + '"><div class="pos-badge">' + posNum + '</div><button type="button" class="remove-btn">&times;</button>';
                    imageGrid.insertBefore(card, addBtn);

                    card.querySelector('.remove-btn').addEventListener('click', function(evt) {
                        evt.stopPropagation();
                        card.remove();
                        // Rebuild DataTransfer from remaining cards
                        const remaining = Array.from(imageGrid.querySelectorAll('.img-upload-card:not(#addImageBtn)'));
                        const newDt = new DataTransfer();
                        remaining.forEach((c, i) => {
                            const fi = parseInt(c.dataset.fileIdx);
                            if (!isNaN(fi) && selectedFiles.files[fi]) newDt.items.add(selectedFiles.files[fi]);
                            c.dataset.fileIdx = i;
                        });
                        selectedFiles = newDt;
                        imageInput.files = selectedFiles.files;
                        updatePositions(imageGrid);
                    });
                };
                reader.readAsDataURL(file);
            }
            imageInput.files = selectedFiles.files;
        });

        // Drag reorder for image grid
        setupDragReorder(imageGrid, addBtn, function() {
            // Reorder the DataTransfer to match visual order
            const cards = Array.from(imageGrid.querySelectorAll('.img-upload-card:not(#addImageBtn)'));
            const newDt = new DataTransfer();
            cards.forEach((card, i) => {
                const fileIdx = parseInt(card.dataset.fileIdx);
                if (!isNaN(fileIdx) && selectedFiles.files[fileIdx]) {
                    newDt.items.add(selectedFiles.files[fileIdx]);
                }
            });
            // Reassign indices
            selectedFiles = newDt;
            imageInput.files = selectedFiles.files;
            cards.forEach((card, i) => card.dataset.fileIdx = i);
            updatePositions(imageGrid);
        });

        // Fasad upload
        const fasadInput = document.getElementById('fasadInput');
        const fasadGrid = document.getElementById('fasadGrid');
        const addFasadBtn = document.getElementById('addFasadBtn');
        let selectedFasadFiles = new DataTransfer();

        fasadInput.addEventListener('change', function(e) {
            for (let file of e.target.files) {
                selectedFasadFiles.items.add(file);
                const fileIdx = selectedFasadFiles.files.length - 1;

                const reader = new FileReader();
                reader.onload = function(ev) {
                    const card = document.createElement('div');
                    card.className = 'img-upload-card';
                    card.draggable = true;
                    card.style.cursor = 'grab';
                    card.dataset.fileIdx = fileIdx;
                    const posNum = fasadGrid.querySelectorAll('.img-upload-card:not(#addFasadBtn)').length;
                    card.innerHTML = '<img src="' + ev.target.result + '"><div class="pos-badge">' + posNum + '</div><button type="button" class="remove-btn">&times;</button>';
                    fasadGrid.insertBefore(card, addFasadBtn);

                    card.querySelector('.remove-btn').addEventListener('click', function(evt) {
                        evt.stopPropagation();
                        card.remove();
                        const remaining = Array.from(fasadGrid.querySelectorAll('.img-upload-card:not(#addFasadBtn)'));
                        const newDt = new DataTransfer();
                        remaining.forEach((c, i) => {
                            const fi = parseInt(c.dataset.fileIdx);
                            if (!isNaN(fi) && selectedFasadFiles.files[fi]) newDt.items.add(selectedFasadFiles.files[fi]);
                            c.dataset.fileIdx = i;
                        });
                        selectedFasadFiles = newDt;
                        fasadInput.files = selectedFasadFiles.files;
                        updatePositions(fasadGrid);
                    });
                };
                reader.readAsDataURL(file);
            }
            fasadInput.files = selectedFasadFiles.files;
        });

        setupDragReorder(fasadGrid, addFasadBtn, function() {
            const cards = Array.from(fasadGrid.querySelectorAll('.img-upload-card:not(#addFasadBtn)'));
            const newDt = new DataTransfer();
            cards.forEach((card, i) => {
                const fileIdx = parseInt(card.dataset.fileIdx);
                if (!isNaN(fileIdx) && selectedFasadFiles.files[fileIdx]) newDt.items.add(selectedFasadFiles.files[fileIdx]);
            });
            selectedFasadFiles = newDt;
            fasadInput.files = selectedFasadFiles.files;
            cards.forEach((card, i) => card.dataset.fileIdx = i);
            updatePositions(fasadGrid);
        });

        // Shared drag reorder setup
        function setupDragReorder(grid, excludeEl, onDrop) {
            let dragEl = null;
            grid.addEventListener('dragstart', function(e) {
                const card = e.target.closest('.img-upload-card');
                if (!card || card === excludeEl) return;
                dragEl = card;
                dragEl.style.opacity = '0.4';
            });
            grid.addEventListener('dragend', function(e) {
                if (dragEl) { dragEl.style.opacity = '1'; dragEl = null; if (onDrop) onDrop(); }
            });
            grid.addEventListener('dragover', function(e) { e.preventDefault(); });
            grid.addEventListener('drop', function(e) {
                e.preventDefault();
                const target = e.target.closest('.img-upload-card');
                if (!target || !dragEl || target === dragEl || target === excludeEl) return;
                const cards = [...grid.querySelectorAll('.img-upload-card:not(#addImageBtn):not(#addFasadBtn)')];
                const fromIdx = cards.indexOf(dragEl);
                const toIdx = cards.indexOf(target);
                if (fromIdx < toIdx) { target.after(dragEl); } else { target.before(dragEl); }
            });
        }

        function updatePositions(grid) {
            const cards = grid.querySelectorAll('.img-upload-card:not(#addImageBtn):not(#addFasadBtn)');
            cards.forEach((c, i) => {
                const badge = c.querySelector('.pos-badge');
                if (badge) badge.textContent = i + 1;
            });
        }
    </script>
@endpush
