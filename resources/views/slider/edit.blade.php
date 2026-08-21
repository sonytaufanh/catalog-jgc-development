@extends('template')

@section('page-heading')
    <h4>Edit Banner</h4>
    <p>Ubah gambar atau urutan banner</p>
@endsection

@section('style')
    <style>
        .edit-card {
            border-radius: 12px;
            border: none;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        }
        .current-banner-img {
            width: 100%;
            max-height: 220px;
            object-fit: cover;
            border-radius: 10px;
            border: 1px solid #e9ecef;
        }
        .order-info {
            background: #f0faf3;
            border: 1px solid #c8e6c9;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 13px;
        }
    </style>
@endsection

@section('page-content')
    <section class="section">
        @include('components.message')
    </section>

    <section class="section">
        <div class="card edit-card">
            <div class="card-body p-4">
                <form action="{{ url('company-profile/slider/update') }}" enctype="multipart/form-data" method="post">
                    <input type="hidden" name="id" value="{{ $data->id }}">
                    @csrf

                    <div class="row g-4">
                        <!-- Kolom Kiri: Preview Gambar -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold mb-2">Banner Saat Ini</label>
                            <img src="{{ asset('storage/' . $data->image) }}" class="current-banner-img" id="imgPreview"
                                 alt="Banner urutan {{ $data->order }}">

                            <div class="mt-3">
                                <label for="formFile" class="form-label fw-medium">Ganti Gambar</label>
                                <input name="image" class="form-control" type="file" id="formFile"
                                       accept="image/jpeg,image/png,image/webp">
                                <small class="text-muted">Kosongkan jika tidak ingin mengganti. Maks. 5MB.</small>
                            </div>
                        </div>

                        <!-- Kolom Kanan: Urutan -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold mb-2">Urutan Tampil</label>

                            <select name="order" class="form-select form-select-lg mb-3" style="border-radius: 8px;">
                                @for ($i = 1; $i <= $totalBanners; $i++)
                                    <option value="{{ $i }}" {{ $data->order == $i ? 'selected' : '' }}>
                                        Posisi {{ $i }}
                                        @if ($data->order == $i)
                                            (saat ini)
                                        @endif
                                    </option>
                                @endfor
                            </select>

                            <div class="order-info">
                                <i class="bi bi-info-circle me-1"></i>
                                Jika kamu memindahkan banner ini ke posisi yang sudah ditempati,
                                banner di posisi tersebut akan otomatis bertukar posisi.
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-between">
                        <a href="{{ url('company-profile/slider') }}" class="btn btn-light px-4">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-check-circle me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

@push('script')
    <script>
        var el = document.getElementById('formFile');
        el.addEventListener('change', function() {
            var file = this.files[0];
            if (!file) return;

            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran file terlalu besar! Maksimal 5MB.');
                this.value = '';
                return;
            }

            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById("imgPreview").src = e.target.result;
            };
            reader.readAsDataURL(file);
        });
    </script>
@endpush
