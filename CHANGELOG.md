# Changelog

Semua perubahan penting pada FoodSave dicatat di berkas ini.

## [1.0.0] - 2026-11-30

Rilis MVP pertama.

### Ditambahkan

- P13: kerangka Laravel 12, login dan role (Breeze, RoleMiddleware), skema basis data dan data contoh (#1, #3)
- P14: pengelolaan produk mitra (#30), katalog dan pemesanan dengan stok aman (#29), pencarian dan filter katalog (#35, #55), pesanan masuk mitra (#36, #53), verifikasi mitra dan log aktivitas admin (#39, #42), pendaftaran mandiri mitra (#48), nomor telepon (#44, #46), dashboard ringkasan (#50), biaya layanan 5% dan rekap komisi (#57, #40), skrip backup dan restore (#51), dokumentasi route (#60)
- P15: antarmuka baru mengikuti Figma menggantikan tampilan Breeze (#63, #67, #71, #73, #77, #82, #84, #90)
- P15: katalog terbuka untuk tamu (#65)
- P15: status pesanan siap_diambil dan stepper empat langkah (#78, #80)
- P15: tagihan service fee bulanan bagi mitra dengan unggah bukti transfer (#58, #86)
- P15: settlement admin untuk verifikasi dan penolakan bukti pembayaran (#88)
- P15: pelokalan antarmuka ke bahasa Indonesia (#92)
- P15: dokumentasi README dan docs/ROUTES.md (#94)

### Diubah

- Zona waktu aplikasi menjadi WIB (#69)
- Pengujian otomatis dijalankan pada MySQL foodsave_test (#75)
- Skema: tabel fee_payments dan status pesanan siap_diambil

### Diperbaiki

- Pesanan berubah menjadi dibatalkan setelah dikonfirmasi mitra
- Pesanan siap_diambil tidak lagi dapat dibatalkan mitra
- Tabel fee_payments pada MySQL 8 (#61)
- [Tambahkan bug dari hasil testing dan UAT]
