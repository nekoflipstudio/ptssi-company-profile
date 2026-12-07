@extends('layouts.company')

@section('title', $artikel->judul)

@section('content')

<section class="hero hero-small">
    <div class="container">
        <h1>{{ $artikel->judul }}</h1>
        <p>{{ $artikel->created_at?->format('d F Y') }}</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="info-box article">
            @if ($artikel->gambar_url)
                <img src="{{ $artikel->gambar_url }}" alt="{{ $artikel->judul }}" class="article-img">
            @endif

            <p class="lead">{{ $artikel->ringkasan }}</p>
            <div class="article-body">{!! nl2br(e($artikel->isi)) !!}</div>

            <a href="{{ route('berita') }}" class="btn btn-red" style="margin-top:20px">&larr; Kembali ke Berita</a>
        </div>

        @if ($lainnya->count())
            <h2 class="section-title" style="margin-top:30px">Berita Lainnya</h2>
            <div class="grid">
                @foreach ($lainnya as $item)
                    <div class="card">
                        @if ($item->gambar_url)
                            <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}">
                        @endif
                        <div class="card-body">
                            <h3>{{ $item->judul }}</h3>
                            <p>{{ $item->ringkasan }}</p>
                            <a href="{{ route('berita.show', $item->slug) }}" class="link-more">Baca selengkapnya &rarr;</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

@endsection
