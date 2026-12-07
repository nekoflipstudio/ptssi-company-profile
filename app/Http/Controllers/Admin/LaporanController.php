<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Models\Layanan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

/**
 * Laporan + export PDF (DomPDF) untuk menu Layanan dan Artikel.
 */
class LaporanController extends Controller
{
    private function layananQuery(Request $request)
    {
        return Layanan::query()
            ->when($request->query('kategori'), fn ($q, $v) => $q->where('kategori', $v))
            ->when($request->query('status'), fn ($q, $v) => $q->where('status_layanan', $v))
            ->orderBy('nama_layanan');
    }

    private function artikelQuery(Request $request)
    {
        return Artikel::query()
            ->when($request->query('status'), fn ($q, $v) => $q->where('status', $v))
            ->latest();
    }

    private function logoBase64(): ?string
    {
        $path = public_path('images/ssi.png');

        return is_file($path)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($path))
            : null;
    }

    /* ---------- LAYANAN ---------- */

    public function layanan(Request $request)
    {
        return view('admin.laporan.layanan', [
            'layanans'  => $this->layananQuery($request)->get(),
            'kategoris' => LayananController::KATEGORI,
            'kategori'  => $request->query('kategori'),
            'status'    => $request->query('status'),
        ]);
    }

    public function layananPdf(Request $request)
    {
        $pdf = Pdf::loadView('admin.laporan.pdf_layanan', [
            'layanans' => $this->layananQuery($request)->get(),
            'tanggal'  => now()->format('d-m-Y H:i') . ' WIB',
            'logo'     => $this->logoBase64(),
            'kategori' => $request->query('kategori'),
            'status'   => $request->query('status'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-layanan-' . now()->format('Ymd-His') . '.pdf');
    }

    /* ---------- ARTIKEL ---------- */

    public function artikel(Request $request)
    {
        return view('admin.laporan.artikel', [
            'artikels' => $this->artikelQuery($request)->get(),
            'status'   => $request->query('status'),
        ]);
    }

    public function artikelPdf(Request $request)
    {
        $pdf = Pdf::loadView('admin.laporan.pdf_artikel', [
            'artikels' => $this->artikelQuery($request)->get(),
            'tanggal'  => now()->format('d-m-Y H:i') . ' WIB',
            'logo'     => $this->logoBase64(),
            'status'   => $request->query('status'),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('laporan-artikel-' . now()->format('Ymd-His') . '.pdf');
    }
}
