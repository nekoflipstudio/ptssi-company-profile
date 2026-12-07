@php $a = $artikel ?? null; @endphp

<div class="form-group">
    <label for="judul">Judul Artikel</label>
    <input type="text" id="judul" name="judul" value="{{ old('judul', $a->judul ?? '') }}" class="{{ $errors->has('judul') ? 'is-invalid' : '' }}">
    @error('judul') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="ringkasan">Ringkasan</label>
    <textarea id="ringkasan" name="ringkasan" style="min-height:80px" class="{{ $errors->has('ringkasan') ? 'is-invalid' : '' }}">{{ old('ringkasan', $a->ringkasan ?? '') }}</textarea>
    <div class="hint">Maksimal 300 karakter. Tampil di daftar berita.</div>
    @error('ringkasan') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="isi">Isi Artikel</label>
    <textarea id="isi" name="isi" style="min-height:220px" class="{{ $errors->has('isi') ? 'is-invalid' : '' }}">{{ old('isi', $a->isi ?? '') }}</textarea>
    @error('isi') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="form-row">
    <div class="form-group">
        <label for="status">Status</label>
        <select id="status" name="status" class="{{ $errors->has('status') ? 'is-invalid' : '' }}">
            @foreach (['Publish', 'Draft'] as $s)
                <option value="{{ $s }}" @selected(old('status', $a->status ?? 'Publish') === $s)>{{ $s }}</option>
            @endforeach
        </select>
        @error('status') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="gambar">Gambar (opsional)</label>
        @if ($a && $a->gambar)
            <img src="{{ $a->gambar_url }}" alt="Gambar artikel" class="preview">
        @endif
        <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp">
        <div class="hint">Format JPG/PNG/WEBP, maksimal 2 MB.{{ $a && $a->gambar ? ' Kosongkan jika tidak ingin mengganti gambar.' : '' }}</div>
        @error('gambar') <div class="field-error">{{ $message }}</div> @enderror
    </div>
</div>

<button type="submit" class="btn">Simpan</button>
<a href="{{ route('admin.artikel.index') }}" class="btn btn-light">Batal</a>
