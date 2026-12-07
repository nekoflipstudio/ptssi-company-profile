@php $g = $galeri ?? null; @endphp

<div class="form-group">
    <label for="judul">Judul Foto</label>
    <input type="text" id="judul" name="judul" value="{{ old('judul', $g->judul ?? '') }}" class="{{ $errors->has('judul') ? 'is-invalid' : '' }}">
    @error('judul') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="deskripsi">Deskripsi (opsional)</label>
    <textarea id="deskripsi" name="deskripsi" style="min-height:80px" class="{{ $errors->has('deskripsi') ? 'is-invalid' : '' }}">{{ old('deskripsi', $g->deskripsi ?? '') }}</textarea>
    @error('deskripsi') <div class="field-error">{{ $message }}</div> @enderror
</div>

<div class="form-group">
    <label for="gambar">Gambar {{ $g ? '(opsional)' : '' }}</label>
    @if ($g && $g->gambar)
        <img src="{{ $g->gambar_url }}" alt="Foto galeri" class="preview">
    @endif
    <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp">
    <div class="hint">Format JPG/PNG/WEBP, maksimal 2 MB.{{ $g ? ' Kosongkan jika tidak ingin mengganti gambar.' : '' }}</div>
    @error('gambar') <div class="field-error">{{ $message }}</div> @enderror
</div>

<button type="submit" class="btn">Simpan</button>
<a href="{{ route('admin.galeri.index') }}" class="btn btn-light">Batal</a>
