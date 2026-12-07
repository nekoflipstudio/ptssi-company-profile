@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')

<div class="stats">
    <div class="stat">
        <div class="num">{{ $totalArtikel }}</div>
        <div class="txt">Total Artikel</div>
        <small>{{ $artikelPublish }} dipublikasikan</small>
    </div>
    <div class="stat">
        <div class="num">{{ $totalLayanan }}</div>
        <div class="txt">Total Layanan</div>
        <small>{{ $layananAktif }} aktif</small>
    </div>
    <div class="stat">
        <div class="num">{{ $totalGaleri }}</div>
        <div class="txt">Foto Galeri</div>
        <small>&nbsp;</small>
    </div>
    <div class="stat">
        <div class="num">{{ $totalProfil }}</div>
        <div class="txt">Data Profil Perusahaan</div>
        <small>&nbsp;</small>
    </div>
</div>

<div class="panel">
    <h2>Menu Pengelolaan Sistem</h2>
    <div class="menu-grid">
        <a href="{{ route('admin.profil.index') }}" class="menu-card">Profil Perusahaan<span>Kelola tentang, visi, misi, sejarah</span></a>
        <a href="{{ route('admin.layanan.index') }}" class="menu-card">Layanan<span>Kelola produk/layanan perusahaan</span></a>
        <a href="{{ route('admin.artikel.index') }}" class="menu-card">Artikel / Berita<span>Tulis dan kelola berita</span></a>
        <a href="{{ route('admin.galeri.index') }}" class="menu-card">Galeri<span>Kelola foto kegiatan</span></a>
        <a href="{{ route('admin.laporan.layanan') }}" class="menu-card">Report Layanan<span>Lihat &amp; cetak laporan PDF</span></a>
        <a href="{{ route('admin.laporan.artikel') }}" class="menu-card">Report Artikel<span>Lihat &amp; cetak laporan PDF</span></a>
    </div>
</div>

<div class="panel">
    <h2>Artikel Terbaru</h2>
    <table>
        <thead>
            <tr><th>Judul</th><th>Status</th><th>Dibuat</th></tr>
        </thead>
        <tbody>
            @forelse ($artikelTerbaru as $artikel)
                <tr>
                    <td>{{ $artikel->judul }}</td>
                    <td>
                        <span class="badge {{ $artikel->status === 'Publish' ? 'badge-green' : 'badge-gray' }}">{{ $artikel->status }}</span>
                    </td>
                    <td>{{ $artikel->created_at?->format('d-m-Y H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="empty">Belum ada artikel.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
