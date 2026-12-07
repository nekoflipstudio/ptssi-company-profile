<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Admin PT SSI</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

<aside class="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="brand">
        <img src="{{ asset('images/ssi.png') }}" alt="Logo PT SSI">
        <span>Admin Panel<br>PT SSI</span>
    </a>

    <nav>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>

        <div class="label">Kelola Konten</div>
        <a href="{{ route('admin.profil.index') }}" class="{{ request()->routeIs('admin.profil.*') ? 'active' : '' }}">Profil Perusahaan</a>
        <a href="{{ route('admin.layanan.index') }}" class="{{ request()->routeIs('admin.layanan.*') ? 'active' : '' }}">Layanan</a>
        <a href="{{ route('admin.artikel.index') }}" class="{{ request()->routeIs('admin.artikel.*') ? 'active' : '' }}">Artikel / Berita</a>
        <a href="{{ route('admin.galeri.index') }}" class="{{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}">Galeri</a>

        <div class="label">Laporan</div>
        <a href="{{ route('admin.laporan.layanan') }}" class="{{ request()->routeIs('admin.laporan.layanan*') ? 'active' : '' }}">Report Layanan</a>
        <a href="{{ route('admin.laporan.artikel') }}" class="{{ request()->routeIs('admin.laporan.artikel*') ? 'active' : '' }}">Report Artikel</a>

        <div class="label">Lainnya</div>
        <a href="{{ route('home') }}" target="_blank">Lihat Website</a>
    </nav>

    <form action="{{ route('logout') }}" method="POST" class="logout">
        @csrf
        <button type="submit">Logout</button>
    </form>
</aside>

<div class="main">
    <header class="topbar">
        <h1>@yield('heading')</h1>
        <span class="user">Halo, <strong>{{ session('admin_name') }}</strong></span>
    </header>

    <div class="content">
        @include('admin.partials.alerts')
        @yield('content')
    </div>
</div>

</body>
</html>
