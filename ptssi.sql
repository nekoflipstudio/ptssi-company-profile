-- ============================================================
-- Database  : ptssi (Company Profile PT Swadharma Sarana Informatika)
-- Framework : Laravel 10 | MySQL / MariaDB
-- Dibuat    : 2026-12-07
-- Login admin -> email: admin@ssilink.co.id | password: admin123
-- (password tersimpan sebagai hash bcrypt)
-- ============================================================

CREATE DATABASE IF NOT EXISTS `ptssi` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `ptssi`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `migrations`, `users`, `password_reset_tokens`, `failed_jobs`, `personal_access_tokens`, `layanans`, `artikels`, `galeris`, `profil_perusahaans`;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `layanans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_layanan` varchar(255) NOT NULL,
  `kategori` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `manfaat` text NOT NULL,
  `cakupan` varchar(255) NOT NULL,
  `target_pengguna` varchar(255) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `status_layanan` varchar(255) NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `artikels` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `ringkasan` varchar(300) NOT NULL,
  `isi` longtext NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Publish',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `artikels_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `galeris` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text,
  `gambar` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `profil_perusahaans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) NOT NULL,
  `konten` text NOT NULL,
  `urutan` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`migration`,`batch`) VALUES
('2014_10_12_000000_create_users_table',1),
('2014_10_12_100000_create_password_reset_tokens_table',1),
('2019_08_19_000000_create_failed_jobs_table',1),
('2019_12_14_000001_create_personal_access_tokens_table',1),
('2026_10_14_043344_create_layanans_table',1),
('2026_11_01_000001_create_artikels_table',1),
('2026_11_01_000002_create_galeris_table',1),
('2026_11_01_000003_create_profil_perusahaans_table',1);

INSERT INTO `users` (`name`,`email`,`password`,`created_at`,`updated_at`) VALUES
('Administrator','admin@ssilink.co.id','$2y$10$7i1J2.qhPkkH1rA9KQ7MkeOVjalTsEgRQlbfTg5F491N4hdbmtEGu','2026-11-01 08:00:00','2026-11-01 08:00:00');

INSERT INTO `layanans` (`nama_layanan`,`kategori`,`deskripsi`,`manfaat`,`cakupan`,`target_pengguna`,`gambar`,`status_layanan`,`created_at`,`updated_at`) VALUES
('Cash Replenishment','Perbankan','Layanan pengisian uang tunai pada mesin ATM.','Menjaga ketersediaan uang tunai bagi nasabah.','Pengisian dan pemeriksaan uang ATM','Bank dan lembaga keuangan','images/atm.jpg','Aktif','2026-11-01 08:00:00','2026-11-01 08:00:00'),
('First Level Maintenance','Pemeliharaan','Pemeliharaan awal perangkat ATM.','Menjaga perangkat tetap beroperasi.','Pemeriksaan dan perawatan rutin','Bank dan perusahaan','images/flm.jpg','Aktif','2026-11-01 08:00:00','2026-11-01 08:00:00'),
('Second Level Maintenance','Pemeliharaan','Penanganan gangguan teknis tingkat lanjut.','Mempercepat penyelesaian gangguan perangkat.','Perbaikan dan penggantian komponen','Bank dan lembaga keuangan','images/slm.jpg','Aktif','2026-11-01 08:00:00','2026-11-01 08:00:00'),
('Cash In Transit','Keamanan','Layanan pengangkutan uang tunai secara aman.','Mendukung distribusi uang tunai yang aman.','Pengangkutan uang antar lokasi','Bank dan perusahaan keuangan','images/cit.jpg','Aktif','2026-11-01 08:00:00','2026-11-01 08:00:00'),
('Cash Processing','Perbankan','Pengolahan dan pemeriksaan uang tunai.','Membantu memastikan uang diproses dengan tepat.','Penghitungan dan penyortiran uang','Bank dan lembaga keuangan','images/cash.jpg','Aktif','2026-11-01 08:00:00','2026-11-01 08:00:00'),
('Cash Vaulting','Keamanan','Penyimpanan uang tunai dengan sistem pengamanan.','Mendukung keamanan penyimpanan uang.','Penyimpanan dan pengelolaan uang','Bank dan lembaga keuangan','images/vaulting.jpg','Aktif','2026-11-01 08:00:00','2026-11-01 08:00:00'),
('ATM Managed Service','Teknologi','Pengelolaan operasional mesin ATM.','Mendukung kelancaran operasional ATM.','Pengelolaan dan pemantauan ATM','Bank','images/managed.jpg','Aktif','2026-11-01 08:00:00','2026-11-01 08:00:00'),
('ATM Monitoring','Teknologi','Pemantauan kondisi dan ketersediaan mesin ATM.','Membantu mendeteksi gangguan lebih cepat.','Pemantauan status dan gangguan ATM','Bank dan penyedia ATM','images/monitoring.jpg','Aktif','2026-11-01 08:00:00','2026-11-01 08:00:00'),
('ATM Installation','Teknologi','Pemasangan dan penyiapan perangkat ATM.','Mendukung perluasan jaringan layanan perbankan.','Instalasi dan konfigurasi perangkat','Bank','images/installation.jpg','Aktif','2026-11-01 08:00:00','2026-11-01 08:00:00'),
('IT Support','Teknologi','Dukungan teknis untuk perangkat dan sistem IT.','Membantu menjaga kelancaran sistem teknologi.','Dukungan perangkat dan sistem IT','Perusahaan dan lembaga keuangan','images/support.jpg','Aktif','2026-11-01 08:00:00','2026-11-01 08:00:00');

INSERT INTO `profil_perusahaans` (`judul`,`konten`,`urutan`,`created_at`,`updated_at`) VALUES
('Tentang Kami','PT Swadharma Sarana Informatika (SSI) merupakan perusahaan yang bergerak di bidang Penyelenggara Jasa Pengolahan Uang Rupiah (PJPUR). SSI menyediakan layanan pengelolaan uang tunai, pemrosesan dan penyimpanan uang Rupiah, serta layanan pengisian dan pemeliharaan mesin ATM, CDM, dan CRM.\n\nSSI didirikan pada 15 Mei 1996. Pada awalnya, perusahaan berfokus pada layanan perawatan mesin ATM Bank BNI di wilayah Jabodetabek. Seiring perkembangannya, SSI memperluas layanan ke bidang cash management dan pengolahan uang Rupiah.',1,'2026-11-01 08:00:00','2026-11-01 08:00:00'),
('Visi','Menjadi layanan terkemuka penyedia solusi teknologi dan jasa pengelolaan ATM serta fasilitas pendukung yang mengutamakan kepuasan pelanggan.',2,'2026-11-01 08:00:00','2026-11-01 08:00:00'),
('Misi','Menyediakan dan mendukung jasa layanan IT dan cash handling secara profesional dengan tenaga terampil untuk memberikan solusi berkualitas kepada pelanggan.',3,'2026-11-01 08:00:00','2026-11-01 08:00:00'),
('Bidang Usaha','Pengelolaan uang Rupiah, pengisian uang ATM, pemeliharaan mesin ATM, pemrosesan uang tunai, dan layanan pendukung operasional perbankan.',4,'2026-11-01 08:00:00','2026-11-01 08:00:00'),
('Sejarah 1996','15 Mei 1996: PT Swadharma Sarana Informatika didirikan dan memulai layanan perawatan mesin ATM Bank BNI di wilayah Jabodetabek.',5,'2026-11-01 08:00:00','2026-11-01 08:00:00'),
('Sejarah 2016','2016: SSI memperoleh izin dari Bank Indonesia untuk menyelenggarakan jasa pengolahan uang Rupiah.',6,'2026-11-01 08:00:00','2026-11-01 08:00:00');

INSERT INTO `artikels` (`judul`,`slug`,`ringkasan`,`isi`,`gambar`,`status`,`created_at`,`updated_at`) VALUES
('Pentingnya Layanan Cash Replenishment untuk Ketersediaan Uang di ATM','pentingnya-layanan-cash-replenishment','Pengisian uang tunai yang terjadwal membantu menjaga ketersediaan uang bagi nasabah di mesin ATM, sekaligus mengurangi risiko gangguan layanan.','Mesin ATM adalah salah satu titik layanan perbankan yang paling sering dipakai masyarakat. Nasabah bisa menarik uang tunai kapan saja tanpa harus datang ke kantor cabang. Agar kenyamanan ini terjaga, ketersediaan uang di dalam mesin harus selalu diperhatikan.\n\nLayanan Cash Replenishment adalah proses pengisian uang tunai ke mesin ATM secara terjadwal. Prosesnya tidak sekadar memasukkan uang. Ada perencanaan kebutuhan kas, pengaturan jadwal kunjungan, pengisian kaset uang, rekonsiliasi jumlah uang, hingga pencatatan hasil pengisian.\n\nPerencanaan yang baik dimulai dari pola penggunaan ATM. Lokasi di pusat perbelanjaan, perkantoran, atau area wisata punya pola penarikan yang berbeda. Pada akhir pekan, tanggal gajian, atau musim libur, kebutuhan uang tunai biasanya meningkat. Dengan membaca pola ini, jadwal dan jumlah pengisian dapat disesuaikan agar mesin tidak kehabisan uang.\n\nSelain ketersediaan, keamanan menjadi perhatian utama. Pengisian dilakukan oleh petugas terlatih dengan prosedur yang ketat, mulai dari pengambilan uang, pengangkutan, sampai uang masuk ke dalam mesin. Setiap tahap tercatat sehingga dapat ditelusuri apabila diperlukan.\n\nPengisian yang tepat waktu juga membantu menurunkan keluhan nasabah. ATM yang sering kosong membuat nasabah berpindah ke mesin lain dan menurunkan kepercayaan terhadap layanan bank. Sebaliknya, mesin yang selalu siap digunakan memberi kesan layanan yang andal.\n\nDari sisi operasional, bank dan lembaga keuangan mendapat manfaat dari pengelolaan kas yang lebih efisien. Uang tidak menumpuk di satu mesin tanpa terpakai, dan tidak pula kekurangan di mesin lain yang ramai. Kondisi ini membantu pengaturan likuiditas tunai secara keseluruhan.\n\nPT Swadharma Sarana Informatika menyediakan layanan ini sebagai bagian dari dukungan operasional bagi bank dan lembaga keuangan, bersama layanan pemeliharaan mesin, pemrosesan uang, dan distribusi uang tunai. Dengan layanan yang saling terhubung, kebutuhan operasional ATM dapat ditangani secara terpadu.','images/atm.jpg','Publish','2026-11-01 08:00:00','2026-11-01 08:00:00'),
('Peran First dan Second Level Maintenance dalam Menjaga Perangkat ATM','peran-first-dan-second-level-maintenance','Pemeliharaan berjenjang membantu perangkat ATM tetap beroperasi dan memastikan gangguan teknis dapat ditangani sesuai tingkat kerumitannya.','Mesin ATM terdiri dari banyak komponen yang bekerja bersamaan, seperti pembaca kartu, keypad, printer struk, dispenser uang, dan perangkat lunak. Karena dipakai berulang kali setiap hari, perangkat ini perlu dirawat secara rutin agar tetap andal.\n\nPemeliharaan mesin ATM biasanya dibagi menjadi beberapa tingkat. Pembagian ini membuat penanganan gangguan lebih cepat dan tepat sasaran, karena masalah ringan tidak perlu menunggu teknisi tingkat lanjut.\n\nFirst Level Maintenance (FLM) adalah lapis pertama. Petugas melakukan pemeriksaan dan perawatan rutin, misalnya membersihkan perangkat, memeriksa kondisi komponen yang mudah aus, mengganti kertas struk, dan memastikan mesin berfungsi normal. Penanganan gangguan sederhana, seperti kartu tersangkut atau uang tersangkut di jalur, juga termasuk di tahap ini.\n\nSecond Level Maintenance (SLM) adalah lapis kedua. Tahap ini menangani gangguan yang lebih kompleks dan tidak dapat diselesaikan di lapis pertama. Contohnya perbaikan modul, penggantian komponen, dan penanganan masalah teknis yang membutuhkan keahlian lebih mendalam.\n\nDengan sistem berjenjang, waktu henti mesin dapat ditekan. Gangguan kecil diselesaikan langsung di lokasi, sedangkan gangguan besar segera diteruskan ke tim yang tepat. Hal ini membuat layanan ATM kembali normal lebih cepat dan nasabah tidak terlalu lama terdampak.\n\nPemeliharaan rutin juga bersifat pencegahan. Komponen yang mulai menurun kinerjanya dapat diketahui lebih awal sebelum benar-benar rusak. Cara ini umumnya lebih hemat dibanding menunggu mesin mati total, karena kerusakan besar dapat dicegah.\n\nPencatatan setiap kunjungan dan perbaikan menjadi bagian penting lainnya. Riwayat perawatan membantu mengenali mesin yang sering bermasalah, sehingga dapat dicari penyebabnya dan ditangani lebih menyeluruh.\n\nPT Swadharma Sarana Informatika menyediakan layanan pemeliharaan ATM ini sebagai bagian dari dukungan operasional perbankan, agar perangkat tetap siap melayani nasabah.','images/flm.jpg','Publish','2026-11-01 08:00:00','2026-11-01 08:00:00'),
('Cash In Transit: Distribusi Uang Tunai yang Aman dan Terencana','cash-in-transit-distribusi-uang-tunai-yang-aman','Pengangkutan uang tunai antar lokasi memerlukan prosedur pengamanan yang ketat, mulai dari perencanaan rute hingga serah terima yang tercatat.','Uang tunai tetap menjadi bagian penting dari sistem pembayaran. Agar uang sampai dari satu tempat ke tempat lain dengan aman, diperlukan layanan khusus yang dikenal sebagai Cash In Transit (CIT).\n\nCIT adalah layanan pengangkutan uang tunai dan benda berharga antar lokasi, misalnya dari kantor cabang ke vault, dari vault ke titik pengisian ATM, atau dari pusat pengolahan ke kantor bank. Karena nilainya besar dan risikonya tinggi, setiap tahap perjalanan harus direncanakan dengan cermat.\n\nPerencanaan dimulai dari pemilihan rute dan waktu pengangkutan. Rute yang sama dan jadwal yang mudah ditebak dapat meningkatkan risiko, sehingga pengaturannya perlu dipertimbangkan dengan matang. Kondisi lalu lintas dan lokasi tujuan juga ikut diperhitungkan.\n\nDari sisi pelaksanaan, pengangkutan dilakukan dengan kendaraan dan petugas yang sesuai prosedur. Petugas dibekali pelatihan mengenai penanganan uang, kewaspadaan di jalan, dan langkah yang diambil apabila terjadi keadaan darurat.\n\nSerah terima uang menjadi titik yang paling penting. Setiap penyerahan dicatat dan diverifikasi oleh pihak pengirim dan penerima. Pencatatan ini membuat jumlah uang yang berpindah dapat dipertanggungjawabkan dan memudahkan penelusuran jika ada selisih.\n\nLayanan CIT tidak berdiri sendiri. Ia menjadi bagian dari rangkaian pengelolaan uang tunai bersama layanan pemrosesan uang, penyimpanan di vault, dan pengisian ATM. Uang diambil dari bank, diproses dan dihitung, disimpan, lalu didistribusikan kembali sesuai kebutuhan.\n\nBagi bank, memakai layanan CIT dari penyedia yang berpengalaman membantu mengurangi beban operasional dan risiko. Bank dapat berfokus pada layanan kepada nasabah, sementara urusan logistik uang tunai ditangani pihak yang memahami prosedurnya.\n\nPT Swadharma Sarana Informatika menyediakan layanan ini sebagai bagian dari dukungan pengelolaan uang tunai bagi bank dan lembaga keuangan.','images/cit.jpg','Publish','2026-11-01 08:00:00','2026-11-01 08:00:00'),
('Draft: Rencana Konten Berita Bulan Depan','draft-rencana-konten-berita-bulan-depan','Contoh artikel berstatus Draft yang tidak tampil di website publik, dibuat untuk memperlihatkan fitur status pada pengelolaan artikel.','Artikel ini adalah contoh data berstatus Draft. Artikel dengan status Draft hanya terlihat di halaman admin dan tidak akan muncul di halaman Berita pada website publik.\n\nFitur status berguna ketika penulis masih menyusun artikel dan belum ingin mempublikasikannya. Setelah isi selesai ditulis dan diperiksa, status dapat diubah menjadi Publish agar artikel tampil di website.\n\nContoh rencana topik yang dapat disiapkan sebagai draft: ringkasan layanan perusahaan, panduan singkat mengenai pengelolaan uang tunai, dan informasi kegiatan perusahaan.\n\nUntuk mencobanya, buka menu Artikel / Berita di halaman admin, pilih tombol Ubah pada artikel ini, lalu ubah statusnya menjadi Publish. Setelah disimpan, artikel akan muncul di halaman Berita.',NULL,'Draft','2026-11-01 08:00:00','2026-11-01 08:00:00');

INSERT INTO `galeris` (`judul`,`deskripsi`,`gambar`,`created_at`,`updated_at`) VALUES
('ATM Maintenance','Dokumentasi layanan pemeliharaan mesin ATM.','images/flm.jpg','2026-11-01 08:00:00','2026-11-01 08:00:00'),
('Cash Processing','Pemrosesan dan penghitungan uang tunai.','images/cash.jpg','2026-11-01 08:00:00','2026-11-01 08:00:00'),
('Cash Vaulting','Penyimpanan uang tunai dengan sistem pengamanan.','images/vaulting.jpg','2026-11-01 08:00:00','2026-11-01 08:00:00'),
('ATM Monitoring','Pemantauan kondisi dan ketersediaan mesin ATM.','images/monitoring.jpg','2026-11-01 08:00:00','2026-11-01 08:00:00');

SET FOREIGN_KEY_CHECKS = 1;
