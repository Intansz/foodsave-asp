# Backup dan Restore Database FoodSave

Skrip PowerShell untuk XAMPP (Windows) sesuai rancangan Subbab 8.8 laporan:
`mysqldump --single-transaction`, berkas berstempel waktu, disimpan 7 salinan terakhir,
kredensial dibaca dari berkas konfigurasi.

| Berkas | Fungsi |
|---|---|
| `backup.ps1` | Backup `foodsave_asp` ke `C:\xampp\foodsave-backups\foodsave_asp_<tanggal>_<jam>.sql.gz` |
| `restore.ps1` | Memulihkan backup ke database **terpisah** (default `foodsave_restore`) dan menampilkan jumlah baris per tabel |
| `my.cnf.example` | Contoh berkas kredensial (salin menjadi `my.cnf`) |

## 1. Persiapan (sekali saja)

```powershell
Copy-Item scripts\backup\my.cnf.example scripts\backup\my.cnf
```

Buka `scripts\backup\my.cnf`, sesuaikan `port` (mis. `3307`) dan `password` dengan MySQL XAMPP Anda.
Berkas `my.cnf` diabaikan Git, jadi kredensial tidak ikut ter-commit.

Folder backup default ada di **luar** `htdocs` (`C:\xampp\foodsave-backups`). Jangan menyimpan backup di
dalam `htdocs`, karena Apache XAMPP bisa menyajikannya lewat browser, padahal isinya hash password dan nomor HP.

## 2. Menjalankan backup

MySQL di XAMPP harus menyala.

```powershell
powershell -NoProfile -File scripts\backup\backup.ps1
```

Hasil yang diharapkan:

```
2026-11-30 23:00:01  MULAI backup foodsave_asp -> C:\xampp\foodsave-backups\foodsave_asp_2026-11-30_230001.sql.gz
2026-11-30 23:00:03  SELESAI foodsave_asp_2026-11-30_230001.sql.gz (45.2 KB, 1.8 detik)
```

Riwayat setiap eksekusi dicatat di `C:\xampp\foodsave-backups\backup.log`.

Opsi: `-BackupDir D:\folder-lain`, `-Keep 14`, `-Database nama_db`, `-MysqlBin C:\xampp\mysql\bin`.

Skrip menolak hasil dump yang tidak lengkap (penanda `-- Dump completed` tidak ada) dan keluar dengan exit code 1
jika gagal, sehingga kegagalan terlihat di Task Scheduler.

## 3. Menjadwalkan backup harian (Task Scheduler)

Jalankan sekali di PowerShell (sesuaikan path proyek dan jam):

```powershell
schtasks /Create /TN "FoodSave Backup Harian" /SC DAILY /ST 23:00 /TR "powershell -NoProfile -File C:\xampp\htdocs\foodsave-asp\scripts\backup\backup.ps1"
```

- Cek: `schtasks /Query /TN "FoodSave Backup Harian"`
- Jalankan sekarang untuk uji: `schtasks /Run /TN "FoodSave Backup Harian"`
- Hapus jadwal: `schtasks /Delete /TN "FoodSave Backup Harian" /F`

Jadwal hanya berjalan jika laptop menyala dan MySQL XAMPP aktif pada jam tersebut. Di server staging/produksi,
jadwal backup diatur oleh Network/DevOps.

## 4. Uji restore (bukti P15)

```powershell
powershell -NoProfile -File scripts\backup\restore.ps1
```

- Memulihkan backup **terbaru** ke database baru `foodsave_restore`. Database aplikasi `foodsave_asp` tidak disentuh.
- Jika `foodsave_restore` sudah ada, tambahkan `-Recreate` untuk menghapus dan membuatnya ulang.
- Memilih berkas tertentu: `-BackupFile C:\xampp\foodsave-backups\foodsave_asp_2026-11-30_230001.sql.gz`
- Di akhir, skrip menampilkan durasi restore dan jumlah baris setiap tabel dan view. Bandingkan dengan
  `foodsave_asp` (mis. users 51, orders 45, activity_logs 208 pada data dummy).

Skrip menolak memulihkan ke `foodsave_asp` kecuali diberi `-AllowLiveDatabase`, supaya database yang sedang
dipakai tidak tertimpa tanpa sengaja.

## 5. Simulasi insiden P15 (pulihkan dalam 15 menit)

Skenario panduan: *database staging dianggap hilang, pulihkan dari backup ke database baru dalam 15 menit
(dilakukan pada salinan).*

1. Catat jam mulai.
2. Pastikan ada backup terbaru (`backup.ps1`, atau ambil berkas dari jadwal harian).
3. Jalankan `restore.ps1 -TargetDatabase foodsave_insiden`.
4. Ubah `.env` sementara ke `DB_DATABASE=foodsave_insiden`, jalankan `php artisan config:clear`, lalu login dan
   buka katalog untuk membuktikan aplikasi berjalan dari database hasil restore.
5. Catat jam selesai dan durasinya (target < 15 menit). Kembalikan `.env` ke `foodsave_asp`.
6. Simpan tangkapan layar keluaran `restore.ps1` dan aplikasi yang berjalan sebagai bukti di `07_Evidence`.
