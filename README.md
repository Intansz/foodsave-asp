# FoodSave (Tugas Akhir Arsitektur Sistem Perusahaan, P13-P16)

FoodSave adalah platform web penjualan makanan layak konsumsi berlebih (surplus) dari kafe, bakery, dan
UMKM kuliner. Mitra mengunggah produk surplus berdiskon, konsumen mencari dan memesan, lalu mengambil
makanan dan membayar langsung ke mitra. FoodSave memperoleh komisi 5% dari pesanan yang selesai, yang
ditagihkan bulanan kepada mitra.

Platform dirancang untuk semua wilayah. Mitra pertama berada di sekitar Universitas Jambi (Mendalo).
Desainnya mengikuti laporan P13 Kelompok 4 IP 4 (ERD, use case, dan matriks ketelusuran). Repository ini
terpisah dari repository produksi FoodSave PMW (foodsave.id).

## Status

MVP fitur lengkap, saat ini dalam tahap UAT (P15). Rilis v1.0.0 diberi tag setelah feature freeze.
Daftar perubahan: `CHANGELOG.md` (dibuat saat rilis).

## Fitur utama

- Beranda dan katalog publik: tamu dapat melihat dan mencari makanan tanpa login; memesan wajib masuk.
- Konsumen: pemesanan (stok dikurangi dalam transaksi) dan pelacakan status
  `dipesan -> disiapkan -> siap_diambil -> selesai` (atau `dibatalkan`).
- Mitra: daftar mandiri (menunggu verifikasi admin), kelola produk berfoto, proses pesanan, tagihan
  komisi bulanan beserta unggah bukti pembayaran.
- Admin: verifikasi mitra dan Settlement (verifikasi bukti pembayaran komisi).
- Komisi 5% dicatat di tabel `service_fees`; tarifnya dibaca dari `config/foodsave.php`.

## Teknologi

| Aspek | Pilihan |
|---|---|
| Framework | Laravel 12 (PHP 8.2+) |
| Pola | MVC (Model, View/Blade, Controller) dan `app/Services` untuk logika bisnis |
| Frontend | Blade, Tailwind CSS 3, Alpine.js (bawaan Breeze), Vite |
| Font | Inter (lokal lewat `@fontsource/inter`, tanpa CDN) |
| Autentikasi | Laravel Breeze (Blade) |
| Role | Tabel `roles` + kolom `role_id` pada `users`, dibatasi `RoleMiddleware` |
| Basis data | MySQL |
| Bahasa dan waktu | Bahasa Indonesia (`APP_LOCALE=id`), zona waktu WIB (`APP_TIMEZONE=Asia/Jakarta`) |
| Tes | PHPUnit dengan database MySQL terpisah (`foodsave_test`) |

## Prasyarat

- PHP 8.2 atau lebih baru (XAMPP)
- Composer
- Node.js dan npm
- MySQL (XAMPP)
- Git

## Instalasi

```bash
git clone https://github.com/Intansz/foodsave-asp.git
cd foodsave-asp
git checkout dev
composer install
npm install
```

> Setelah rilis v1.0.0, ganti `git checkout dev` dengan `git checkout main` (atau `git checkout v1.0.0`).

Buat berkas environment (di PowerShell):

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

Nyalakan **Apache** dan **MySQL** di XAMPP, lalu buat database kosong bernama `foodsave_asp`
(lewat phpMyAdmin, collation `utf8mb4_unicode_ci`). Pastikan `.env` berisi:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=foodsave_asp
DB_USERNAME=root
DB_PASSWORD=

APP_LOCALE=id
APP_TIMEZONE=Asia/Jakarta
```

Jalankan migrasi dan data awal (role, akun uji, dan data contoh), tautan penyimpanan foto, lalu bangun aset:

```bash
php artisan migrate:fresh --seed
Data contoh memakai waktu relatif terhadap saat seeding; jalankan ulang sebelum demo/UAT agar produk masih tersedia.
php artisan storage:link
npm run build
```

## Menjalankan

```bash
php artisan serve
```

Buka http://127.0.0.1:8000. Untuk pengembangan tampilan, jalankan `npm run dev` di terminal lain.
Untuk demo atau UAT, gunakan `npm run build` (bukan `npm run dev`).

Mengatur ulang data demo: `php artisan migrate:fresh --seed` (menghapus semua data lalu mengisi ulang).

## Menjalankan tes otomatis

Tes memakai database MySQL terpisah bernama `foodsave_test` (diatur di `phpunit.xml`), bukan `foodsave_asp`.
Setiap kali tes berjalan, isi `foodsave_test` dihapus dan dibuat ulang, jadi jangan menyimpan data apa pun di sana.
Host, port, dan password tetap dibaca dari `.env` masing-masing.

1. Buat database tes **sekali saja** (phpMyAdmin, tab SQL):

   ```sql
   CREATE DATABASE foodsave_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

2. Jalankan tes:

   ```bash
   php artisan config:clear
   php artisan test
   ```

`config:clear` memastikan tidak ada config tersimpan yang membuat tes memakai database lain. Sebagai pengaman,
`tests/TestCase.php` menghentikan tes jika database yang dipakai bukan `foodsave_test`.
Jangan menjalankan `php artisan config:cache` di laptop pengembangan.

## Akun uji

Akun ini hanya untuk pengembangan dan demo lokal. Jangan memakai kata sandi asli.

| Role | Email | Kata sandi | Halaman setelah login |
|---|---|---|---|
| Konsumen | konsumen@foodsave.test | FoodSaveUji2026 | `/` (beranda) |
| Mitra | mitra@foodsave.test | FoodSaveUji2026 | `/mitra` |
| Admin | admin@foodsave.test | FoodSaveUji2026 | `/admin` |

Akun dan data contoh lain ada di `database/seeders`. Membuka halaman role lain (misalnya konsumen membuka
`/admin`) menghasilkan galat 403.

## Struktur folder (ringkas)

| Folder | Fungsi |
|---|---|
| `app/Models` | Model Eloquent (User, Role, Product, Order, dst.) |
| `app/Http/Controllers` | Controller (termasuk autentikasi Breeze), dikelompokkan per role |
| `app/Http/Middleware` | `RoleMiddleware`, pembatas akses per role |
| `app/Services` | Logika bisnis (mis. pengamanan stok pada pemesanan) |
| `config/foodsave.php` | Pengaturan aplikasi (tarif komisi) |
| `resources/views` | Tampilan Blade, dikelompokkan per role |
| `resources/views/components` | Komponen tampilan yang dipakai ulang (`x-ui.*`, `x-product-card`, dst.) |
| `lang` | Terjemahan bahasa Indonesia (`id/` dan `id.json`) |
| `routes` | `web.php` dan `auth.php` |
| `database/migrations` | Skema tabel |
| `database/seeders` | Role, akun uji, dan data contoh |
| `docs` | Dokumentasi teknis (`ROUTES.md`: daftar route) |
| `tests` | Tes otomatis |
| `database/schema.sql` | DDL lengkap, data contoh, dan query verifikasi |
| `scripts/backup` | Skrip backup dan restore database (lihat `scripts/backup/README.md`) |

## Alur kerja Git

- `main`: versi stabil, tidak boleh commit langsung.
- `dev`: integrasi semua fitur.
- `feature/[nama-fitur]`: satu fitur satu branch, dibuat dari `dev`, digabung ke `dev` lewat pull request
  yang direview. Perbaikan bug memakai `fix/[nama]`.
- Pesan commit memakai awalan `feat:`, `fix:`, `docs:`, `test:`, atau `chore:`, dan menyebut nomor issue
  (`refs #nomor`).
- Setelah feature freeze, hanya pull request bertipe `fix:` yang diterima.

## Kendala yang sering muncul

| Pesan | Penyebab dan solusi |
|---|---|
| `SQLSTATE[HY000] [2002]` | MySQL belum menyala. Start MySQL di XAMPP. |
| `Unknown database 'foodsave_asp'` | Database belum dibuat di phpMyAdmin. |
| `Vite manifest not found` | Jalankan `npm run build` (atau `npm run dev`). |
| Perubahan `.env` tidak terbaca | Jalankan `php artisan config:clear`. |
| `Unknown database 'foodsave_test'` saat `php artisan test` | Database tes belum dibuat. Lihat bagian "Menjalankan tes otomatis". |
| `Tes dihentikan: database yang dipakai ...` | Config sedang di-cache. Jalankan `php artisan config:clear`, lalu ulangi tes. |
| Foto produk tidak tampil | Jalankan `php artisan storage:link` sekali. |
| Teks atau pesan galat masih bahasa Inggris | Pastikan `.env` berisi `APP_LOCALE=id`, lalu `php artisan config:clear`. |
| Jam pengambilan selisih 7 jam | Pastikan `.env` berisi `APP_TIMEZONE=Asia/Jakarta`, lalu `php artisan config:clear` dan seed ulang. |

## Keamanan

Berkas `.env` tidak boleh di-commit (sudah diabaikan oleh `.gitignore`). Simpan pengaturan contoh
hanya di `.env.example`, tanpa kata sandi asli.