<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('layanans')->truncate();

        DB::table('layanans')->insert([
            [
                'nama_layanan' => 'Cash Replenishment',
                'kategori' => 'Perbankan',
                'deskripsi' => 'Layanan pengisian uang tunai pada mesin ATM.',
                'manfaat' => 'Menjaga ketersediaan uang tunai bagi nasabah.',
                'cakupan' => 'Pengisian dan pemeriksaan uang ATM',
                'target_pengguna' => 'Bank dan lembaga keuangan',
                'gambar' => 'images/atm.jpg',
                'status_layanan' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_layanan' => 'First Level Maintenance',
                'kategori' => 'Pemeliharaan',
                'deskripsi' => 'Pemeliharaan awal perangkat ATM.',
                'manfaat' => 'Menjaga perangkat tetap beroperasi.',
                'cakupan' => 'Pemeriksaan dan perawatan rutin',
                'target_pengguna' => 'Bank dan perusahaan',
                'gambar' => 'images/flm.jpg',
                'status_layanan' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_layanan' => 'Second Level Maintenance',
                'kategori' => 'Pemeliharaan',
                'deskripsi' => 'Penanganan gangguan teknis tingkat lanjut.',
                'manfaat' => 'Mempercepat penyelesaian gangguan perangkat.',
                'cakupan' => 'Perbaikan dan penggantian komponen',
                'target_pengguna' => 'Bank dan lembaga keuangan',
                'gambar' => 'images/slm.jpg',
                'status_layanan' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_layanan' => 'Cash In Transit',
                'kategori' => 'Keamanan',
                'deskripsi' => 'Layanan pengangkutan uang tunai secara aman.',
                'manfaat' => 'Mendukung distribusi uang tunai yang aman.',
                'cakupan' => 'Pengangkutan uang antar lokasi',
                'target_pengguna' => 'Bank dan perusahaan keuangan',
                'gambar' => 'images/cit.jpg',
                'status_layanan' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_layanan' => 'Cash Processing',
                'kategori' => 'Perbankan',
                'deskripsi' => 'Pengolahan dan pemeriksaan uang tunai.',
                'manfaat' => 'Membantu memastikan uang diproses dengan tepat.',
                'cakupan' => 'Penghitungan dan penyortiran uang',
                'target_pengguna' => 'Bank dan lembaga keuangan',
                'gambar' => 'images/cash.jpg',
                'status_layanan' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_layanan' => 'Cash Vaulting',
                'kategori' => 'Keamanan',
                'deskripsi' => 'Penyimpanan uang tunai dengan sistem pengamanan.',
                'manfaat' => 'Mendukung keamanan penyimpanan uang.',
                'cakupan' => 'Penyimpanan dan pengelolaan uang',
                'target_pengguna' => 'Bank dan lembaga keuangan',
                'gambar' => 'images/vaulting.jpg',
                'status_layanan' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_layanan' => 'ATM Managed Service',
                'kategori' => 'Teknologi',
                'deskripsi' => 'Pengelolaan operasional mesin ATM.',
                'manfaat' => 'Mendukung kelancaran operasional ATM.',
                'cakupan' => 'Pengelolaan dan pemantauan ATM',
                'target_pengguna' => 'Bank',
                'gambar' => 'images/managed.jpg',
                'status_layanan' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_layanan' => 'ATM Monitoring',
                'kategori' => 'Teknologi',
                'deskripsi' => 'Pemantauan kondisi dan ketersediaan mesin ATM.',
                'manfaat' => 'Membantu mendeteksi gangguan lebih cepat.',
                'cakupan' => 'Pemantauan status dan gangguan ATM',
                'target_pengguna' => 'Bank dan penyedia ATM',
                'gambar' => 'images/monitoring.jpg',
                'status_layanan' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_layanan' => 'ATM Installation',
                'kategori' => 'Teknologi',
                'deskripsi' => 'Pemasangan dan penyiapan perangkat ATM.',
                'manfaat' => 'Mendukung perluasan jaringan layanan perbankan.',
                'cakupan' => 'Instalasi dan konfigurasi perangkat',
                'target_pengguna' => 'Bank',
                'gambar' => 'images/installation.jpg',
                'status_layanan' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_layanan' => 'IT Support',
                'kategori' => 'Teknologi',
                'deskripsi' => 'Dukungan teknis untuk perangkat dan sistem IT.',
                'manfaat' => 'Membantu menjaga kelancaran sistem teknologi.',
                'cakupan' => 'Dukungan perangkat dan sistem IT',
                'target_pengguna' => 'Perusahaan dan lembaga keuangan',
                'gambar' => 'images/support.jpg',
                'status_layanan' => 'Aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
