@extends('layouts.company')

@section('title', 'Berita')

@section('content')

<section class="hero hero-small">
    <div class="container">
        <h1>Berita &amp; Artikel</h1>
        <p>Informasi dan kabar terbaru dari PT Swadharma Sarana Informatika.</p>
    </div>
</section>

<section class="section">
    <div class="container">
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
                <p>Belum ada berita yang dipublikasikan.</p>
            @endforelse
        </div>

        {{ $artikels->links() }}
    </div>
</section>

@endsection
