<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{


public function up(): void
{
    Schema::create('layanans', function (Blueprint $table) {
        $table->id();
        $table->string('nama_layanan');
        $table->string('kategori');
        $table->text('deskripsi');
        $table->text('manfaat');
        $table->string('cakupan');
        $table->string('target_pengguna');
        $table->string('gambar')->nullable();
        $table->string('status_layanan')->default('Aktif');
        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('layanans');
    }
};
