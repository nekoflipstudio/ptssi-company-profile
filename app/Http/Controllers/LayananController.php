<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Layanan;
use App\Models\ProfilPerusahaan;

class LayananController extends Controller
{
    public function index()
    {
        $layanans = Layanan::where('status_layanan', 'Aktif')
            ->take(3)
            ->get();

        $artikels = Artikel::where('status', 'Publish')
            ->latest()
            ->take(3)
            ->get();

        return view('company.home', compact('layanans', 'artikels'));
    }

    public function profil()
    {
        $profils = ProfilPerusahaan::orderBy('urutan')->orderBy('id')->get();

        return view('company.profil', compact('profils'));
    }

    public function layanan()
    {
        $layanans = Layanan::where('status_layanan', 'Aktif')->get();

        return view('company.layanan', compact('layanans'));
    }

    public function detail(int $id)
    {
        $layanan = Layanan::where('status_layanan', 'Aktif')->findOrFail($id);

        $lainnya = Layanan::where('status_layanan', 'Aktif')
            ->where('id', '!=', $layanan->id)
            ->take(3)
            ->get();

        return view('company.layanan-detail', compact('layanan', 'lainnya'));
    }

    public function kontak()
    {
        return view('company.kontak');
    }
}
