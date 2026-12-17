# Sistem Informasi Manajemen Inventaris Barang Toko Buku Berbasis Web

Aplikasi manajemen inventaris **Toko Buku Pustaka Borneo** yang dibangun sesuai spesifikasi dokumen rancangan SDLC Waterfall menggunakan **PHP (Laravel 10)**, **MySQL**, **Bootstrap 5**, **DomPDF**, dan **Maatwebsite/Laravel-Excel**.

## Fitur Utama & Alur Sistem
1. **Autentikasi & Hak Akses Berbasis Peran (RBAC)**
   - **Admin / Pemilik Toko (`admin`)**: Akses penuh atas Dashboard, CRUD Master Data Buku, CRUD Kategori & Rak, Transaksi Barang Masuk & Keluar (termasuk koreksi), Laporan & Ekspor PDF/Excel, serta Manajemen User (`/users`).
   - **Staff Gudang / Kasir (`staff`)**: Akses Dashboard Monitoring Stok, Katalog & Pencarian Cepat Buku, serta pencatatan Transaksi Barang Masuk & Keluar. Akses rute manajerial Admin diblokir dengan HTTP `403 Forbidden`.
2. **Master Data Buku & Kategori Rak**
   - Validasi kode **ISBN unik** (anti-duplikasi) dan batas **stok minimum** (`>= 1`).
   - Relasi `kategori` (`kode_rak`) dengan proteksi `RESTRICT` delete apabila kategori masih memiliki buku.
3. **Sirkulasi Barang Masuk & Keluar (ACID Transaction)**
   - Pencatatan transaksi masuk (`transaksi_masuk`) dan keluar (`transaksi_keluar`: `penjualan`, `retur`, `rusak`) dibungkus dalam `DB::transaction()` + `lockForUpdate()`.
   - Penolakan otomatis transaksi keluar apabila `jumlah_keluar > buku.stok`.
4. **Dashboard Real-Time & Peringatan Stok Minimum**
   - Kartu KPI (Total Judul, Total Eksemplar, Stok Menipis, Transaksi Hari Ini), panel peringatan stok menipis (`stok <= stok_minimum`), dan riwayat mutasi terbaru.
5. **Laporan & Ekspor PDF / Excel**
   - Filter periode tanggal & kategori, ekspor **PDF** berkop identitas toko via `barryvdh/laravel-dompdf`, serta ekspor **Excel (.xlsx)** multi-sheet dengan format tanggal eksplisit via `maatwebsite/excel`.

## Cara Menjalankan di Laragon (MySQL 8.0)
1. Buka Laragon dan klik **Start All** (Apache & MySQL).
2. Buat database MySQL bernama `sim_inventaris_toko_buku` (melalui HeidiSQL / phpMyAdmin).
3. Pastikan pengaturan `.env` sesuai dengan MySQL lokal Anda:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=sim_inventaris_toko_buku
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Jalankan migrasi dan seeder data awal:
   ```bash
   php artisan migrate --seed
   ```
5. Jalankan server pengembangan:
   ```bash
   php artisan serve
   ```
   Akses aplikasi di `http://127.0.0.1:8000`.

## Akun Bawaan (Seeder)
| Role | Username | Password |
|---|---|---|
| Admin / Pemilik Toko | `admin_pustaka` | `admin123` |
| Staff Gudang / Kasir | `staff_gudang` | `staff123` |
