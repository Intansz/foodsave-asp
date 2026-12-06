# Daftar Route FoodSave

Sumber: `routes/web.php` dan `routes/auth.php` (branch `dev`).
Semua route selain beranda dan katalog, `/register`, `/daftar-mitra`, `/login`, dan reset kata sandi memerlukan login.
Cek ulang dengan `php artisan route:list --except-vendor`.

## Umum dan autentikasi

| Method | URL | Nama route | Peran | Fungsi |
| GET | `/` | `home` | Publik | Beranda dengan 6 produk tersedia terbaru |
| GET | `/` | - | Publik | Halaman beranda |
| GET, POST | `/register` | `register` | Tamu | Pendaftaran konsumen (nama, email, telepon, kata sandi) |
| GET, POST | `/daftar-mitra` | `register.mitra` | Tamu | Pendaftaran mandiri mitra, status awal menunggu verifikasi |
| GET, POST | `/login` | `login` | Tamu | Masuk |
| POST | `/logout` | `logout` | Login | Keluar |
| GET, POST | `/forgot-password`, `/reset-password` | `password.*` | Tamu | Reset kata sandi (Breeze) |
| GET | `/dashboard` | `dashboard` | Login | Mengarahkan ke `/admin`, `/mitra`, atau `/konsumen` sesuai role |
| GET, PATCH, DELETE | `/profile` | `profile.*` | Login | Lihat, ubah, dan hapus profil |
| PUT | `/password` | `password.update` | Login | Ganti kata sandi (Breeze) |
| GET, POST | `/verify-email`, `/confirm-password` | `verification.*`, `password.confirm` | Login | Verifikasi email dan konfirmasi kata sandi (Breeze) |

## Katalog (publik, tanpa login)

| Method | URL | Nama route | Fungsi |
|---|---|---|---|
| GET | `/jelajahi` | `catalog.index` | Katalog dengan filter `q`, kategori, kota, provinsi, harga min dan maks |
| GET | `/produk/{product}` | `catalog.show` | Detail produk yang masih tersedia |

## Konsumen (`role:konsumen`)

| Method | URL | Nama route | Fungsi |
|---|---|---|---|
| GET | `/konsumen` | `konsumen.dashboard` | Dashboard konsumen |
| POST | `/konsumen/produk/{product}/pesan` | `konsumen.orders.store` | Membuat pesanan, stok dikurangi dalam transaksi |
| GET | `/konsumen/pesanan` | `konsumen.orders.index` | Daftar pesanan milik konsumen |
| GET | `/konsumen/pesanan/{order}` | `konsumen.orders.show` | Detail pesanan dan lokasi pengambilan |

## Mitra (`role:mitra`)

| Method | URL | Nama route | Fungsi |
|---|---|---|---|
| GET | `/mitra` | `mitra.dashboard` | Dashboard ringkasan produk, pesanan, komisi |
| GET | `/mitra/products` | `mitra.products.index` | Daftar produk milik sendiri |
| GET, POST | `/mitra/products/create`, `/mitra/products` | `mitra.products.create`, `.store` | Tambah produk |
| GET, PUT, PATCH | `/mitra/products/{product}/edit`, `/mitra/products/{product}` | `mitra.products.edit`, `.update` | Ubah produk |
| DELETE | `/mitra/products/{product}` | `mitra.products.destroy` | Hapus atau nonaktifkan produk |
| GET | `/mitra/orders` | `mitra.orders.index` | Pesanan masuk |
| GET | `/mitra/orders/{order}` | `mitra.orders.show` | Detail pesanan milik mitra |
| PATCH | `/mitra/orders/{order}` | `mitra.orders.update` | Ubah status pesanan, saat selesai dibuat `service_fees` 5% |

Catatan: produk atau pesanan milik mitra lain dijawab 404, dan peran yang salah dijawab 403.

## Admin (`role:admin`)

| Method | URL | Nama route | Fungsi |
|---|---|---|---|
| GET | `/admin` | `admin.dashboard` | Dashboard ringkasan mitra dan komisi |
| GET | `/admin/merchants` | `admin.merchants.index` | Daftar mitra dan status verifikasi |
| GET | `/admin/merchants/{merchant}` | `admin.merchants.show` | Detail mitra |
| PATCH | `/admin/merchants/{merchant}` | `admin.merchants.update` | Setujui, tolak, atau nonaktifkan mitra, dicatat di `activity_logs` |