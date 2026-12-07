<?php

namespace App\Models;

use App\Traits\HasImageUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    use HasFactory, HasImageUrl;

    protected $fillable = [
        'judul',
        'deskripsi',
        'gambar',
    ];
}
