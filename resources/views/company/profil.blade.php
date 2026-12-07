@extends('layouts.company')

@section('title', 'Profil Perusahaan')

@section('content')

<section class="hero">
    <div class="container">
        <h1>Profil Perusahaan</h1>
        <p>Mengenal PT Swadharma Sarana Informatika lebih dekat.</p>
    </div>
</section>

<section class="section">
    <div class="container">

        @forelse ($profils as $profil)
            @if ($loop->first)
                <div class="info-box">
                    <h2 class="section-title">{{ $profil->judul }}</h2>
                    <p>{!! nl2br(e($profil->konten)) !!}</p>
                </div>
                <div class="grid">
            @else
                <div class="info-box">
                    <h3>{{ $profil->judul }}</h3>
                    <p>{!! nl2br(e($profil->konten)) !!}</p>
                </div>
            @endif

            @if ($loop->last)
                </div>
            @endif
        @empty
            <p>Belum ada data profil perusahaan.</p>
        @endforelse

        <p>
            Sumber:
            <a href="https://ssilink.co.id/Id/ssi/1"
               target="_blank"
               rel="noopener noreferrer">
                Situs resmi PT Swadharma Sarana Informatika
            </a>
        </p>

    </div>
</section>

@endsection
