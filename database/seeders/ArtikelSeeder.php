<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ArtikelSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('artikels')->truncate();

        DB::table('artikels')->insert([
            [
                'judul' => 'Pentingnya Layanan Cash Replenishment untuk Ketersediaan Uang di ATM',
                'slug' => 'pentingnya-layanan-cash-replenishment',
                'ringkasan' => 'Pengisian uang tunai yang terjadwal membantu menjaga ketersediaan uang bagi nasabah di mesin ATM, sekaligus mengurangi risiko gangguan layanan.',
                'isi' => 'Mesin ATM adalah salah satu titik layanan perbankan yang paling sering dipakai masyarakat. Nasabah bisa menarik uang tunai kapan saja tanpa harus datang ke kantor cabang. Agar kenyamanan ini terjaga, ketersediaan uang di dalam mesin harus selalu diperhatikan.

Layanan Cash Replenishment adalah proses pengisian uang tunai ke mesin ATM secara terjadwal. Prosesnya tidak sekadar memasukkan uang. Ada perencanaan kebutuhan kas, pengaturan jadwal kunjungan, pengisian kaset uang, rekonsiliasi jumlah uang, hingga pencatatan hasil pengisian.

Perencanaan yang baik dimulai dari pola penggunaan ATM. Lokasi di pusat perbelanjaan, perkantoran, atau area wisata punya pola penarikan yang berbeda. Pada akhir pekan, tanggal gajian, atau musim libur, kebutuhan uang tunai biasanya meningkat. Dengan membaca pola ini, jadwal dan jumlah pengisian dapat disesuaikan agar mesin tidak kehabisan uang.

Selain ketersediaan, keamanan menjadi perhatian utama. Pengisian dilakukan oleh petugas terlatih dengan prosedur yang ketat, mulai dari pengambilan uang, pengangkutan, sampai uang masuk ke dalam mesin. Setiap tahap tercatat sehingga dapat ditelusuri apabila diperlukan.

Pengisian yang tepat waktu juga membantu menurunkan keluhan nasabah. ATM yang sering kosong membuat nasabah berpindah ke mesin lain dan menurunkan kepercayaan terhadap layanan bank. Sebaliknya, mesin yang selalu siap digunakan memberi kesan layanan yang andal.

Dari sisi operasional, bank dan lembaga keuangan mendapat manfaat dari pengelolaan kas yang lebih efisien. Uang tidak menumpuk di satu mesin tanpa terpakai, dan tidak pula kekurangan di mesin lain yang ramai. Kondisi ini membantu pengaturan likuiditas tunai secara keseluruhan.

PT Swadharma Sarana Informatika menyediakan layanan ini sebagai bagian dari dukungan operasional bagi bank dan lembaga keuangan, bersama layanan pemeliharaan mesin, pemrosesan uang, dan distribusi uang tunai. Dengan layanan yang saling terhubung, kebutuhan operasional ATM dapat ditangani secara terpadu.',
                'gambar' => 'images/atm.jpg',
                'status' => 'Publish',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Peran First dan Second Level Maintenance dalam Menjaga Perangkat ATM',
                'slug' => 'peran-first-dan-second-level-maintenance',
                'ringkasan' => 'Pemeliharaan berjenjang membantu perangkat ATM tetap beroperasi dan memastikan gangguan teknis dapat ditangani sesuai tingkat kerumitannya.',
                'isi' => 'Mesin ATM terdiri dari banyak komponen yang bekerja bersamaan, seperti pembaca kartu, keypad, printer struk, dispenser uang, dan perangkat lunak. Karena dipakai berulang kali setiap hari, perangkat ini perlu dirawat secara rutin agar tetap andal.

Pemeliharaan mesin ATM biasanya dibagi menjadi beberapa tingkat. Pembagian ini membuat penanganan gangguan lebih cepat dan tepat sasaran, karena masalah ringan tidak perlu menunggu teknisi tingkat lanjut.

First Level Maintenance (FLM) adalah lapis pertama. Petugas melakukan pemeriksaan dan perawatan rutin, misalnya membersihkan perangkat, memeriksa kondisi komponen yang mudah aus, mengganti kertas struk, dan memastikan mesin berfungsi normal. Penanganan gangguan sederhana, seperti kartu tersangkut atau uang tersangkut di jalur, juga termasuk di tahap ini.

Second Level Maintenance (SLM) adalah lapis kedua. Tahap ini menangani gangguan yang lebih kompleks dan tidak dapat diselesaikan di lapis pertama. Contohnya perbaikan modul, penggantian komponen, dan penanganan masalah teknis yang membutuhkan keahlian lebih mendalam.

Dengan sistem berjenjang, waktu henti mesin dapat ditekan. Gangguan kecil diselesaikan langsung di lokasi, sedangkan gangguan besar segera diteruskan ke tim yang tepat. Hal ini membuat layanan ATM kembali normal lebih cepat dan nasabah tidak terlalu lama terdampak.

Pemeliharaan rutin juga bersifat pencegahan. Komponen yang mulai menurun kinerjanya dapat diketahui lebih awal sebelum benar-benar rusak. Cara ini umumnya lebih hemat dibanding menunggu mesin mati total, karena kerusakan besar dapat dicegah.

Pencatatan setiap kunjungan dan perbaikan menjadi bagian penting lainnya. Riwayat perawatan membantu mengenali mesin yang sering bermasalah, sehingga dapat dicari penyebabnya dan ditangani lebih menyeluruh.

PT Swadharma Sarana Informatika menyediakan layanan pemeliharaan ATM ini sebagai bagian dari dukungan operasional perbankan, agar perangkat tetap siap melayani nasabah.',
                'gambar' => 'images/flm.jpg',
                'status' => 'Publish',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Cash In Transit: Distribusi Uang Tunai yang Aman dan Terencana',
                'slug' => 'cash-in-transit-distribusi-uang-tunai-yang-aman',
                'ringkasan' => 'Pengangkutan uang tunai antar lokasi memerlukan prosedur pengamanan yang ketat, mulai dari perencanaan rute hingga serah terima yang tercatat.',
                'isi' => 'Uang tunai tetap menjadi bagian penting dari sistem pembayaran. Agar uang sampai dari satu tempat ke tempat lain dengan aman, diperlukan layanan khusus yang dikenal sebagai Cash In Transit (CIT).

CIT adalah layanan pengangkutan uang tunai dan benda berharga antar lokasi, misalnya dari kantor cabang ke vault, dari vault ke titik pengisian ATM, atau dari pusat pengolahan ke kantor bank. Karena nilainya besar dan risikonya tinggi, setiap tahap perjalanan harus direncanakan dengan cermat.

Perencanaan dimulai dari pemilihan rute dan waktu pengangkutan. Rute yang sama dan jadwal yang mudah ditebak dapat meningkatkan risiko, sehingga pengaturannya perlu dipertimbangkan dengan matang. Kondisi lalu lintas dan lokasi tujuan juga ikut diperhitungkan.

Dari sisi pelaksanaan, pengangkutan dilakukan dengan kendaraan dan petugas yang sesuai prosedur. Petugas dibekali pelatihan mengenai penanganan uang, kewaspadaan di jalan, dan langkah yang diambil apabila terjadi keadaan darurat.

Serah terima uang menjadi titik yang paling penting. Setiap penyerahan dicatat dan diverifikasi oleh pihak pengirim dan penerima. Pencatatan ini membuat jumlah uang yang berpindah dapat dipertanggungjawabkan dan memudahkan penelusuran jika ada selisih.

Layanan CIT tidak berdiri sendiri. Ia menjadi bagian dari rangkaian pengelolaan uang tunai bersama layanan pemrosesan uang, penyimpanan di vault, dan pengisian ATM. Uang diambil dari bank, diproses dan dihitung, disimpan, lalu didistribusikan kembali sesuai kebutuhan.

Bagi bank, memakai layanan CIT dari penyedia yang berpengalaman membantu mengurangi beban operasional dan risiko. Bank dapat berfokus pada layanan kepada nasabah, sementara urusan logistik uang tunai ditangani pihak yang memahami prosedurnya.

PT Swadharma Sarana Informatika menyediakan layanan ini sebagai bagian dari dukungan pengelolaan uang tunai bagi bank dan lembaga keuangan.',
                'gambar' => 'images/cit.jpg',
                'status' => 'Publish',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Draft: Rencana Konten Berita Bulan Depan',
                'slug' => 'draft-rencana-konten-berita-bulan-depan',
                'ringkasan' => 'Contoh artikel berstatus Draft yang tidak tampil di website publik, dibuat untuk memperlihatkan fitur status pada pengelolaan artikel.',
                'isi' => 'Artikel ini adalah contoh data berstatus Draft. Artikel dengan status Draft hanya terlihat di halaman admin dan tidak akan muncul di halaman Berita pada website publik.

Fitur status berguna ketika penulis masih menyusun artikel dan belum ingin mempublikasikannya. Setelah isi selesai ditulis dan diperiksa, status dapat diubah menjadi Publish agar artikel tampil di website.

Contoh rencana topik yang dapat disiapkan sebagai draft: ringkasan layanan perusahaan, panduan singkat mengenai pengelolaan uang tunai, dan informasi kegiatan perusahaan.

Untuk mencobanya, buka menu Artikel / Berita di halaman admin, pilih tombol Ubah pada artikel ini, lalu ubah statusnya menjadi Publish. Setelah disimpan, artikel akan muncul di halaman Berita.',
                'gambar' => null,
                'status' => 'Draft',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
