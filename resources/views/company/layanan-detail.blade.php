@extends('layouts.company')

@section('title', $layanan->nama_layanan)

@section('content')

<section class="hero hero-small">
    <div class="container">
        <h1>{{ $layanan->nama_layanan }}</h1>
        <p>Kategori: {{ $layanan->kategori }}</p>
    </div>
</section>

<section class="section">
    <div class="container">

        <div class="info-box article">
            @if ($layanan->gambar_url)
                <img src="{{ $layanan->gambar_url }}" alt="{{ $layanan->nama_layanan }}" class="article-img">
            @endif

            <h3>Deskripsi</h3>
            <p>{!! nl2br(e($layanan->deskripsi)) !!}</p>

            <h3>Manfaat</h3>
            <p>{!! nl2br(e($layanan->manfaat)) !!}</p>

            <h3>Cakupan</h3>
            <p>{{ $layanan->cakupan }}</p>

            <h3>Target Pengguna</h3>
            <p>{{ $layanan->target_pengguna }}</p>

            <h3>Status</h3>
            <p>{{ $layanan->status_layanan }}</p>

            <div style="margin-top:20px">
                <a href="{{ route('layanan') }}" class="btn btn-red">&larr; Kembali ke Layanan</a>
                <a href="{{ route('kontak') }}" class="btn btn-red">Hubungi Kami</a>
            </div>
        </div>

        @if ($lainnya->count())
            <h2 class="section-title" style="margin-top:30px">Layanan Lainnya</h2>
            <div class="grid">
                @foreach ($lainnya as $item)
                    <div class="card">
                        @if ($item->gambar_url)
                            <a href="{{ route('layanan.detail', $item->id) }}">
                                <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_layanan }}">
                            </a>
                        @endif
                        <div class="card-body">
                            <h3><a href="{{ route('layanan.detail', $item->id) }}" class="card-link">{{ $item->nama_layanan }}</a></h3>
                            <p>{{ \Illuminate\Support\Str::limit($item->deskripsi, 110) }}</p>
                            <a href="{{ route('layanan.detail', $item->id) }}" class="link-more">Lihat detail &rarr;</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</section>

@endsection
