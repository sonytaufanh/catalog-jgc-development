<div class="spec-grid">
    <div>
        <label class="form-label">Panjang Tanah (m)</label>
        <input type="text" name="panjang_tanah" class="form-control form-control-sm" value="{{ $d->panjang_tanah ?? old('panjang_tanah') }}">
    </div>
    <div>
        <label class="form-label">Lebar Tanah (m)</label>
        <input type="text" name="lebar_tanah" class="form-control form-control-sm" value="{{ $d->lebar_tanah ?? old('lebar_tanah') }}">
    </div>
    <div>
        <label class="form-label">Kontur Tanah</label>
        <input type="text" name="kontur_tanah" class="form-control form-control-sm" placeholder="contoh: Datar" value="{{ $d->kontur_tanah ?? old('kontur_tanah') }}">
    </div>
    <div>
        <label class="form-label">Bentuk Tanah</label>
        <input type="text" name="bentuk_tanah" class="form-control form-control-sm" placeholder="contoh: Persegi" value="{{ $d->bentuk_tanah ?? old('bentuk_tanah') }}">
    </div>
    <div>
        <label class="form-label">View</label>
        <select name="view_direction" class="form-select form-select-sm">
            <option value="">— Pilih —</option>
            <option value="Utara" {{ ($d->view_direction ?? old('view_direction')) == 'Utara' ? 'selected' : '' }}>Utara</option>
            <option value="Timur" {{ ($d->view_direction ?? old('view_direction')) == 'Timur' ? 'selected' : '' }}>Timur</option>
            <option value="Selatan" {{ ($d->view_direction ?? old('view_direction')) == 'Selatan' ? 'selected' : '' }}>Selatan</option>
            <option value="Barat" {{ ($d->view_direction ?? old('view_direction')) == 'Barat' ? 'selected' : '' }}>Barat</option>
            <option value="Timur Laut" {{ ($d->view_direction ?? old('view_direction')) == 'Timur Laut' ? 'selected' : '' }}>Timur Laut</option>
            <option value="Tenggara" {{ ($d->view_direction ?? old('view_direction')) == 'Tenggara' ? 'selected' : '' }}>Tenggara</option>
            <option value="Barat Daya" {{ ($d->view_direction ?? old('view_direction')) == 'Barat Daya' ? 'selected' : '' }}>Barat Daya</option>
            <option value="Barat Laut" {{ ($d->view_direction ?? old('view_direction')) == 'Barat Laut' ? 'selected' : '' }}>Barat Laut</option>
        </select>
    </div>
</div>
<div class="mt-3">
    <label class="form-label">Embed Peta / Link Google Maps</label>
    <textarea name="map_embed_code" class="form-control" rows="2" placeholder="Tempel iframe embed code atau link Google Maps">{{ $d->map_embed_code ?? old('map_embed_code') }}</textarea>
</div>
