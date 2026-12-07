<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

trait ImageUpload
{
    protected function simpanGambar(UploadedFile $file, string $folder): string
    {
        return $file->store($folder, 'public');
    }

    protected function hapusGambar(?string $path): void
    {
        // gambar bawaan di public/images tidak ikut dihapus
        if ($path && !str_starts_with($path, 'images/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
