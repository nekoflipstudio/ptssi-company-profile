@php $l = $layanan ?? null; @endphp

<div class="form-row">
    <div class="form-group">
        <label for="nama_layanan">Nama Layanan</label>
        <input type="text" id="nama_layanan" name="nama_layanan" value="{{ old('nama_layanan', $l->nama_layanan ?? '') }}" class="{{ $errors->has('nama_layanan') ? 'is-invalid' : '' }}">
        @error('nama_layanan') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="kategori">Kategori</label>
        <select id="kategori" name="kategori" class="{{ $errors->has('kategori') ? 'is-invalid' : '' }}">
            <option value="">-- Pilih kategori --</option>
            @foreach ($kategoris as $k)
                <option value="{{ $k }}" @selected(old('kategori', $l->kategori ?? '') === $k)>{{ $k }}</option>
            @endforeach
        </select>
        @error('kategori') <div class="field-error">{{ $message }}</div> @enderror
    </div>
</div>

<div class="form-group">
    <label for="deskripsi">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" class="{{ $errors->has('deskripsi') ? 'is-invalid' : '' }}">{{ old('deskripsi', $l->deskripsi ?? '') }}</textarea>
    @error('deskripsi') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="manfaat">Manfaat</label>
    <textarea id="manfaat" name="manfaat" style="min-height:80px" class="{{ $errors->has('manfaat') ? 'is-invalid' : '' }}">{{ old('manfaat', $l->manfaat ?? '') }}</textarea>
    @error('manfaat') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <div class="form-group">
        <label for="cakupan">Cakupan</label>
        <input type="text" id="cakupan" name="cakupan" value="{{ old('cakupan', $l->cakupan ?? '') }}" class="{{ $errors->has('cakupan') ? 'is-invalid' : '' }}">
        @error('cakupan') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="target_pengguna">Target Pengguna</label>
        <input type="text" id="target_pengguna" name="target_pengguna" value="{{ old('target_pengguna', $l->target_pengguna ?? '') }}" class="{{ $errors->has('target_pengguna') ? 'is-invalid' : '' }}">
        @error('target_pengguna') <div class="field-error">{{ $message }}</div> @enderror
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label for="status_layanan">Status Layanan</label>
        <select id="status_layanan" name="status_layanan" class="{{ $errors->has('status_layanan') ? 'is-invalid' : '' }}">
            @foreach (['Aktif', 'Nonaktif'] as $s)
                <option value="{{ $s }}" @selected(old('status_layanan', $l->status_layanan ?? 'Aktif') === $s)>{{ $s }}</option>
            @endforeach
        </select>
        @error('status_layanan') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="gambar">Gambar (opsional)</label>
        @if ($l && $l->gambar)
            <img src="{{ $l->gambar_url }}" alt="Gambar layanan" class="preview">
        @endif
        <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp">
        <div class="hint">Format JPG/PNG/WEBP, maksimal 2 MB.{{ $l && $l->gambar ? ' Kosongkan jika tidak ingin mengganti gambar.' : '' }}</div>
        @error('gambar') <div class="field-error">{{ $message }}</div> @enderror
    </div>
</div>

<button type="submit" class="btn">Simpan</button>
<a href="{{ route('admin.layanan.index') }}" class="btn btn-light">Batal</a>
