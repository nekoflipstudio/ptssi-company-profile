<?php

namespace App\Traits;

trait HasImageUrl
{
    /**
     * URL gambar. Gambar bawaan project ada di public/images (path "images/..."),
     * gambar hasil upload ada di storage/app/public (diakses lewat /storage/...).
     */
    public function getGambarUrlAttribute(): ?string
    {
        if (!$this->gambar) {
            return null;
        }

        return str_starts_with($this->gambar, 'images/')
            ? asset($this->gambar)
            : asset('storage/' . $this->gambar);
    }
}
