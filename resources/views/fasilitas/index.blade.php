@extends('template')

@section('page-heading')
    <h4>Fasilitas</h4>
    <p>Kelola ikon fasilitas yang tampil di website</p>
@endsection

@section('style')
    <style>
        .facility-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
            gap: 16px;
        }
        .facility-item {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 12px;
            padding: 20px 14px;
            text-align: center;
            transition: box-shadow 0.2s ease;
            position: relative;
        }
        .facility-item:hover {
            box-shadow: 0 4px 16px rgba(0,0,0,0.06);
        }
        .facility-icon {
            width: 44px;
            height: 44px;
            margin: 0 auto 10px;
        }
        .facility-icon img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .facility-name {
            font-size: 13px;
            font-weight: 600;
            color: #333;
        }
        .facility-actions {
            position: absolute;
            top: 8px;
            right: 8px;
            display: flex;
            gap: 4px;
            opacity: 0;
            transition: opacity 0.2s ease;
        }
        .facility-item:hover .facility-actions {
            opacity: 1;
        }
        .facility-actions button, .facility-actions a {
            width: 24px;
            height: 24px;
            border-radius: 6px;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-edit-f { background: #eaf5ec; color: #3a7d44; }
        .btn-del-f { background: #fdecea; color: #c62828; }
        .add-facility-card {
            background: #f9fdfb;
            border: 2px dashed #c8e6c9;
            border-radius: 12px;
            padding: 20px 14px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 120px;
        }
        .add-facility-card:hover {
            border-color: #3a7d44;
            background: #eaf5ec;
        }
        .add-facility-card i {
            font-size: 24px;
            color: #3a7d44;
        }
        .add-facility-card p {
            font-size: 12px;
            color: #666;
            margin: 6px 0 0;
        }
        .modal-custom .modal-content {
            border-radius: 14px;
            border: none;
        }
        .modal-custom .modal-header {
            border-bottom: 1px solid #f0f0f0;
            padding: 20px 24px;
        }
        .modal-custom .modal-body {
            padding: 24px;
        }
    </style>
@endsection

@section('page-content')
    <section class="section">
        @include('components.message')
    </section>

    <section>
        <div class="facility-grid">
            @foreach ($fasilitas as $item)
                <div class="facility-item">
                    <div class="facility-actions">
                        <a href="{{ route('fasilitas.edit', $item->id) }}" class="btn-edit-f"><i class="bi bi-pencil"></i></a>
                        <button type="button" class="btn-del-f" data-id="{{ $item->id }}"><i class="bi bi-trash"></i></button>
                    </div>
                    <div class="facility-icon">
                        <img src="{{ asset('storage/' . $item->icon) }}" alt="{{ $item->name }}">
                    </div>
                    <div class="facility-name">{{ $item->name }}</div>
                </div>
            @endforeach

            <!-- Tambah -->
            <div class="add-facility-card" data-bs-toggle="modal" data-bs-target="#addFacilityModal">
                <i class="bi bi-plus-circle"></i>
                <p>Tambah</p>
            </div>
        </div>
    </section>

    <!-- Modal Tambah -->
    <div class="modal fade modal-custom" id="addFacilityModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Tambah Fasilitas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('fasilitas.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-medium">Icon (SVG)</label>
                            <input type="file" class="form-control" name="icon"
                                   accept="image/svg+xml" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Nama</label>
                            <input type="text" class="form-control" name="name" placeholder="contoh: Kolam Renang" required>
                        </div>
                        <button type="submit" class="btn w-100 text-white" style="background: #3a7d44; border-radius: 10px; padding: 10px;">
                            Simpan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Hapus -->
    <div class="modal fade modal-custom" id="destroy-modal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <i class="bi bi-exclamation-triangle" style="font-size: 36px; color: #e65100;"></i>
                    <h6 class="fw-bold mt-2">Hapus Fasilitas?</h6>
                    <p class="text-muted" style="font-size: 13px;">Aksi ini tidak bisa dibatalkan.</p>
                    <div class="d-flex gap-2 justify-content-center mt-3">
                        <button type="button" class="btn btn-light hide-modal px-3" data-dismiss="modal">Batal</button>
                        <a class="btn-destroy" href="">
                            <button type="button" class="btn btn-danger hide-modal px-3" data-dismiss="modal">Hapus</button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $('body').on("click", ".btn-del-f", function() {
            var id = $(this).data("id");
            $(".btn-destroy").attr("href", window.location.origin + "/cms/fasilitas/" + id + "/destroy");
            $("#destroy-modal").modal("show");
        });
    </script>
@endpush
