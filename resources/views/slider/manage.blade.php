@extends('template')

@section('page-heading')
    <h4>Banner</h4>
    <p>Kelola banner halaman utama website</p>
@endsection

@section('style')
    <style>
        .banner-card {
            border: 1px solid #e9ecef;
            border-radius: 12px;
            overflow: hidden;
            transition: box-shadow 0.2s ease;
            background: #fff;
        }
        .banner-card:hover {
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        .banner-card .banner-img {
            width: 100%;
            height: 140px;
            object-fit: cover;
            background: #f8f9fa;
        }
        .banner-card .banner-body {
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .banner-order-badge {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #4D915D;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
        }
        .upload-zone {
            border: 2px dashed #ccc;
            border-radius: 12px;
            padding: 32px;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.2s ease, background 0.2s ease;
            background: #fafbfc;
        }
        .upload-zone:hover {
            border-color: #4D915D;
            background: #f0faf3;
        }
        .upload-zone.drag-over {
            border-color: #4D915D;
            background: #e8f5e9;
        }
        .upload-zone img {
            max-height: 120px;
            border-radius: 8px;
            margin-top: 12px;
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #6c757d;
        }
        .empty-state i {
            font-size: 48px;
            margin-bottom: 16px;
            opacity: 0.4;
        }
    </style>
@endsection

@section('page-content')
    <section class="section">
        @include('components.message')
    </section>

    <!-- Tambah Banner -->
    <section class="section">
        <div class="card" style="border-radius: 12px;">
            <div class="card-body p-4">
                <h5 class="mb-1 fw-bold">Tambah Banner Baru</h5>
                <p class="text-muted mb-3" style="font-size: 13px;">Upload gambar banner (maks. 5MB). Ukuran ideal: <strong>1150 x 295 px</strong>. Urutan otomatis ditambahkan ke posisi terakhir.</p>

                <form action="{{ url('company-profile/slider/store') }}" enctype="multipart/form-data" method="post" id="uploadForm">
                    @csrf
                    <div class="upload-zone" id="uploadZone" onclick="document.getElementById('formFile').click()">
                        <input name="image" class="d-none" type="file" id="formFile" accept="image/jpeg,image/png,image/webp" required>
                        <div id="uploadPlaceholder">
                            <i class="bi bi-cloud-arrow-up" style="font-size: 36px; color: #4D915D;"></i>
                            <p class="mb-1 mt-2 fw-medium">Klik atau drag gambar ke sini</p>
                            <small class="text-muted">JPG, PNG, WebP — Maksimal 5MB</small>
                        </div>
                        <img src="" id="imgPreview" class="img-fluid d-none" alt="Preview">
                    </div>

                    @error('image')
                        <div class="text-danger mt-2" style="font-size: 13px;">{{ $message }}</div>
                    @enderror

                    <div class="mt-3 text-end">
                        <button type="submit" class="btn btn-success px-4" id="btnSubmit" disabled>
                            <i class="bi bi-plus-circle me-1"></i> Tambah Banner
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Daftar Banner -->
    <section class="section">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="fw-bold mb-0">Daftar Banner ({{ $datas->count() }})</h5>
        </div>

        @if($datas->count() > 0)
            <div class="row g-3">
                @foreach ($datas as $item)
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="banner-card">
                            <img src="{{ asset('storage/' . $item->image) }}" class="banner-img" alt="Banner {{ $item->order }}">
                            <div class="banner-body">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="banner-order-badge">{{ $item->order }}</div>
                                    <span class="text-muted" style="font-size: 12px;">
                                        {{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}
                                    </span>
                                </div>
                                <div class="d-flex gap-1">
                                    <a href="{{ url('company-profile/slider/'.$item->id.'/edit') }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete" data-id="{{ $item->id }}" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="card" style="border-radius: 12px;">
                <div class="empty-state">
                    <i class="bi bi-images d-block"></i>
                    <h6>Belum ada banner</h6>
                    <p class="mb-0">Tambahkan banner pertama menggunakan form di atas.</p>
                </div>
            </div>
        @endif
    </section>

    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="destroy-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">Hapus Banner?</h5>
                    <button type="button" class="btn-close hide-modal" data-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted mb-0">Banner akan dihapus dan urutan akan disesuaikan otomatis.</p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light hide-modal" data-dismiss="modal">Batal</button>
                    <a class="btn-destroy" href="">
                        <button type="button" class="btn btn-danger hide-modal" data-dismiss="modal">
                            <i class="bi bi-trash me-1"></i> Hapus
                        </button>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        // File upload preview + validation
        var fileInput = document.getElementById('formFile');
        var uploadZone = document.getElementById('uploadZone');
        var imgPreview = document.getElementById('imgPreview');
        var placeholder = document.getElementById('uploadPlaceholder');
        var btnSubmit = document.getElementById('btnSubmit');

        fileInput.addEventListener('change', function() {
            var file = this.files[0];
            if (!file) return;

            // Validasi 5MB
            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran file terlalu besar! Maksimal 5MB.');
                this.value = '';
                imgPreview.classList.add('d-none');
                placeholder.classList.remove('d-none');
                btnSubmit.disabled = true;
                return;
            }

            var reader = new FileReader();
            reader.onload = function(e) {
                imgPreview.src = e.target.result;
                imgPreview.classList.remove('d-none');
                placeholder.classList.add('d-none');
                btnSubmit.disabled = false;
            };
            reader.readAsDataURL(file);
        });

        // Drag & drop
        uploadZone.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('drag-over');
        });
        uploadZone.addEventListener('dragleave', function() {
            this.classList.remove('drag-over');
        });
        uploadZone.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('drag-over');
            if (e.dataTransfer.files.length) {
                fileInput.files = e.dataTransfer.files;
                fileInput.dispatchEvent(new Event('change'));
            }
        });

        // Delete confirmation
        $('body').on("click", ".btn-delete", function() {
            var id = $(this).data("id");
            $(".btn-destroy").attr("href", window.location.origin + "/company-profile/slider/" + id + "/delete");
            $("#destroy-modal").modal("show");
        });
    </script>
@endpush
