<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            ProfilSeeder::class,
            LayananSeeder::class,
            ArtikelSeeder::class,
            GaleriSeeder::class,
        ]);
    }
}
