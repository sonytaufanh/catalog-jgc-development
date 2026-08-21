@extends('template')

@section('page-heading')
    <h4>Edit Cluster</h4>
    <p>Perbarui data cluster {{ $cluster->name }}</p>
@endsection

@section('style')
    <style>
        .form-card { border: none; border-radius: 14px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); max-width: 700px; }
        .custom-dd { position: relative; }
        .custom-dd-btn { width:100%; border:1px solid #e0e0e0; border-radius:10px; padding:10px 14px; background:#fff; text-align:left; display:flex; justify-content:space-between; align-items:center; cursor:pointer; font-size:14px; transition: border-color 0.2s; }
        .custom-dd-btn:hover, .custom-dd-btn:focus { border-color:#3a7d44; outline:none; }
        .custom-dd-list { position:absolute; top:100%; left:0; right:0; margin-top:4px; background:#fff; border:1px solid #e0e0e0; border-radius:12px; box-shadow:0 8px 24px rgba(0,0,0,0.1); z-index:20; overflow:hidden; display:none; }
        .custom-dd-list.open { display:block; }
        .custom-dd-item { padding:10px 16px; font-size:14px; cursor:pointer; transition:background 0.15s; }
        .custom-dd-item:hover { background:#eaf5ec; }
        .custom-dd-item.active { background:#eaf5ec; font-weight:600; color:#3a7d44; }
        .facility-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 8px; }
        .fac-item { border:1px solid #eee; border-radius:10px; padding:10px 12px; cursor:pointer; transition: all 0.2s; display:flex; align-items:center; gap:8px; font-size:13px; }
        .fac-item:hover { border-color:#3a7d44; background:#f9fdfb; }
        .fac-item.checked { background:#eaf5ec; border-color:#3a7d44; }
        .fac-item input { display:none; }
        .current-logo { width: 80px; height: 80px; border-radius: 10px; background: #f5f5f5; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .current-logo img { width: 100%; height: 100%; object-fit: contain; }
    </style>
@endsection

@section('page-content')
    <section class="section">
        @include('components.message')
    </section>

    <section>
        <div class="card form-card">
            <div class="card-body p-4">
                <form action="{{ url('cms/manage-product/cluster/'.$cluster->id.'/update') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Cluster <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $cluster->name) }}" required>
                    </div>

                    <!-- Custom Dropdown Kategori -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kategori <span class="text-danger">*</span></label>
                        <div class="custom-dd" id="categoryDD">
                            <button type="button" class="custom-dd-btn" onclick="document.getElementById('categoryList').classList.toggle('open')">
                                <span id="categoryText">{{ ucfirst($cluster->category ?? 'perumahan') }}</span>
                                <svg width="12" height="12" fill="#666" viewBox="0 0 16 16"><path d="M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z"/></svg>
                            </button>
                            <div class="custom-dd-list" id="categoryList">
                                <div class="custom-dd-item {{ ($cluster->category ?? 'perumahan') == 'perumahan' ? 'active' : '' }}" data-val="perumahan">Perumahan</div>
                                <div class="custom-dd-item {{ ($cluster->category ?? '') == 'apartemen' ? 'active' : '' }}" data-val="apartemen">Apartemen</div>
                                <div class="custom-dd-item {{ ($cluster->category ?? '') == 'komersil' ? 'active' : '' }}" data-val="komersil">Komersil</div>
                                <div class="custom-dd-item {{ ($cluster->category ?? '') == 'kavling' ? 'active' : '' }}" data-val="kavling">Kavling</div>
                            </div>
                            <input type="hidden" name="category" id="categoryValue" value="{{ $cluster->category ?? 'perumahan' }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Deskripsi</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Deskripsi singkat cluster">{{ old('description', $cluster->description) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Logo</label>
                        @if($cluster->logo_path)
                            <div class="current-logo mb-2">
                                <img src="{{ asset($cluster->logo_path) }}" alt="{{ $cluster->name }}">
                            </div>
                        @endif
                        <input type="file" name="logo" class="form-control" accept="image/png,image/jpeg,image/webp,image/svg+xml">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti.</small>
                    </div>

                    <!-- Fasilitas Cards -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Fasilitas</label>
                        <div class="facility-grid" id="facGrid">
                            @foreach($fasilitas as $f)
                                <div class="fac-item {{ in_array($f->id, $selectedFasilitas) ? 'checked' : '' }}">
                                    <input type="checkbox" name="fasilitas[]" value="{{ $f->id }}" {{ in_array($f->id, $selectedFasilitas) ? 'checked' : '' }}>
                                    <span>{{ $f->name }}</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="d-flex gap-2 mt-2">
                            <button type="button" class="btn btn-sm" style="background:#eaf5ec;color:#3a7d44;border-radius:8px;" onclick="selectAllFac(true)">Pilih Semua</button>
                            <button type="button" class="btn btn-sm btn-light" style="border-radius:8px;" onclick="selectAllFac(false)">Hapus Semua</button>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Status</label>
                        <div class="d-flex gap-3">
                            <label class="d-flex align-items-center gap-2" style="cursor:pointer;">
                                <input type="radio" name="status" value="draft" {{ $cluster->status === 'draft' ? 'checked' : '' }} class="form-check-input m-0">
                                <span class="badge bg-secondary px-2 py-1">Draft</span>
                            </label>
                            <label class="d-flex align-items-center gap-2" style="cursor:pointer;">
                                <input type="radio" name="status" value="published" {{ $cluster->status === 'published' ? 'checked' : '' }} class="form-check-input m-0">
                                <span class="badge text-white px-2 py-1" style="background:#3a7d44;">Published</span>
                            </label>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ url('cms/manage-product/cluster/'.$cluster->id) }}" class="btn btn-light px-3"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
                        <button type="submit" class="btn text-white px-4" style="background:#3a7d44; border-radius:10px;">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

@push('script')
<script>
    // Custom dropdown
    document.querySelectorAll('#categoryList .custom-dd-item').forEach(item => {
        item.addEventListener('click', function() {
            document.getElementById('categoryText').textContent = this.textContent;
            document.getElementById('categoryValue').value = this.dataset.val;
            document.querySelectorAll('#categoryList .custom-dd-item').forEach(i => i.classList.remove('active'));
            this.classList.add('active');
            document.getElementById('categoryList').classList.remove('open');
        });
    });
    // Close on outside click
    document.addEventListener('click', function(e) {
        if (!document.getElementById('categoryDD').contains(e.target)) {
            document.getElementById('categoryList').classList.remove('open');
        }
    });

    // Fasilitas individual click toggle
    document.querySelectorAll('#facGrid .fac-item').forEach(item => {
        item.addEventListener('click', function() {
            const cb = this.querySelector('input');
            cb.checked = !cb.checked;
            this.classList.toggle('checked', cb.checked);
        });
    });

    // Fasilitas select all / deselect all
    function selectAllFac(check) {
        document.querySelectorAll('#facGrid .fac-item').forEach(item => {
            item.querySelector('input').checked = check;
            item.classList.toggle('checked', check);
        });
    }
</script>
@endpush
