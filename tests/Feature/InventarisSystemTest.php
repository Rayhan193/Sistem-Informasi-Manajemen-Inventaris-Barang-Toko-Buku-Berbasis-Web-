<?php

namespace Tests\Feature;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class InventarisSystemTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $staff;
    private Kategori $kategori;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'nama_lengkap' => 'Admin Pustaka',
            'username' => 'admin_pustaka',
            'password_hash' => Hash::make('admin123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->staff = User::create([
            'nama_lengkap' => 'Staff Gudang',
            'username' => 'staff_gudang',
            'password_hash' => Hash::make('staff123'),
            'role' => 'staff',
            'is_active' => true,
        ]);

        $this->kategori = Kategori::create([
            'nama_kategori' => 'Komputer',
            'kode_rak' => 'R-01',
            'deskripsi' => 'Kategori buku komputer',
        ]);
    }

    public function test_tc01_login_admin_valid_redirects_to_dashboard(): void
    {
        $response = $this->post('/login', [
            'username' => 'admin_pustaka',
            'password' => 'admin123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->admin);
    }

    public function test_tc02_login_invalid_password_is_rejected(): void
    {
        $response = $this->from('/login')->post('/login', [
            'username' => 'admin_pustaka',
            'password' => 'salah_password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_tc03_and_tc04_admin_can_add_book_and_duplicate_isbn_is_rejected(): void
    {
        $this->actingAs($this->admin);

        // TC-03: Tambah buku baru dengan ISBN unik & stok awal 20
        $resCreate = $this->post('/buku', [
            'isbn' => '978-602-03-8912-1',
            'judul_buku' => 'Rekayasa Perangkat Lunak',
            'id_kategori' => $this->kategori->id_kategori,
            'pengarang' => 'Roger Pressman',
            'penerbit' => 'Andi',
            'tahun_terbit' => 2024,
            'harga_beli' => 80000,
            'harga_jual' => 115000,
            'stok' => 20,
            'stok_minimum' => 5,
        ]);

        $resCreate->assertRedirect('/buku');
        $this->assertDatabaseHas('buku', [
            'isbn' => '978-602-03-8912-1',
            'stok' => 20,
        ]);

        // TC-04: Input buku dengan ISBN duplikat harus ditolak
        $resDuplicate = $this->from('/buku/create')->post('/buku', [
            'isbn' => '978-602-03-8912-1',
            'judul_buku' => 'Buku Duplikat',
            'id_kategori' => $this->kategori->id_kategori,
            'pengarang' => 'Penulis Lain',
            'penerbit' => 'Penerbit Lain',
            'tahun_terbit' => 2024,
            'harga_beli' => 50000,
            'harga_jual' => 75000,
            'stok' => 10,
            'stok_minimum' => 5,
        ]);

        $resDuplicate->assertSessionHasErrors('isbn');
        $this->assertSame(1, Buku::where('isbn', '978-602-03-8912-1')->count());
    }

    public function test_tc05_admin_can_add_kategori_and_restrict_delete_when_used(): void
    {
        $this->actingAs($this->admin);

        $response = $this->post('/kategori', [
            'nama_kategori' => 'Teknologi Informasi',
            'kode_rak' => 'R-02',
            'deskripsi' => 'Rak khusus TI',
        ]);

        $response->assertRedirect('/kategori');
        $this->assertDatabaseHas('kategori', [
            'nama_kategori' => 'Teknologi Informasi',
            'kode_rak' => 'R-02',
        ]);

        // Pastikan kategori yang memiliki buku tidak dapat dihapus
        Buku::create([
            'id_kategori' => $this->kategori->id_kategori,
            'isbn' => '978-111-11-1111-1',
            'judul_buku' => 'Buku Uji',
            'pengarang' => 'Pengarang',
            'penerbit' => 'Penerbit',
            'tahun_terbit' => 2024,
            'harga_beli' => 50000,
            'harga_jual' => 70000,
            'stok' => 10,
            'stok_minimum' => 5,
        ]);

        $delRes = $this->from('/kategori')->delete('/kategori/' . $this->kategori->id_kategori);
        $delRes->assertSessionHas('error');
        $this->assertDatabaseHas('kategori', ['id_kategori' => $this->kategori->id_kategori]);
    }

    public function test_tc06_tc07_tc08_stock_transactions_and_negative_stock_prevention(): void
    {
        $this->actingAs($this->staff);

        $buku = Buku::create([
            'id_kategori' => $this->kategori->id_kategori,
            'isbn' => '978-623-00-4120-5',
            'judul_buku' => 'Algoritma & Pemrograman',
            'pengarang' => 'Rinaldi Munir',
            'penerbit' => 'Informatika',
            'tahun_terbit' => 2024,
            'harga_beli' => 75000,
            'harga_jual' => 110000,
            'stok' => 20,
            'stok_minimum' => 5,
        ]);

        // TC-06: Input barang masuk +15 => stok menjadi 35
        $resMasuk = $this->post('/transaksi-masuk', [
            'id_buku' => $buku->id_buku,
            'no_faktur' => 'FKT-001',
            'nama_supplier' => 'PT Informatika',
            'jumlah_masuk' => 15,
            'tanggal_masuk' => '2026-11-20T10:30',
            'keterangan' => 'Restock awal',
        ]);

        $resMasuk->assertRedirect('/transaksi-masuk');
        $this->assertSame(35, $buku->fresh()->stok);
        $this->assertDatabaseHas('transaksi_masuk', [
            'id_buku' => $buku->id_buku,
            'id_user' => $this->staff->id_user,
            'jumlah_masuk' => 15,
        ]);

        // TC-07: Input barang keluar 10 => stok menjadi 25
        $resKeluar = $this->post('/transaksi-keluar', [
            'id_buku' => $buku->id_buku,
            'no_referensi' => 'OUT-001',
            'jenis_keluar' => 'penjualan',
            'jumlah_keluar' => 10,
            'tanggal_keluar' => '2026-11-20T11:00',
            'keterangan' => 'Penjualan kasir',
        ]);

        $resKeluar->assertRedirect('/transaksi-keluar');
        $this->assertSame(25, $buku->fresh()->stok);
        $this->assertDatabaseHas('transaksi_keluar', [
            'id_buku' => $buku->id_buku,
            'jenis_keluar' => 'penjualan',
            'jumlah_keluar' => 10,
        ]);

        // TC-08: Input barang keluar 50 (melebihi stok 25) => ditolak & stok tetap 25
        $resOver = $this->from('/transaksi-keluar/create')->post('/transaksi-keluar', [
            'id_buku' => $buku->id_buku,
            'no_referensi' => 'OUT-002',
            'jenis_keluar' => 'penjualan',
            'jumlah_keluar' => 50,
            'tanggal_keluar' => '2026-11-20T11:30',
        ]);

        $resOver->assertSessionHasErrors('jumlah_keluar');
        $this->assertSame(25, $buku->fresh()->stok);
        $this->assertDatabaseMissing('transaksi_keluar', ['no_referensi' => 'OUT-002']);
    }

    public function test_tc09_and_tc10_fast_search_and_minimum_stock_alert(): void
    {
        $this->actingAs($this->staff);

        Buku::create([
            'id_kategori' => $this->kategori->id_kategori,
            'isbn' => '978-602-42-1198-8',
            'judul_buku' => 'Basis Data Relasional',
            'pengarang' => 'Abdul Kadir',
            'penerbit' => 'Andi',
            'tahun_terbit' => 2024,
            'harga_beli' => 70000,
            'harga_jual' => 105000,
            'stok' => 3,
            'stok_minimum' => 5,
        ]);

        // TC-09: Cari buku menggunakan potongan judul / ISBN
        $searchRes = $this->get('/buku?q=Basis+Data');
        $searchRes->assertStatus(200);
        $searchRes->assertSee('Basis Data Relasional');
        $searchRes->assertSee('978-602-42-1198-8');

        // TC-10: Dashboard menampilkan notifikasi peringatan stok menipis
        $dashRes = $this->get('/dashboard');
        $dashRes->assertStatus(200);
        $dashRes->assertSee('PERINGATAN STOK MINIMUM');
        $dashRes->assertSee('Basis Data Relasional');
        $dashRes->assertSee('Stok Menipis');
    }

    public function test_tc11_admin_can_filter_and_export_pdf_and_excel(): void
    {
        $this->actingAs($this->admin);

        $buku = Buku::create([
            'id_kategori' => $this->kategori->id_kategori,
            'isbn' => '978-979-29-6511-2',
            'judul_buku' => 'Manajemen Bisnis UMKM',
            'pengarang' => 'Hery',
            'penerbit' => 'Grasindo',
            'tahun_terbit' => 2024,
            'harga_beli' => 60000,
            'harga_jual' => 90000,
            'stok' => 12,
            'stok_minimum' => 4,
        ]);

        $this->post('/transaksi-masuk', [
            'id_buku' => $buku->id_buku,
            'no_faktur' => 'FKT-NOV-01',
            'nama_supplier' => 'Grasindo',
            'jumlah_masuk' => 5,
            'tanggal_masuk' => '2026-11-20T09:00',
        ]);

        $laporanPage = $this->get('/laporan?tanggal_awal=2026-11-01&tanggal_akhir=2026-11-30');
        $laporanPage->assertStatus(200);
        $laporanPage->assertSee('FKT-NOV-01');

        $pdfRes = $this->get('/laporan/export-pdf?tanggal_awal=2026-11-01&tanggal_akhir=2026-11-30');
        $pdfRes->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $pdfRes->headers->get('content-type'));

        $excelRes = $this->get('/laporan/export-excel?tanggal_awal=2026-11-01&tanggal_akhir=2026-11-30');
        $excelRes->assertStatus(200);
        $this->assertStringContainsString('spreadsheetml.sheet', (string) $excelRes->headers->get('content-type'));
    }

    public function test_tc12_staff_cannot_access_admin_routes_and_gets_403(): void
    {
        $this->actingAs($this->staff);

        // Staff akses /users harus diblokir HTTP 403 Forbidden
        $this->get('/users')->assertStatus(403);
        $this->get('/kategori')->assertStatus(403);
        $this->get('/buku/create')->assertStatus(403);
        $this->get('/laporan')->assertStatus(403);
    }

    public function test_inactive_user_cannot_login(): void
    {
        $this->staff->update(['is_active' => false]);

        $res = $this->from('/login')->post('/login', [
            'username' => 'staff_gudang',
            'password' => 'staff123',
        ]);

        $res->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_admin_user_management_crud_and_toggle_status(): void
    {
        $this->actingAs($this->admin);

        // Create new staff user
        $this->post('/users', [
            'nama_lengkap' => 'Kasir Baru',
            'username' => 'kasir_baru',
            'role' => 'staff',
            'password' => 'rahasia123',
        ])->assertRedirect('/users');

        $newUser = User::where('username', 'kasir_baru')->firstOrFail();
        $this->assertTrue($newUser->is_active);

        // Toggle status -> inactive
        $this->patch('/users/' . $newUser->id_user . '/toggle-status')
            ->assertRedirect('/users');
        $this->assertFalse($newUser->fresh()->is_active);

        // Update user & reset password
        $this->put('/users/' . $newUser->id_user, [
            'nama_lengkap' => 'Kasir Updated',
            'username' => 'kasir_baru',
            'role' => 'admin',
            'password' => 'passwordbaru',
        ])->assertRedirect('/users');

        $this->assertSame('admin', $newUser->fresh()->role);
        $this->assertTrue(Hash::check('passwordbaru', $newUser->fresh()->password_hash));

        // Delete user (has no transactions)
        $this->delete('/users/' . $newUser->id_user)->assertRedirect('/users');
        $this->assertDatabaseMissing('users', ['id_user' => $newUser->id_user]);
    }

    public function test_all_pages_render_without_blade_errors_and_seeder_works(): void
    {
        $this->seed();

        $admin = User::where('username', 'admin_pustaka')->firstOrFail();
        $buku = Buku::firstOrFail();

        $this->actingAs($admin);

        $this->get('/dashboard')->assertStatus(200);
        $this->get('/buku')->assertStatus(200);
        $this->get('/buku/create')->assertStatus(200);
        $this->get('/buku/' . $buku->id_buku . '/edit')->assertStatus(200);
        $this->get('/kategori')->assertStatus(200);
        $this->get('/transaksi-masuk')->assertStatus(200);
        $this->get('/transaksi-masuk/create')->assertStatus(200);
        $this->get('/transaksi-keluar')->assertStatus(200);
        $this->get('/transaksi-keluar/create')->assertStatus(200);
        $this->get('/laporan')->assertStatus(200);
        $this->get('/users')->assertStatus(200);
    }
}
