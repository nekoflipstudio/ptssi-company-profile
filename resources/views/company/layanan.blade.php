@extends('layouts.company')

@section('title', 'Layanan')

@section('content')

<section class="hero">
    <div class="container">
        <h1>Layanan SSI</h1>
        <p>Layanan pengelolaan uang Rupiah dan dukungan operasional perbankan.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <h2 class="section-title">Layanan Kami</h2>
        <p class="section-desc">
            PT Swadharma Sarana Informatika menyediakan layanan untuk
            mendukung kelancaran operasional ATM dan pengelolaan uang tunai.
            Klik salah satu layanan untuk melihat detailnya.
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

                        <p><span class="badge">{{ $layanan->kategori }}</span></p>
                        <p>{{ \Illuminate\Support\Str::limit($layanan->deskripsi, 130) }}</p>

                        <a href="{{ route('layanan.detail', $layanan->id) }}" class="link-more">Lihat detail &rarr;</a>
                    </div>
                </div>
            @empty
                <p>Belum ada data layanan yang tersedia.</p>
            @endforelse
        </div>
    </div>
</section>

@endsection
