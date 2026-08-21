@extends('template')

@section('page-heading')
    <h4>Tambah Produk</h4>
    <p>Buat produk perumahan baru</p>
@endsection

@section('page-content')
    <section class="section">
        @include('components.message')
    </section>

    <form action="{{ url('cms/manage-product/store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- 1. INFORMASI PRODUK --}}
        <div class="card mb-4">
            <div class="card-header">
                <h4 class="card-title mb-0">1. Informasi Produk</h4>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nama Cluster <span class="text-danger">*</span></label>
                        <input type="text" name="parent_name"
                            class="form-control @error('parent_name') is-invalid @enderror"
                            placeholder="Contoh: Florence Village" value="{{ old('parent_name') }}" required>

                        @error('parent_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tipe Produk <span class="text-danger">*</span></label>
                        <input type="text" name="category_name"
                            class="form-control @error('category_name') is-invalid @enderror" placeholder="Contoh: L5 Hook"
                            value="{{ old('category_name') }}" required>

                        @error('category_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-bold">Deskripsi Produk</label>
                        <textarea name="description" class="form-control" rows="4" placeholder="Tulis deskripsi produk di sini...">{{ old('description') }}</textarea>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-bold">Logo Perumahan atau Cluster</label>
                        <input type="file" name="cluster_logo"
                            class="form-control @error('cluster_logo') is-invalid @enderror"
                            accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml">

                        <small class="text-muted">
                            Unggah logo agar website tidak memakai gambar bawaan. Format yang disarankan: PNG, JPG, WEBP,
                            atau SVG.
                        </small>

                        @error('cluster_logo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- PROMO & BEST DEAL --}}
                    <div class="col-md-12 mb-3">
                        <div class="card border-warning">
                            <div class="card-body">
                                <h6 class="fw-bold mb-3">🏷️ Promo & Best Deal</h6>

                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" role="switch" id="is_best_deal"
                                        name="is_best_deal" value="1" {{ old('is_best_deal') ? 'checked' : '' }}>

                                    <label class="form-check-label fw-bold" for="is_best_deal">
                                        Tandai sebagai <span class="badge bg-danger px-2 py-1">BEST DEAL</span>
                                        <small class="d-block text-muted fw-normal mt-1">
                                            Jika dicentang, tag <strong>BEST DEAL</strong> akan muncul di kartu produk
                                            website.
                                        </small>
                                    </label>
                                </div>

                                <label class="form-label fw-bold">
                                    Keterangan Promo
                                    <small class="text-muted fw-normal">(opsional)</small>
                                </label>

                                <textarea name="promo_text" class="form-control" rows="2" placeholder="Contoh: Free AC, Free Canopy, DP 0%...">{{ old('promo_text') }}</textarea>

                                <small class="text-muted">
                                    Isi jika ada promo tambahan. Kosongkan jika tidak ada promo.
                                </small>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Awalan Harga</label>
                        <select name="prefix" class="form-select">
                            <option value="">Tidak Ada</option>
                            <option value="Mulai dari" {{ old('prefix') == 'Mulai dari' ? 'selected' : '' }}>
                                Mulai dari
                            </option>
                            <option value="Harga" {{ old('prefix') == 'Harga' ? 'selected' : '' }}>
                                Harga
                            </option>
                        </select>
                    </div>

                    <div class="col-md-8 mb-3">
                        <label class="form-label fw-bold">Harga (Rupiah)</label>
                        <input type="text" name="price" id="price_input" class="form-control"
                            placeholder="Contoh: 1.250.000.000" value="{{ old('price') }}">

                        <small class="text-muted">
                            Kosongkan jika harga belum ditentukan.
                        </small>
                    </div>

                    <div class="col-md-12 mb-3">
                        <label class="form-label fw-bold">Status Tampil di Website</label>

                        <div class="d-flex gap-4 mt-1">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="status_draft"
                                    value="draft" {{ old('status', 'draft') == 'draft' ? 'checked' : '' }}>

                                <label class="form-check-label" for="status_draft">
                                    <span class="badge bg-secondary fs-6 px-3 py-2">📝 Draf</span>
                                    <small class="d-block text-muted mt-1">
                                        Tidak ditampilkan di website.
                                    </small>
                                </label>
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="status" id="status_published"
                                    value="published" {{ old('status') == 'published' ? 'checked' : '' }}>

                                <label class="form-check-label" for="status_published">
                                    <span class="badge bg-success fs-6 px-3 py-2">✅ Tayang</span>
                                    <small class="d-block text-muted mt-1">
                                        Langsung tampil di website.
                                    </small>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. DETAIL & SPESIFIKASI --}}
        <div class="card mb-4">
            <div class="card-header">
                <h4 class="card-title mb-0">2. Detail & Spesifikasi</h4>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-lg-6 mb-3">
                        <label class="form-label">Lantai</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-house-door"></i></span>
                            <input type="text" class="form-control" name="floor"
                                placeholder="Masukkan jumlah lantai" value="{{ old('floor') }}">
                        </div>
                    </div>

                    <div class="col-lg-6 mb-3">
                        <label class="form-label">Daya Listrik</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lightbulb"></i></span>
                            <input type="text" class="form-control" name="electricity"
                                placeholder="Masukkan jumlah watt" value="{{ old('electricity') }}">
                        </div>
                    </div>

                    <div class="col-lg-6 mb-3">
                        <label class="form-label">Panjang Tanah</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-rulers"></i></span>
                            <input type="text" class="form-control" name="land_length"
                                placeholder="Masukkan panjang tanah" value="{{ old('land_length') }}">
                        </div>
                    </div>

                    <div class="col-lg-6 mb-3">
                        <label class="form-label">Lebar Tanah</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-rulers"></i></span>
                            <input type="text" class="form-control" name="land_width"
                                placeholder="Masukkan lebar tanah" value="{{ old('land_width') }}">
                        </div>
                    </div>

                    <div class="col-lg-6 mb-3">
                        <label class="form-label">Panjang Bangunan</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-rulers"></i></span>
                            <input type="text" class="form-control" name="building_length"
                                placeholder="Masukkan panjang bangunan" value="{{ old('building_length') }}">
                        </div>
                    </div>

                    <div class="col-lg-6 mb-3">
                        <label class="form-label">Lebar Bangunan</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-rulers"></i></span>
                            <input type="text" class="form-control" name="building_width"
                                placeholder="Masukkan lebar bangunan" value="{{ old('building_width') }}">
                        </div>
                    </div>

                    <div class="col-lg-6 mb-3">
                        <label class="form-label">Luas Tanah (m²)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-pin-map"></i></span>
                            <input type="text" class="form-control" name="luas_tanah"
                                placeholder="Masukkan luas tanah" value="{{ old('luas_tanah') }}">
                        </div>
                    </div>

                    <div class="col-lg-6 mb-3">
                        <label class="form-label">Luas Bangunan (m²)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-building"></i></span>
                            <input type="text" class="form-control" name="luas_bangunan"
                                placeholder="Masukkan luas bangunan" value="{{ old('luas_bangunan') }}">
                        </div>
                    </div>

                    <div class="col-lg-6 mb-3">
                        <label class="form-label">Kamar Tidur</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-door-closed"></i></span>
                                    <input type="number" class="form-control" name="bedroom" placeholder="Jumlah"
                                        value="{{ old('bedroom', 0) }}" min="0">
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-plus-circle"></i></span>
                                    <input type="number" class="form-control" name="bedroom_bonus" placeholder="Bonus"
                                        value="{{ old('bedroom_bonus', 0) }}" min="0">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-3">
                        <label class="form-label">Kamar Mandi</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-water"></i></span>
                                    <input type="number" class="form-control" name="bathroom" placeholder="Jumlah"
                                        value="{{ old('bathroom', 0) }}" min="0">
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-plus-circle"></i></span>
                                    <input type="number" class="form-control" name="bathroom_bonus" placeholder="Bonus"
                                        value="{{ old('bathroom_bonus', 0) }}" min="0">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-3">
                        <label class="form-label">Garasi</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-car-front"></i></span>
                                    <input type="number" class="form-control" name="garage" placeholder="Jumlah"
                                        value="{{ old('garage', 0) }}" min="0">
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-plus-circle"></i></span>
                                    <input type="number" class="form-control" name="garage_bonus" placeholder="Bonus"
                                        value="{{ old('garage_bonus', 0) }}" min="0">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-3">
                        <label class="form-label">Dapur</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-egg-fried"></i></span>
                                    <input type="number" class="form-control" name="kitchen" placeholder="Jumlah"
                                        value="{{ old('kitchen', 0) }}" min="0">
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-plus-circle"></i></span>
                                    <input type="number" class="form-control" name="kitchen_bonus" placeholder="Bonus"
                                        value="{{ old('kitchen_bonus', 0) }}" min="0">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-3">
                        <label class="form-label">Ruang Tamu</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-house-heart"></i></span>
                                    <input type="number" class="form-control" name="living_room" placeholder="Jumlah"
                                        value="{{ old('living_room', 0) }}" min="0">
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-plus-circle"></i></span>
                                    <input type="number" class="form-control" name="living_room_bonus"
                                        placeholder="Bonus" value="{{ old('living_room_bonus', 0) }}" min="0">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6 mb-3">
                        <label class="form-label">Ruang Tambahan</label>
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-door-open"></i></span>
                                    <input type="number" class="form-control" name="additional_room"
                                        placeholder="Jumlah" value="{{ old('additional_room', 0) }}" min="0">
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-plus-circle"></i></span>
                                    <input type="number" class="form-control" name="additional_room_bonus"
                                        placeholder="Bonus" value="{{ old('additional_room_bonus', 0) }}"
                                        min="0">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 mb-3">
                        <label class="form-label">Embed Peta / Link Google Maps</label>
                        <textarea name="map_embed_code" class="form-control" rows="3"
                            placeholder="Tempel iframe embed code atau link Google Maps">{{ old('map_embed_code') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- 3. FASILITAS UNIT --}}
        <div class="card mb-4">
            <div class="card-header">
                <h4 class="card-title mb-0">3. Fasilitas Unit</h4>
            </div>

            <div class="card-body">
                <div class="row">
                    @foreach ($fasilitas as $f)
                        <div class="col-md-4 col-sm-6 mb-3">
                            <div class="form-check">
                                <input class="form-check-input facility-check" type="checkbox"
                                    id="facility_{{ $f->id }}" name="unit_facilities[]"
                                    value="{{ $f->id }}"
                                    {{ in_array($f->id, old('unit_facilities', [])) ? 'checked' : '' }}>

                                <label class="form-check-label" for="facility_{{ $f->id }}">
                                    {{ $f->name }}
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="button" class="btn btn-outline-secondary btn-sm me-2" id="checkAllBtn">
                    Pilih Semua
                </button>

                <button type="button" class="btn btn-outline-secondary btn-sm" id="uncheckAllBtn">
                    Hapus Semua Pilihan
                </button>
            </div>
        </div>

        {{-- 4. GAMBAR UNIT --}}
        <div class="card mb-4">
            <div class="card-header">
                <h4 class="card-title mb-0">4. Gambar Unit</h4>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Pilih Gambar</label>
                    <input type="file" name="images[]" class="form-control" multiple accept="image/*">

                    <small class="text-muted">
                        Bisa pilih lebih dari satu gambar.
                    </small>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Tipe Gambar</label>
                        <select name="image_type" class="form-select">
                            <option value="exterior">Eksterior</option>
                            <option value="interior">Interior</option>
                            <option value="feature">Fitur</option>
                            <option value="other">Lainnya</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Deskripsi Gambar</label>
                        <input type="text" name="image_description" class="form-control"
                            placeholder="Deskripsi gambar opsional">
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 mb-5">
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-save me-1"></i> Simpan Produk
            </button>

            <a href="{{ url('cms/manage-product') }}" class="btn btn-light-secondary px-4">
                Batal
            </a>
        </div>
    </form>
@endsection

@push('script')
    <script>
        const priceInput = document.getElementById('price_input');

        if (priceInput) {
            priceInput.addEventListener('input', function() {
                let raw = this.value.replace(/\D/g, '');
                this.value = raw.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            });
        }

        const checkAllBtn = document.getElementById('checkAllBtn');
        const uncheckAllBtn = document.getElementById('uncheckAllBtn');

        if (checkAllBtn) {
            checkAllBtn.addEventListener('click', function() {
                document.querySelectorAll('.facility-check').forEach(function(checkbox) {
                    checkbox.checked = true;
                });
            });
        }

        if (uncheckAllBtn) {
            uncheckAllBtn.addEventListener('click', function() {
                document.querySelectorAll('.facility-check').forEach(function(checkbox) {
                    checkbox.checked = false;
                });
            });
        }
    </script>
@endpush
