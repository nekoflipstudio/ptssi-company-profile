# Company Profile + Backend Admin — PT Swadharma Sarana Informatika

Project Laravel 10 (lanjutan tugas sebelum UTS) yang ditambah fitur **Backend / Halaman Administrator**.

## Fitur (sesuai ketentuan tugas)

| Ketentuan | Implementasi |
|---|---|
| Authentication manual | `AuthController` — login/logout, **Session Laravel**, password **Hash (bcrypt)**, tanpa Breeze/UI/Jetstream/Fortify |
| Proteksi halaman admin | Middleware `AdminAuth` (alias `admin`) + `AdminGuest` (alias `admin.guest`) |
| CRUD | Artikel/Berita, Profil Perusahaan, Layanan (Produk/Layanan), Galeri |
| Report PDF | Report Layanan & Report Artikel, export PDF dengan **DomPDF** (`barryvdh/laravel-dompdf`) + filter |
| Dashboard admin | Ringkasan jumlah data + menu pengelolaan sistem |
| Validasi form | Semua form memakai `$request->validate()` + pesan Bahasa Indonesia |
| Upload gambar | Artikel, Layanan, Galeri (disimpan ke `storage/app/public`) |

## Cara menjalankan (lokal)

```bash
composer install
composer require barryvdh/laravel-dompdf:^2.2     # wajib, untuk export PDF
cp .env.example .env                             # lalu atur DB_* bila perlu
php artisan key:generate
```

**Database — pilih salah satu:**

1. Import file `ptssi.sql` lewat phpMyAdmin (database `ptssi`, sudah berisi data contoh + akun admin), **atau**
2. Buat database kosong `ptssi`, lalu:
   ```bash
   php artisan migrate --seed
   ```

Lalu:

```bash
php artisan storage:link      # agar gambar hasil upload bisa tampil
php artisan serve
```

- Website publik : http://localhost:8000
- Login admin    : http://localhost:8000/login

**Akun admin (seeder / SQL):**

| Email | Password |
|---|---|
| `admin@ssilink.co.id` | `admin123` |

## Alur demo video (sesuai daftar minimal tugas)

1. **Login** → `/login`
2. **Dashboard** → tampilkan ringkasan jumlah data & menu
3. **Tambah data** → mis. Artikel → *Tambah Artikel*
4. **Upload gambar** → pilih gambar pada form Artikel/Layanan/Galeri
5. **Ubah data** → tombol *Ubah*
6. **Hapus data** → tombol *Hapus* (ada konfirmasi)
7. *(tunjukkan juga validasi: kirim form kosong)*
8. **Cetak Report PDF** → menu *Report Layanan* → *Cetak / Export PDF*
9. **Logout** → tombol *Logout* di sidebar

## Deploy ke Wasmer (bonus)

1. Pastikan `composer.json` **dan `composer.lock`** (yang sudah memuat dompdf) ikut di-commit.
2. Push ke GitHub (repository **Public**).
3. Buka <https://wasmer.io> → *Create App* → pilih repository GitHub → Wasmer otomatis mendeteksi Laravel.
4. Atur environment/secret: `APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, serta kredensial database (`DB_*`). Import `ptssi.sql` ke database tersebut.

> Catatan: penyimpanan file upload pada hosting serverless bisa tidak permanen. Gambar bawaan di `public/images` tetap aman.

## Struktur penting

```
app/Http/Controllers/AuthController.php        login & logout manual
app/Http/Controllers/Admin/*                   CRUD, dashboard, laporan
app/Http/Middleware/AdminAuth.php              proteksi halaman admin
app/Traits/ImageUpload.php                     upload & hapus gambar
resources/views/admin/*                        tampilan admin
resources/views/admin/laporan/pdf_*.blade.php  template PDF
database/migrations, database/seeders          struktur & data awal
ptssi.sql                                      dump database
```
