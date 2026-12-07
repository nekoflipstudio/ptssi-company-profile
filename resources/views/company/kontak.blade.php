@extends('layouts.company')

@section('title', 'Kontak')

@section('content')

<section class="hero">
    <div class="container">
        <h1>Hubungi Kami</h1>
        <p>Informasi kontak resmi PT Swadharma Sarana Informatika.</p>
    </div>
</section>

<section class="section">
    <div class="container">

        <div class="grid">

            <div class="info-box">
                <h3>Kantor Pusat</h3>
                <p>
                    Bellagio Office Park, Unit OUG 31-32,
                    Jl. Mega Kuningan Barat Kav. E4.3,
                    Setiabudi, Jakarta Selatan 12950.
                </p>
                <p><strong>Telepon:</strong></p>
                <p>(021) 30066109-112</p>
            </div>

            <div class="info-box">
                <h3>Kantor Pusat Operasional</h3>
                <p>
                    Jl. Arteri JORR No. 70,
                    Jati Melati, Pondok Melati,
                    Bekasi 17446.
                </p>
                <p><strong>Telepon:</strong></p>
                <p>(021) 2947 4350</p>
            </div>

            <div class="info-box">
                <h3>Email dan Website</h3>
                <p>
                    <strong>Email:</strong><br>
                    <a href="mailto:ssi@ssilink.co.id">
                        ssi@ssilink.co.id
                    </a>
                </p>
                <p>
                    <strong>Website resmi:</strong><br>
                    <a href="https://ssilink.co.id/Id/home"
                       target="_blank"
                       rel="noopener noreferrer">
                        ssilink.co.id
                    </a>
                </p>
            </div>

        </div>

    </div>
</section>

@endsection