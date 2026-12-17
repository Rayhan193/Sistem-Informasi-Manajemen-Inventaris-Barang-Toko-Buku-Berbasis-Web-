<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\TransaksiKeluar;
use App\Models\TransaksiMasuk;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['username' => 'admin_pustaka'],
            [
                'nama_lengkap' => 'Muhammad Azril Rayhan',
                'password_hash' => Hash::make('admin123'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        $staff = User::updateOrCreate(
            ['username' => 'staff_gudang'],
            [
                'nama_lengkap' => 'Rizky Pratama',
                'password_hash' => Hash::make('staff123'),
                'role' => 'staff',
                'is_active' => true,
            ]
        );

        $kategoriData = [
            ['nama_kategori' => 'Algoritma & Pemrograman', 'kode_rak' => 'R-01', 'deskripsi' => 'Buku pemrograman, struktur data, dan algoritma'],
            ['nama_kategori' => 'Komputer & Teknologi', 'kode_rak' => 'R-02', 'deskripsi' => 'Rekayasa perangkat lunak, basis data, dan jaringan'],
            ['nama_kategori' => 'Buku Teks Pelajaran', 'kode_rak' => 'R-03', 'deskripsi' => 'Buku pelajaran SD, SMP, dan SMA'],
            ['nama_kategori' => 'Ekonomi & Bisnis', 'kode_rak' => 'R-04', 'deskripsi' => 'Manajemen bisnis, akuntansi, dan kewirausahaan UMKM'],
            ['nama_kategori' => 'Referensi Perguruan Tinggi', 'kode_rak' => 'R-05', 'deskripsi' => 'Buku referensi kuliah dan metodologi penelitian'],
            ['nama_kategori' => 'Sastra & Fiksi', 'kode_rak' => 'R-06', 'deskripsi' => 'Novel, kumpulan cerpen, dan karya sastra Indonesia'],
        ];

        $kategoriMap = [];
        foreach ($kategoriData as $kat) {
            $record = Kategori::updateOrCreate(
                ['nama_kategori' => $kat['nama_kategori'], 'kode_rak' => $kat['kode_rak']],
                ['deskripsi' => $kat['deskripsi']]
            );
            $kategoriMap[$kat['kode_rak']] = $record->id_kategori;
        }

        $bukuData = [
            [
                'isbn' => '978-602-03-8912-1',
                'judul_buku' => 'Rekayasa Perangkat Lunak (Ed. 4)',
                'id_kategori' => $kategoriMap['R-02'],
                'pengarang' => 'Roger S. Pressman',
                'penerbit' => 'Penerbit Andi',
                'tahun_terbit' => 2024,
                'harga_beli' => 95000,
                'harga_jual' => 135000,
                'stok' => 24,
                'stok_minimum' => 5,
            ],
            [
                'isbn' => '978-623-00-4120-5',
                'judul_buku' => 'Algoritma & Struktur Data Python',
                'id_kategori' => $kategoriMap['R-01'],
                'pengarang' => 'Rinaldi Munir',
                'penerbit' => 'Informatika Bandung',
                'tahun_terbit' => 2024,
                'harga_beli' => 78000,
                'harga_jual' => 112000,
                'stok' => 3,
                'stok_minimum' => 5,
            ],
            [
                'isbn' => '978-602-42-1198-8',
                'judul_buku' => 'Sistem Basis Data & SQL',
                'id_kategori' => $kategoriMap['R-02'],
                'pengarang' => 'Abdul Kadir',
                'penerbit' => 'Penerbit Andi',
                'tahun_terbit' => 2023,
                'harga_beli' => 82000,
                'harga_jual' => 118000,
                'stok' => 18,
                'stok_minimum' => 5,
            ],
            [
                'isbn' => '978-979-29-6511-2',
                'judul_buku' => 'Manajemen Bisnis & Akuntansi UMKM',
                'id_kategori' => $kategoriMap['R-04'],
                'pengarang' => 'Hery, S.E., M.Si.',
                'penerbit' => 'Grasindo',
                'tahun_terbit' => 2024,
                'harga_beli' => 65000,
                'harga_jual' => 92000,
                'stok' => 12,
                'stok_minimum' => 4,
            ],
            [
                'isbn' => '978-602-06-3314-9',
                'judul_buku' => 'Laskar Pelangi (Edisi Khusus)',
                'id_kategori' => $kategoriMap['R-06'],
                'pengarang' => 'Andrea Hirata',
                'penerbit' => 'Bentang Pustaka',
                'tahun_terbit' => 2022,
                'harga_beli' => 58000,
                'harga_jual' => 89000,
                'stok' => 2,
                'stok_minimum' => 5,
            ],
            [
                'isbn' => '978-602-24-5501-3',
                'judul_buku' => 'Matematika Wajib SMA Kelas XI',
                'id_kategori' => $kategoriMap['R-03'],
                'pengarang' => 'Tim Erlangga',
                'penerbit' => 'Erlangga',
                'tahun_terbit' => 2025,
                'harga_beli' => 70000,
                'harga_jual' => 98000,
                'stok' => 30,
                'stok_minimum' => 8,
            ],
            [
                'isbn' => '978-623-01-9910-4',
                'judul_buku' => 'Metodologi Penelitian Kuantitatif',
                'id_kategori' => $kategoriMap['R-05'],
                'pengarang' => 'Prof. Dr. Sugiyono',
                'penerbit' => 'Alfabeta',
                'tahun_terbit' => 2024,
                'harga_beli' => 85000,
                'harga_jual' => 120000,
                'stok' => 0,
                'stok_minimum' => 5,
            ],
        ];

        $bukuRecords = [];
        foreach ($bukuData as $b) {
            $bukuRecords[$b['isbn']] = Buku::updateOrCreate(['isbn' => $b['isbn']], $b);
        }

        if (TransaksiMasuk::count() === 0) {
            TransaksiMasuk::create([
                'id_buku' => $bukuRecords['978-602-03-8912-1']->id_buku,
                'id_user' => $staff->id_user,
                'no_faktur' => 'FKT-20261119-001',
                'nama_supplier' => 'PT Penerbit Andi Yogyakarta',
                'jumlah_masuk' => 15,
                'tanggal_masuk' => now()->subDays(2),
                'keterangan' => 'Restock rutin awal bulan',
            ]);

            TransaksiMasuk::create([
                'id_buku' => $bukuRecords['978-602-42-1198-8']->id_buku,
                'id_user' => $admin->id_user,
                'no_faktur' => 'FKT-20261120-002',
                'nama_supplier' => 'Distributor Borneo Media',
                'jumlah_masuk' => 10,
                'tanggal_masuk' => now()->subDay(),
                'keterangan' => 'Penambahan stok referensi basis data',
            ]);
        }

        if (TransaksiKeluar::count() === 0) {
            TransaksiKeluar::create([
                'id_buku' => $bukuRecords['978-623-00-4120-5']->id_buku,
                'id_user' => $staff->id_user,
                'no_referensi' => 'OUT-20261120-001',
                'jenis_keluar' => 'penjualan',
                'jumlah_keluar' => 7,
                'tanggal_keluar' => now()->subHours(5),
                'keterangan' => 'Penjualan tunai mahasiswa TI',
            ]);

            TransaksiKeluar::create([
                'id_buku' => $bukuRecords['978-602-06-3314-9']->id_buku,
                'id_user' => $staff->id_user,
                'no_referensi' => 'OUT-20261120-002',
                'jenis_keluar' => 'penjualan',
                'jumlah_keluar' => 4,
                'tanggal_keluar' => now()->subHours(2),
                'keterangan' => 'Penjualan kasir harian',
            ]);
        }
    }
}
