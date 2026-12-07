<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('galeris')->truncate();

        DB::table('galeris')->insert([
            [
                'judul' => 'ATM Maintenance',
                'deskripsi' => 'Dokumentasi layanan pemeliharaan mesin ATM.',
                'gambar' => 'images/flm.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Cash Processing',
                'deskripsi' => 'Pemrosesan dan penghitungan uang tunai.',
                'gambar' => 'images/cash.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Cash Vaulting',
                'deskripsi' => 'Penyimpanan uang tunai dengan sistem pengamanan.',
                'gambar' => 'images/vaulting.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'ATM Monitoring',
                'deskripsi' => 'Pemantauan kondisi dan ketersediaan mesin ATM.',
                'gambar' => 'images/monitoring.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
