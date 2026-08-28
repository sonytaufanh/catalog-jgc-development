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
        .kpr-row { display: flex; gap: 12px; align-items: end; }
        .kpr-row > div { flex: 1; }
        .kpr-row input { text-align: center; }
        .kpr-section-title { font-size: 13px; font-weight: 700; color: #3a7d44; margin: 20px 0 10px; padding-bottom: 6px; border-bottom: 2px solid #e8f0e9; }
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

            {{-- KPR SIMULATION SETTINGS --}}
            <div class="card settings-card mt-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1" style="color:#3a7d44;">
                        <i class="bi bi-calculator me-2"></i>
                        Pengaturan Simulasi KPR
                    </h5>
                    <p class="text-muted" style="font-size:13px;">Atur parameter perhitungan simulasi KPR yang ditampilkan di halaman detail unit.</p>

                    <hr class="my-3">

                    <form action="{{ route('cms.settings.kpr') }}" method="POST">
                        @csrf

                        {{-- UANG MUKA / DP --}}
                        <div class="kpr-section-title">Uang Muka (DP)</div>
                        <div class="kpr-row mb-3">
                            <div>
                                <label class="settings-label">Min (%)</label>
                                <input type="number" step="0.1" name="dp_min" class="form-control" value="{{ $kprConfig['dp']['min'] }}" required>
                            </div>
                            <div>
                                <label class="settings-label">Max (%)</label>
                                <input type="number" step="0.1" name="dp_max" class="form-control" value="{{ $kprConfig['dp']['max'] }}" required>
                            </div>
                            <div>
                                <label class="settings-label">Default (%)</label>
                                <input type="number" step="0.1" name="dp_default" class="form-control" value="{{ $kprConfig['dp']['default'] }}" required>
                            </div>
                        </div>

                        {{-- JANGKA WAKTU --}}
                        <div class="kpr-section-title">Jangka Waktu KPR (Tahun)</div>
                        <div class="kpr-row mb-3">
                            <div>
                                <label class="settings-label">Min</label>
                                <input type="number" step="1" name="jangka_waktu_min" class="form-control" value="{{ $kprConfig['jangkaWaktu']['min'] }}" required>
                            </div>
                            <div>
                                <label class="settings-label">Max</label>
                                <input type="number" step="1" name="jangka_waktu_max" class="form-control" value="{{ $kprConfig['jangkaWaktu']['max'] }}" required>
                            </div>
                            <div>
                                <label class="settings-label">Default</label>
                                <input type="number" step="1" name="jangka_waktu_default" class="form-control" value="{{ $kprConfig['jangkaWaktu']['default'] }}" required>
                            </div>
                        </div>

                        {{-- PERIODE BUNGA TETAP --}}
                        <div class="kpr-section-title">Periode Bunga Tetap (Tahun)</div>
                        <div class="kpr-row mb-3">
                            <div>
                                <label class="settings-label">Min</label>
                                <input type="number" step="1" name="periode_bunga_min" class="form-control" value="{{ $kprConfig['periodeBunga']['min'] }}" required>
                            </div>
                            <div>
                                <label class="settings-label">Max</label>
                                <input type="number" step="1" name="periode_bunga_max" class="form-control" value="{{ $kprConfig['periodeBunga']['max'] }}" required>
                            </div>
                            <div>
                                <label class="settings-label">Default</label>
                                <input type="number" step="1" name="periode_bunga_default" class="form-control" value="{{ $kprConfig['periodeBunga']['default'] }}" required>
                            </div>
                        </div>

                        {{-- SUKU BUNGA TETAP --}}
                        <div class="kpr-section-title">Suku Bunga Tetap (%)</div>
                        <div class="kpr-row mb-3">
                            <div>
                                <label class="settings-label">Min</label>
                                <input type="number" step="0.01" name="suku_bunga_tetap_min" class="form-control" value="{{ $kprConfig['sukuBungaTetap']['min'] }}" required>
                            </div>
                            <div>
                                <label class="settings-label">Max</label>
                                <input type="number" step="0.01" name="suku_bunga_tetap_max" class="form-control" value="{{ $kprConfig['sukuBungaTetap']['max'] }}" required>
                            </div>
                            <div>
                                <label class="settings-label">Default</label>
                                <input type="number" step="0.01" name="suku_bunga_tetap_default" class="form-control" value="{{ $kprConfig['sukuBungaTetap']['default'] }}" required>
                            </div>
                            <div>
                                <label class="settings-label">Step</label>
                                <input type="number" step="0.01" name="suku_bunga_tetap_step" class="form-control" value="{{ $kprConfig['sukuBungaTetap']['step'] }}" required>
                            </div>
                        </div>

                        {{-- SUKU BUNGA FLOATING --}}
                        <div class="kpr-section-title">Suku Bunga Floating (%)</div>
                        <div class="kpr-row mb-3">
                            <div>
                                <label class="settings-label">Min</label>
                                <input type="number" step="0.01" name="suku_bunga_floating_min" class="form-control" value="{{ $kprConfig['sukuBungaFloating']['min'] }}" required>
                            </div>
                            <div>
                                <label class="settings-label">Max</label>
                                <input type="number" step="0.01" name="suku_bunga_floating_max" class="form-control" value="{{ $kprConfig['sukuBungaFloating']['max'] }}" required>
                            </div>
                            <div>
                                <label class="settings-label">Default</label>
                                <input type="number" step="0.01" name="suku_bunga_floating_default" class="form-control" value="{{ $kprConfig['sukuBungaFloating']['default'] }}" required>
                            </div>
                            <div>
                                <label class="settings-label">Step</label>
                                <input type="number" step="0.01" name="suku_bunga_floating_step" class="form-control" value="{{ $kprConfig['sukuBungaFloating']['step'] }}" required>
                            </div>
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
