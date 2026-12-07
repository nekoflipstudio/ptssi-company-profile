<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Layanan;
use App\Traits\ImageUpload;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    use ImageUpload;

    public const KATEGORI = ['Perbankan', 'Pemeliharaan', 'Keamanan', 'Teknologi'];

    private function rules(): array
    {
        return [
            'nama_layanan'    => ['required', 'string', 'max:150'],
            'kategori'        => ['required', 'in:' . implode(',', self::KATEGORI)],
            'deskripsi'       => ['required', 'string'],
            'manfaat'         => ['required', 'string'],
            'cakupan'         => ['required', 'string', 'max:255'],
            'target_pengguna' => ['required', 'string', 'max:255'],
            'status_layanan'  => ['required', 'in:Aktif,Nonaktif'],
            'gambar'          => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function index(Request $request)
    {
        $q = $request->query('q');

        $layanans = Layanan::when($q, fn ($query) => $query->where('nama_layanan', 'like', "%{$q}%"))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.layanan.index', compact('layanans', 'q'));
    }

    public function create()
    {
        return view('admin.layanan.create', ['kategoris' => self::KATEGORI]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->pesan());

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->simpanGambar($request->file('gambar'), 'layanan');
        } else {
            unset($data['gambar']);
        }

        Layanan::create($data);

        return redirect()->route('admin.layanan.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Layanan $layanan)
    {
        return view('admin.layanan.edit', [
            'layanan'   => $layanan,
            'kategoris' => self::KATEGORI,
        ]);
    }

    public function update(Request $request, Layanan $layanan)
    {
        $data = $request->validate($this->rules(), $this->pesan());

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($layanan->gambar);
            $data['gambar'] = $this->simpanGambar($request->file('gambar'), 'layanan');
        } else {
            unset($data['gambar']);
        }

        $layanan->update($data);

        return redirect()->route('admin.layanan.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Layanan $layanan)
    {
        $this->hapusGambar($layanan->gambar);
        $layanan->delete();

        return redirect()->route('admin.layanan.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}
