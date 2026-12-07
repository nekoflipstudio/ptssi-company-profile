@extends('layouts.company')

@section('title', 'Galeri')

@section('content')

<section class="hero hero-small">
    <div class="container">
        <h1>Galeri</h1>
        <p>Dokumentasi layanan dan kegiatan PT Swadharma Sarana Informatika.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="grid">
            @forelse ($galeris as $galeri)
                <div class="card">
                    <img src="{{ $galeri->gambar_url }}" alt="{{ $galeri->judul }}">
                    <div class="card-body">
                        <h3>{{ $galeri->judul }}</h3>
                        @if ($galeri->deskripsi)
                            <p>{{ $galeri->deskripsi }}</p>
                        @endif
                    </div>
                </div>
            @empty
                <p>Belum ada foto galeri.</p>
            @endforelse
        </div>
    </div>
</section>

@endsection
