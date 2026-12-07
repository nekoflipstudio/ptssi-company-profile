<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\Layanan;
use App\Models\ProfilPerusahaan;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalArtikel'   => Artikel::count(),
            'artikelPublish' => Artikel::where('status', 'Publish')->count(),
            'totalLayanan'   => Layanan::count(),
            'layananAktif'   => Layanan::where('status_layanan', 'Aktif')->count(),
            'totalGaleri'    => Galeri::count(),
            'totalProfil'    => ProfilPerusahaan::count(),
            'artikelTerbaru' => Artikel::latest()->take(5)->get(),
        ]);
    }
}
