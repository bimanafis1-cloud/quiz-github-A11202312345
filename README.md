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

## Menjalankan aplikasi

```powershell
composer install
php artisan migrate
npm install
npm run build
php artisan serve
```

Ekspor Excel menggunakan Laravel Excel dan memerlukan ekstensi PHP `gd` serta `zip` aktif. Pada XAMPP, aktifkan `extension=gd` di `php.ini` jika belum tersedia.
