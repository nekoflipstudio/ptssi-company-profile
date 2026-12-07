<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artikel;
use App\Traits\ImageUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArtikelController extends Controller
{
    use ImageUpload;

    private function rules(): array
    {
        return [
            'judul'     => ['required', 'string', 'max:150'],
            'ringkasan' => ['required', 'string', 'max:300'],
            'isi'       => ['required', 'string', 'min:20'],
            'status'    => ['required', 'in:Draft,Publish'],
            'gambar'    => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function buatSlug(string $judul): string
    {
        $dasar = Str::slug($judul) ?: 'artikel';
        $slug = $dasar;
        $i = 1;

        while (Artikel::where('slug', $slug)->exists()) {
            $slug = $dasar . '-' . $i++;
        }

        return $slug;
    }

    public function index(Request $request)
    {
        $q = $request->query('q');

        $artikels = Artikel::when($q, fn ($query) => $query->where('judul', 'like', "%{$q}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.artikel.index', compact('artikels', 'q'));
    }

    public function create()
    {
        return view('admin.artikel.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->pesan());

        $data['slug'] = $this->buatSlug($data['judul']);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->simpanGambar($request->file('gambar'), 'artikel');
        } else {
            unset($data['gambar']);
        }

        Artikel::create($data);

        return redirect()->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Artikel $artikel)
    {
        return view('admin.artikel.edit', compact('artikel'));
    }

    public function update(Request $request, Artikel $artikel)
    {
        $data = $request->validate($this->rules(), $this->pesan());

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($artikel->gambar);
            $data['gambar'] = $this->simpanGambar($request->file('gambar'), 'artikel');
        } else {
            unset($data['gambar']);
        }

        $artikel->update($data);

        return redirect()->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Artikel $artikel)
    {
        $this->hapusGambar($artikel->gambar);
        $artikel->delete();

        return redirect()->route('admin.artikel.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }
}
