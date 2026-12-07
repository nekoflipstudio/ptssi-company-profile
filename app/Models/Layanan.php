<?php

namespace App\Models;

use App\Traits\HasImageUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    use HasFactory, HasImageUrl;

    protected $fillable = [
        'nama_layanan',
        'kategori',
        'deskripsi',
        'manfaat',
        'cakupan',
        'target_pengguna',
        'gambar',
        'status_layanan',
    ];
}
