<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilPerusahaan;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    private function rules(): array
    {
        return [
            'judul'  => ['required', 'string', 'max:150'],
            'konten' => ['required', 'string', 'min:10'],
            'urutan' => ['required', 'integer', 'min:0', 'max:999'],
        ];
    }

    public function index()
    {
        $profils = ProfilPerusahaan::orderBy('urutan')->orderBy('id')->get();

        return view('admin.profil.index', compact('profils'));
    }

    public function create()
    {
        return view('admin.profil.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->pesan());

        ProfilPerusahaan::create($data);

        return redirect()->route('admin.profil.index')
            ->with('success', 'Data profil berhasil ditambahkan.');
    }

    public function edit(ProfilPerusahaan $profil)
    {
        return view('admin.profil.edit', compact('profil'));
    }

    public function update(Request $request, ProfilPerusahaan $profil)
    {
        $data = $request->validate($this->rules(), $this->pesan());

        $profil->update($data);

        return redirect()->route('admin.profil.index')
            ->with('success', 'Data profil berhasil diperbarui.');
    }

    public function destroy(ProfilPerusahaan $profil)
    {
        $profil->delete();

        return redirect()->route('admin.profil.index')
            ->with('success', 'Data profil berhasil dihapus.');
    }
}
