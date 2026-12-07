@extends('layouts.company')

@section('title', 'Home')

@section('content')

<section class="hero">
    <div class="container">
        <h1>Solusi Teknologi dan Layanan Perbankan Terintegrasi</h1>

        <p>
            PT Swadharma Sarana Informatika mendukung kebutuhan operasional
            dan teknologi melalui layanan yang mengutamakan kualitas,
            keamanan, serta keandalan.
        </p>

        <a href="{{ route('layanan') }}" class="btn">Lihat Layanan</a>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="section-title">Layanan Kami</h2>

        <p class="section-desc">
            Berbagai layanan untuk mendukung operasional bisnis dan perbankan.
        </p>

        <div class="grid">
            @forelse ($layanans as $layanan)
                <div class="card">
                    @if ($layanan->gambar_url)
                        <a href="{{ route('layanan.detail', $layanan->id) }}">
                            <img src="{{ $layanan->gambar_url }}" alt="{{ $layanan->nama_layanan }}">
                        </a>
                    @endif
                    <div class="card-body">
                        <h3><a href="{{ route('layanan.detail', $layanan->id) }}" class="card-link">{{ $layanan->nama_layanan }}</a></h3>
                        <p>{{ \Illuminate\Support\Str::limit($layanan->deskripsi, 130) }}</p>
                        <a href="{{ route('layanan.detail', $layanan->id) }}" class="link-more">Lihat detail &rarr;</a>
                    </div>
                </div>
            @empty
                <p>Belum ada data layanan yang tersedia.</p>
            @endforelse
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <a href="{{ route('layanan') }}" class="btn btn-red">Lihat Semua Layanan</a>
        </div>
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <h2 class="section-title">Berita Terbaru</h2>

        <p class="section-desc">Informasi dan kabar terbaru dari PT Swadharma Sarana Informatika.</p>

        <div class="grid">
            @forelse ($artikels as $artikel)
                <div class="card">
                    @if ($artikel->gambar_url)
                        <img src="{{ $artikel->gambar_url }}" alt="{{ $artikel->judul }}">
                    @endif
                    <div class="card-body">
                        <span class="badge">{{ $artikel->created_at?->format('d M Y') }}</span>
                        <h3 style="margin-top:8px">{{ $artikel->judul }}</h3>
                        <p>{{ $artikel->ringkasan }}</p>
                        <a href="{{ route('berita.show', $artikel->slug) }}" class="link-more">Baca selengkapnya &rarr;</a>
                    </div>
                </div>
            @empty
                <p>Belum ada berita.</p>
            @endforelse
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <a href="{{ route('berita') }}" class="btn btn-red">Lihat Semua Berita</a>
        </div>
    </div>
</section>

@endsection
