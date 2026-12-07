<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProfilSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('profil_perusahaans')->truncate();

        DB::table('profil_perusahaans')->insert([
            [
                'judul' => 'Tentang Kami',
                'konten' => 'PT Swadharma Sarana Informatika (SSI) merupakan perusahaan yang bergerak di bidang Penyelenggara Jasa Pengolahan Uang Rupiah (PJPUR). SSI menyediakan layanan pengelolaan uang tunai, pemrosesan dan penyimpanan uang Rupiah, serta layanan pengisian dan pemeliharaan mesin ATM, CDM, dan CRM.

SSI didirikan pada 15 Mei 1996. Pada awalnya, perusahaan berfokus pada layanan perawatan mesin ATM Bank BNI di wilayah Jabodetabek. Seiring perkembangannya, SSI memperluas layanan ke bidang cash management dan pengolahan uang Rupiah.',
                'urutan' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Visi',
                'konten' => 'Menjadi layanan terkemuka penyedia solusi teknologi dan jasa pengelolaan ATM serta fasilitas pendukung yang mengutamakan kepuasan pelanggan.',
                'urutan' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Misi',
                'konten' => 'Menyediakan dan mendukung jasa layanan IT dan cash handling secara profesional dengan tenaga terampil untuk memberikan solusi berkualitas kepada pelanggan.',
                'urutan' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Bidang Usaha',
                'konten' => 'Pengelolaan uang Rupiah, pengisian uang ATM, pemeliharaan mesin ATM, pemrosesan uang tunai, dan layanan pendukung operasional perbankan.',
                'urutan' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Sejarah 1996',
                'konten' => '15 Mei 1996: PT Swadharma Sarana Informatika didirikan dan memulai layanan perawatan mesin ATM Bank BNI di wilayah Jabodetabek.',
                'urutan' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Sejarah 2016',
                'konten' => '2016: SSI memperoleh izin dari Bank Indonesia untuk menyelenggarakan jasa pengolahan uang Rupiah.',
                'urutan' => 6,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
