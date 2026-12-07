@extends('layouts.admin')

@section('title', 'Galeri')
@section('heading', 'Galeri')

@section('content')
<div class="panel">
    <div class="toolbar">
        <span style="color:#64748b">Total: {{ $galeris->total() }} foto</span>
        <a href="{{ route('admin.galeri.create') }}" class="btn">+ Tambah Foto</a>
    </div>

    @if ($galeris->count())
        <div class="gallery">
            @foreach ($galeris as $galeri)
                <div class="item">
                    <img src="{{ $galeri->gambar_url }}" alt="{{ $galeri->judul }}">
                    <div class="info">
                        <strong>{{ $galeri->judul }}</strong>
                        <div class="actions">
                            <a href="{{ route('admin.galeri.edit', $galeri) }}" class="btn btn-light btn-sm">Ubah</a>
                            <form action="{{ route('admin.galeri.destroy', $galeri) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p class="empty">Belum ada foto galeri.</p>
    @endif

    {{ $galeris->links() }}
</div>
@endsection
