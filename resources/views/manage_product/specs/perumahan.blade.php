<div class="mb-3">
    <label class="form-label fw-medium">Status Unit</label>
    <div class="d-flex gap-3">
        <label class="d-flex align-items-center gap-2" style="cursor:pointer;">
            <input type="radio" name="stock_status" value="available" {{ ($d->stock_status ?? 'available') == 'available' ? 'checked' : '' }} class="form-check-input m-0">
            <span class="badge px-2 py-1" style="background:#e8f5e9;color:#2e7d32;">Unit Available</span>
        </label>
        <label class="d-flex align-items-center gap-2" style="cursor:pointer;">
            <input type="radio" name="stock_status" value="ready_stock" {{ ($d->stock_status ?? '') == 'ready_stock' ? 'checked' : '' }} class="form-check-input m-0">
            <span class="badge px-2 py-1" style="background:#fff3e0;color:#e65100;">Siap Huni</span>
        </label>
    </div>
</div>
<div class="spec-grid">
    <div>
        <label class="form-label">Luas Tanah (m²)</label>
        <input type="text" name="luas_tanah" class="form-control form-control-sm" value="{{ $d->luas_tanah ?? old('luas_tanah') }}">
    </div>
    <div>
        <label class="form-label">Luas Bangunan (m²)</label>
        <input type="text" name="luas_bangunan" class="form-control form-control-sm" value="{{ $d->luas_bangunan ?? old('luas_bangunan') }}">
    </div>
    <div>
        <label class="form-label">Jumlah Lantai</label>
        <input type="text" name="floor" class="form-control form-control-sm" value="{{ $d->floor ?? old('floor') }}">
    </div>
    <div>
        <label class="form-label">Kamar Tidur</label>
        <div class="d-flex gap-2">
            <input type="text" name="bedroom" class="form-control form-control-sm" placeholder="Jumlah" value="{{ $d->bedroom ?? old('bedroom') }}">
            <input type="text" name="bedroom_bonus" class="form-control form-control-sm" placeholder="+ Bonus" value="{{ $d->bedroom_bonus ?? old('bedroom_bonus') }}">
        </div>
    </div>
    <div>
        <label class="form-label">Kamar Mandi</label>
        <div class="d-flex gap-2">
            <input type="text" name="bathroom" class="form-control form-control-sm" placeholder="Jumlah" value="{{ $d->bathroom ?? old('bathroom') }}">
            <input type="text" name="bathroom_bonus" class="form-control form-control-sm" placeholder="+ Bonus" value="{{ $d->bathroom_bonus ?? old('bathroom_bonus') }}">
        </div>
    </div>
    <div>
        <label class="form-label">Ruang Tamu</label>
        <input type="text" name="living_room" class="form-control form-control-sm" value="{{ $d->living_room ?? old('living_room') }}">
    </div>
    <div>
        <label class="form-label">Ruang Keluarga</label>
        <input type="text" name="ruang_keluarga" class="form-control form-control-sm" value="{{ $d->ruang_keluarga ?? old('ruang_keluarga') }}">
    </div>
    <div>
        <label class="form-label">Dapur</label>
        <input type="text" name="kitchen" class="form-control form-control-sm" value="{{ $d->kitchen ?? old('kitchen') }}">
    </div>
    <div>
        <label class="form-label">Garasi / Carport</label>
        <input type="text" name="carport" class="form-control form-control-sm" value="{{ $d->carport ?? old('carport') }}">
    </div>
    <div>
        <label class="form-label">Daya Listrik (Watt)</label>
        <input type="text" name="electricity" class="form-control form-control-sm" value="{{ $d->electricity ?? old('electricity') }}">
    </div>
    <div>
        <label class="form-label">Sumber Air</label>
        <select name="sumber_air" class="form-select form-select-sm">
            <option value="">— Tidak diisi —</option>
            <option value="PDAM" {{ ($d->sumber_air ?? old('sumber_air')) == 'PDAM' ? 'selected' : '' }}>PDAM</option>
            <option value="Sumur" {{ ($d->sumber_air ?? old('sumber_air')) == 'Sumur' ? 'selected' : '' }}>Sumur</option>
            <option value="Bor" {{ ($d->sumber_air ?? old('sumber_air')) == 'Bor' ? 'selected' : '' }}>Bor</option>
        </select>
    </div>
    <div>
        <label class="form-label">Furnished</label>
        <select name="furnished" class="form-select form-select-sm">
            <option value="">— Tidak diisi —</option>
            <option value="Semi Furnished" {{ ($d->furnished ?? old('furnished')) == 'Semi Furnished' ? 'selected' : '' }}>Semi Furnished</option>
            <option value="Full Furnished" {{ ($d->furnished ?? old('furnished')) == 'Full Furnished' ? 'selected' : '' }}>Full Furnished</option>
        </select>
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
