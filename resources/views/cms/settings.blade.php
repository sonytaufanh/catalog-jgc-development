@extends('template')

@section('page-heading')
    <h4>Pengaturan E-Catalog</h4>
    <p>Kelola konten yang ditampilkan di halaman e-catalog</p>
@endsection

@section('style')
    <style>
        .settings-card { border: none; border-radius: 14px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
        .settings-label { font-size: 14px; font-weight: 600; color: #333; margin-bottom: 6px; }
        .settings-hint { font-size: 12px; color: #999; margin-bottom: 12px; }
    </style>
@endsection

@section('page-content')
    <section class="section">
        @include('components.message')
    </section>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card settings-card">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1" style="color:#3a7d44;">
                        <i class="bi bi-info-circle me-2"></i>
                        Disclaimer Harga
                    </h5>
                    <p class="text-muted" style="font-size:13px;">Teks ini akan ditampilkan di halaman detail unit e-catalog, tepat di bawah harga properti.</p>

                    <hr class="my-3">

                    <form action="{{ route('cms.settings.disclaimer') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="settings-label">Teks Disclaimer</label>
                            <p class="settings-hint">Maksimal 1000 karakter. Biarkan kosong untuk menyembunyikan disclaimer.</p>
                            <textarea name="price_disclaimer" class="form-control" rows="4" maxlength="1000"
                                placeholder="Contoh: Harga dapat berubah sewaktu-waktu tanpa pemberitahuan sebelumnya.">{{ $disclaimer }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-success" style="background:#3a7d44;border:none;border-radius:10px;padding:10px 28px;font-weight:600;">
                                <i class="bi bi-check-lg me-1"></i>
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
