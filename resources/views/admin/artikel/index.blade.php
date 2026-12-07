@extends('layouts.admin')

@section('title', 'Artikel / Berita')
@section('heading', 'Artikel / Berita')

@section('content')
<div class="panel">
    <div class="toolbar">
        <form action="{{ route('admin.artikel.index') }}" method="GET">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari judul artikel..." style="width:240px">
            <button type="submit" class="btn btn-light">Cari</button>
        </form>
        <a href="{{ route('admin.artikel.create') }}" class="btn">+ Tambah Artikel</a>
    </div>

    <table>
        <thead>
            <tr><th>No</th><th>Gambar</th><th>Judul</th><th>Status</th><th>Dibuat</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($artikels as $artikel)
                <tr>
                    <td>{{ $artikels->firstItem() + $loop->index }}</td>
                    <td>
                        @if ($artikel->gambar_url)
                            <img src="{{ $artikel->gambar_url }}" alt="" class="thumb">
                        @else
                            -
                        @endif
                    </td>
                    <td><strong>{{ $artikel->judul }}</strong><br><small style="color:#94a3b8">{{ $artikel->slug }}</small></td>
                    <td><span class="badge {{ $artikel->status === 'Publish' ? 'badge-green' : 'badge-gray' }}">{{ $artikel->status }}</span></td>
                    <td>{{ $artikel->created_at?->format('d-m-Y') }}</td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('admin.artikel.edit', $artikel) }}" class="btn btn-light btn-sm">Ubah</a>
                            <form action="{{ route('admin.artikel.destroy', $artikel) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty">Belum ada data artikel.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $artikels->links() }}
</div>
@endsection
