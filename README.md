# Manajemen - Koperasi

## Deskripsi
Sistem Manajemen Inventaris Koperasi adalah aplikasi berbasis web yang dirancang untuk mendigitalisasi proses pengelolaan persediaan barang di koperasi yang sebelumnya dilakukan secara manual menggunakan buku atau Microsoft Excel. Sistem ini dibangun menggunakan **Laravel 12** dengan arsitektur three-tier (presentasi, logika bisnis, dan data) serta basis data **MySQL**.

Aplikasi ini bertujuan untuk:
- **Digitalisasi dan Otomatisasi Stok**: Menggantikan pencatatan manual dengan sistem digital yang dapat menghitung dan memperbarui jumlah persediaan barang secara otomatis dan terintegrasi setiap kali transaksi divalidasi.
- **Mengatasi Permasalahan Operasional Gudang**: Meminimalkan ketidaksesuaian antara catatan stok dan jumlah fisik barang, mencegah keterlambatan pencatatan barang masuk dan keluar, serta mempermudah pemantauan ketersediaan barang.

## Fitur
| Fitur | Keterangan | Status |
|---|---|---|
| Login | Autentikasi dengan email atau username, dilengkapi pembatasan percobaan login | Tersedia |
| Dashboard | Ringkasan total jenis barang, total stok, serta jumlah transaksi barang masuk dan keluar yang masih berstatus draft | Tersedia |
| Data Barang | Tambah dan lihat daftar barang (kode, nama, satuan, stok), dilengkapi pencarian dan filter | Tersedia |
| Data Mitra | Tambah dan lihat daftar Supplier (untuk barang masuk) dan Anggota (untuk barang keluar) | Tersedia |
| Barang Masuk (Penerimaan) | Pencatatan penerimaan dari supplier. Transaksi dapat disimpan sebagai draft, diubah selama masih draft, dibatalkan, atau divalidasi sehingga stok bertambah otomatis | Tersedia |
| Barang Keluar (Pengiriman) | Pencatatan pengeluaran barang ke anggota. Validasi ditolak jika jumlah melebihi stok, dan stok berkurang otomatis setelah transaksi divalidasi | Tersedia |
| Stok Barang | Daftar stok setiap barang beserta jumlah transaksi masuk dan keluar yang masih draft dan status stok (tersedia, menipis, habis) | Tersedia |
| Profil | Ubah data profil dan password pengguna | Tersedia |

Peran pengguna:
- **Admin**: memiliki hak akses penuh dan dapat melihat data penerimaan serta pengeluaran yang dicatat karyawan.
- **Karyawan**: mencatat barang masuk dan barang keluar sesuai aktivitas harian.

Seeder hanya membuat akun Admin, dan seluruh pengujian pada dokumen STD dijalankan dengan akun Admin.

Alur status transaksi: `draft` → `done` (divalidasi, stok berubah) atau `cancelled` (dibatalkan).

## Anggota Tim
- 10241074 - Wahyu Ramadan - Back-end Developer
- 10241003 - Adelia Cyntia Renata - Back-end Developer
- 10241056 - Nazwa Nur Hafizhah - Front-end Developer
- 10241076 - Zalfa Putri Sopyandi - Front-end Developer

## Teknologi
- PHP 8.4 atau lebih baru
- Laravel 12 (dengan Laravel Breeze untuk autentikasi)
- MySQL
- Blade (template engine)
- Tailwind CSS
- Alpine.js
- Vite
- PHPUnit (pengujian otomatis)
- Composer dan Node.js (npm)

## Struktur Dokumentasi
- docs/SDD: Dokumen Software Design Description (desain perangkat lunak).
- docs/STD: Dokumen Software Test Description (pengujian perangkat lunak).

## Struktur Folder Utama
```
app/
  Enums/          Enum peran, tipe mitra, tipe dan status transaksi
  Http/           Controller dan Form Request
  Models/         Model Eloquent (User, Partner, Product, StockTransaction, StockTransactionItem)
database/
  migrations/     Skema tabel
  seeders/        Data awal (admin, mitra, dan barang contoh)
resources/views/  Tampilan Blade
routes/           Definisi route
tests/            Pengujian otomatis (Feature dan Unit)
```

## Persiapan
Pastikan perangkat sudah terpasang **XAMPP** (Apache dan MySQL), **PHP 8.4+**, **Composer**, dan **Node.js**.

1. Clone repository, lalu masuk ke folder proyek.
   ```bash
   git clone <url-repository>
   cd Manajemen-Koperasi
   ```
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buat database kosong, misalnya `manajemen_koperasi`, melalui phpMyAdmin.
4. Pasang dependensi.
   ```bash
   composer install
   npm install
   ```
5. Salin file environment dan buat application key.
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Pada Windows (Command Prompt) gunakan `copy .env.example .env`.
6. Ubah konfigurasi database pada file `.env` agar sesuai dengan database lokal. Contoh untuk XAMPP bawaan:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=manajemen_koperasi
   DB_USERNAME=root
   DB_PASSWORD=
   ```
7. Jalankan migrasi dan seeder.
   ```bash
   php artisan migrate --seed
   ```
8. Jalankan aplikasi. Gunakan dua terminal.
   ```bash
   # Terminal 1
   php artisan serve

   # Terminal 2
   npm run dev
   ```
9. Buka `http://127.0.0.1:8000` di browser.

## Akun Awal
Seeder membuat satu akun admin untuk keperluan pengembangan:

| Email | Password |
|---|---|
| admin@koperasi.test | password |

Akun dapat diubah lewat variabel `ADMIN_EMAIL` dan `ADMIN_PASSWORD` di `.env` sebelum menjalankan seeder. Ganti password bawaan sebelum aplikasi dipakai di luar lingkungan lokal.

## Pengujian
Pengujian otomatis memakai PHPUnit dengan database SQLite sementara di memori (lihat `phpunit.xml`), sehingga data pada database MySQL tidak terpengaruh.

```bash
# Menjalankan seluruh pengujian
php artisan test
```

Pengujian black box dilakukan secara manual melalui antarmuka aplikasi. Rancangan, hasil pengujian, dan defect yang ditemukan didokumentasikan pada dokumen STD (`docs/STD`).

## Catatan
- Seluruh seeder berada dalam satu file `database/seeders/DatabaseSeeder.php`. Jalankan dengan `php artisan db:seed` atau `php artisan migrate:fresh --seed`. Perintah `db:seed --class=AdminSeeder` tidak dapat digunakan.
- `migrate:fresh` menghapus seluruh tabel beserta datanya. Jangan dijalankan pada data yang masih dibutuhkan.
- Zona waktu aplikasi masih `UTC` (`config/app.php`), sehingga waktu validasi tampil lebih lambat 8 jam dari WITA. Ubah ke `Asia/Makassar` jika ingin menyesuaikan.
- Petunjuk instalasi, konfigurasi, dan penggunaan aplikasi akan diperbarui sesuai dengan perkembangan dan kebutuhan proyek.