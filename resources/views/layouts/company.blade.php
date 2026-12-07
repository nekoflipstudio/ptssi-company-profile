<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - PT SSI</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <header class="navbar">
        <div class="container nav-content">
            <a href="{{ route('home') }}" class="brand">
                <img src="{{ asset('images/ssi.png') }}" alt="Logo PT SSI" class="brand-logo">
                <span>PT Swadharma Sarana Informatika</span>
            </a>

            <nav>
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('profil') }}">Profil</a>
                <a href="{{ route('layanan') }}">Layanan</a>
                <a href="{{ route('berita') }}">Berita</a>
                <a href="{{ route('galeri') }}">Galeri</a>
                <a href="{{ route('kontak') }}">Kontak</a>
                @if (session('admin_id'))
                    <a href="{{ route('admin.dashboard') }}" class="nav-admin">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="nav-admin">Login</a>
                @endif
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; {{ date('Y') }} PT Swadharma Sarana Informatika. Company Profile.</p>
        </div>
    </footer>

</body>
</html>
