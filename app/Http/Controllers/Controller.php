<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     */
    protected function pesan(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string'   => ':attribute harus berupa teks.',
            'email'    => 'Format :attribute tidak valid.',
            'integer'  => ':attribute harus berupa angka.',
            'min'      => [
                'string'  => ':attribute minimal :min karakter.',
                'numeric' => ':attribute minimal :min.',
            ],
            'max'      => [
                'string'  => ':attribute maksimal :max karakter.',
                'numeric' => ':attribute maksimal :max.',
                'file'    => 'Ukuran :attribute maksimal :max KB.',
            ],
            'in'       => ':attribute yang dipilih tidak valid.',
            'image'    => ':attribute harus berupa gambar.',
            'mimes'    => ':attribute harus berformat :values.',
            'uploaded' => ':attribute gagal diunggah (cek ukuran file).',
        ];
    }
}
