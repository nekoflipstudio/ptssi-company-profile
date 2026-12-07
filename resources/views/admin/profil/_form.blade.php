@php $p = $profil ?? null; @endphp

<div class="form-row">
    <div class="form-group">
        <label for="judul">Judul Bagian</label>
        <input type="text" id="judul" name="judul" value="{{ old('judul', $p->judul ?? '') }}" class="{{ $errors->has('judul') ? 'is-invalid' : '' }}" placeholder="contoh: Visi">
        @error('judul') <div class="field-error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="urutan">Urutan Tampil</label>
        <input type="number" id="urutan" name="urutan" value="{{ old('urutan', $p->urutan ?? 0) }}" min="0" class="{{ $errors->has('urutan') ? 'is-invalid' : '' }}">
        <div class="hint">Angka kecil tampil lebih dulu. Urutan pertama tampil lebar penuh di halaman Profil.</div>
        @error('urutan') <div class="field-error">{{ $message }}</div> @enderror
    </div>
</div>

<div class="form-group">
    <label for="konten">Isi / Konten</label>
    <textarea id="konten" name="konten" style="min-height:180px" class="{{ $errors->has('konten') ? 'is-invalid' : '' }}">{{ old('konten', $p->konten ?? '') }}</textarea>
    @error('konten') <div class="field-error">{{ $message }}</div> @enderror
</div>

<button type="submit" class="btn">Simpan</button>
<a href="{{ route('admin.profil.index') }}" class="btn btn-light">Batal</a>
