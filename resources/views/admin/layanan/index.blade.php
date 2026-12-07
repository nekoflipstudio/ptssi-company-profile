@extends('layouts.admin')

@section('title', 'Layanan')
@section('heading', 'Layanan')

@section('content')
<div class="panel">
    <div class="toolbar">
        <form action="{{ route('admin.layanan.index') }}" method="GET">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama layanan..." style="width:240px">
            <button type="submit" class="btn btn-light">Cari</button>
        </form>
        <a href="{{ route('admin.layanan.create') }}" class="btn">+ Tambah Layanan</a>
    </div>

    <table>
        <thead>
            <tr><th>No</th><th>Gambar</th><th>Nama Layanan</th><th>Kategori</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($layanans as $layanan)
                <tr>
                    <td>{{ $layanans->firstItem() + $loop->index }}</td>
                    <td>
                        @if ($layanan->gambar_url)
                            <img src="{{ $layanan->gambar_url }}" alt="" class="thumb">
                        @else
                            -
                        @endif
                    </td>
                    <td><strong>{{ $layanan->nama_layanan }}</strong><br><small style="color:#94a3b8">{{ \Illuminate\Support\Str::limit($layanan->deskripsi, 70) }}</small></td>
                    <td>{{ $layanan->kategori }}</td>
                    <td><span class="badge {{ $layanan->status_layanan === 'Aktif' ? 'badge-green' : 'badge-gray' }}">{{ $layanan->status_layanan }}</span></td>
                    <td>
                        <div class="actions">
                            <a href="{{ route('admin.layanan.edit', $layanan) }}" class="btn btn-light btn-sm">Ubah</a>
                            <form action="{{ route('admin.layanan.destroy', $layanan) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty">Belum ada data layanan.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $layanans->links() }}
</div>
@endsection
