@extends('layouts.admin')

@section('title', 'Profil Perusahaan')
@section('heading', 'Profil Perusahaan')

@section('content')
<div class="panel">
    <div class="toolbar">
        <span style="color:#64748b">Data ini tampil di halaman Profil website.</span>
        <a href="{{ route('admin.profil.create') }}" class="btn">+ Tambah Data</a>
    </div>

    <table>
        <thead>
            <tr><th>Urutan</th><th>Judul</th><th>Konten</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($profils as $profil)
                <tr>
                    <td>{{ $profil->urutan }}</td>
                    <td><strong>{{ $profil->judul }}</strong></td>
                    <td>{{ \Illuminate\Support\Str::limit($profil->konten, 110) }}</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('admin.profil.edit', $profil) }}" class="btn btn-light btn-sm">Ubah</a>
                            <form action="{{ route('admin.profil.destroy', $profil) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="empty">Belum ada data profil.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
