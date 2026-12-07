<?php

namespace App\Http\Controllers;

use App\Models\Artikel;

class BeritaController extends Controller
{
    public function index()
    {
        $artikels = Artikel::where('status', 'Publish')
            ->latest()
            ->paginate(6);

        return view('company.berita', compact('artikels'));
    }

    public function show(string $slug)
    {
        $artikel = Artikel::where('status', 'Publish')
            ->where('slug', $slug)
            ->firstOrFail();

        $lainnya = Artikel::where('status', 'Publish')
            ->where('id', '!=', $artikel->id)
            ->latest()
            ->take(3)
            ->get();

        return view('company.berita-detail', compact('artikel', 'lainnya'));
    }
}
