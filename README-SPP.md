# Sistem Pengelolaan SPP — Tahap 1

Laravel (Blade, MVC), Tailwind CSS, Alpine.js. Role: **Admin** dan **Siswa** (akun siswa dipakai juga oleh wali).

Folder ini berisi file aplikasi, bukan project Laravel lengkap. Salin ke project Laravel **baru**,
karena beberapa file bawaan akan ditimpa.

> **Belum diuji dengan Laravel.** Sintaks PHP dan build frontend sudah dicek, tetapi aplikasi dan test
> belum pernah dijalankan. Jalankan `php artisan test` dan perbaiki bila ada yang gagal sebelum lanjut.

## Kebutuhan
PHP 8.3+, Composer, Node.js 20.19+ atau 22.12+.

## Instalasi
```bash
composer create-project laravel/laravel sistem-spp
bash spp/pasang.sh sistem-spp        # Windows: jalankan lewat Git Bash
cd sistem-spp
npm install
npm install alpinejs
php artisan migrate --seed           # data contoh, database SQLite bawaan
npm run build
php artisan test
```
Menjalankan: `php artisan serve` dan, di terminal kedua, `npm run dev`. Buka http://127.0.0.1:8000

### Memakai MySQL
Ubah `DB_CONNECTION=mysql` beserta `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` di `.env`,
lalu `php artisan migrate --seed`.

### Salin manual (tanpa bash)
Salin folder `app`, `bootstrap`, `config`, `database`, `resources`, `routes`, `tests`, dan `vite.config.js`
ke project (timpa jika ditanya), lalu tambahkan isi `.env.tambahan` ke `.env`.

## Akun contoh (hanya untuk pengembangan)
| Role | Username | Password |
|---|---|---|
| Admin | admin | admin12345 |
| Siswa/Wali | 2026001, 2026002, 2026003 | siswa12345 |

Jangan jalankan seeder ini di server asli (seeder menolak jika `APP_ENV=production`).
Di server asli gunakan `APP_DEBUG=false`, HTTPS, dan buat admin dengan password kuat.

## Peta MVC
- Model: `app/Models`
- View: `resources/views`
- Controller: `app/Http/Controllers` (`Admin`, `Portal` untuk siswa, `Auth`)
- Logika uang: `app/Services`
- Hak akses: `app/Http/Middleware`, `app/Policies`

## Status kebutuhan fungsional
| Kode | Kebutuhan | Status |
|---|---|---|
| KF-01 | Login, logout, ganti dan reset password | Ada (reset akun siswa oleh admin) |
| KF-02 | Kelola akun dan role | Sebagian: akun siswa. Akun admin dari seeder |
| KF-03 | Kelas dan tahun ajaran | Ada |
| KF-04 | Data siswa dan impor | Sebagian: belum ada impor Excel/CSV |
| KF-05, 23 | Jejak audit | Ada |
| KF-06, 07 | Tarif dan potongan | Ada (tarif per kelas) |
| KF-08, 09 | Pembayaran tunai dan pembatalan | Ada |
| KF-10, 15, 21 | Cicilan dan dispensasi | Belum (tahap 3). Bayar sebagian secara tunai sudah bisa |
| KF-11 | Dashboard dan tunggakan | Sebagian: ringkasan dan 10 tunggakan terlama |
| KF-12 | Ekspor laporan | Belum |
| KF-13 | Siswa melihat tagihan | Ada |
| KF-14, 19 | Pembayaran online | Belum (tahap 2) |
| KF-16 | Riwayat dan status pengajuan | Sebagian: riwayat transaksi |
| KF-17, 22 | Kuitansi PDF | Belum |
| KF-18 | Tagihan tanpa duplikasi | Ada, dijalankan lewat tombol admin (belum terjadwal otomatis) |
| KF-20 | Status tanpa hitungan ganda | Ada untuk tunai; online menyusul |
| KF-24 | Pengingat (opsional) | Belum |

## Catatan
- Pesan validasi bawaan Laravel masih berbahasa Inggris.
- Nama sekolah diatur lewat `SPP_NAMA_SEKOLAH` di `.env`.
