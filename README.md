# quiz-github-A11202312345
Tugas Praktik Bengkel Koding Laravel

* Nama: Bima Nafis Lazuardi
* NIM: A11.2023.15415
* Kelas: Dev-05
* Mata Kuliah: Bengkel Koding
* Deskripsi: Repository ini dibuat untuk Tugas Praktik Bengkel Koding.

## Fitur UAS

- Pasien dapat melihat riwayat pendaftaran poli dan membuka detail pemeriksaan setelah diperiksa.
- Admin dapat mengekspor data dokter, pasien, dan obat ke Excel maupun PDF.
- Admin dapat mengatur stok obat; stok berkurang otomatis saat dokter menyimpan resep.
- Admin, dokter, dan pasien dapat mengganti password melalui menu **Ubah Password**.

## Menjalankan aplikasi di Windows

Persyaratan: PHP 8.2 atau lebih baru, Composer, Node.js/npm, serta ekstensi PHP `pdo_sqlite`, `gd`, dan `zip` aktif.

Setelah clone repository, jalankan perintah berikut dari folder project di PowerShell:

```powershell
if (!(Test-Path .env)) { Copy-Item .env.example .env }
if (!(Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File | Out-Null }
composer install
php artisan key:generate
php artisan migrate --seed
npm ci
npm run build
php artisan serve
```

Buka URL yang ditampilkan oleh `php artisan serve` di browser. Seeder menyediakan akun demo lokal untuk admin, dokter, dan pasien.

### Tentang file yang tidak dikirim ke GitHub

- `.env` berisi konfigurasi lokal dan dapat berisi kunci atau rahasia. Gunakan `.env.example` sebagai template; jangan unggah `.env` asli.
- `vendor/` dan `node_modules/` dibuat ulang dari `composer.lock` dan `package-lock.json` dengan `composer install` dan `npm ci`.
- `database/database.sqlite` adalah database lokal. File ini dibuat pada langkah setup, lalu tabel dibuat dan data demo dimasukkan oleh migration dan seeder.

Ekspor Excel/PDF memerlukan ekstensi PHP `gd` dan `zip`. Pada XAMPP, aktifkan ekstensi yang diperlukan di `php.ini` jika belum tersedia.
