<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\TransaksiKeluar;
use App\Models\TransaksiMasuk;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalJudul = Buku::count();
        $totalEksemplar = (int) Buku::sum('stok');
        $stokMenipisCount = Buku::stokMenipis()->count();

        $hariIniMasuk = TransaksiMasuk::whereDate('tanggal_masuk', today())->count();
        $hariIniKeluar = TransaksiKeluar::whereDate('tanggal_keluar', today())->count();
        $transaksiHariIni = $hariIniMasuk + $hariIniKeluar;

        $bukuStokMenipis = Buku::with('kategori')
            ->stokMenipis()
            ->orderBy('stok')
            ->orderBy('judul_buku')
            ->get();

        $bukuMonitoring = Buku::with('kategori')
            ->orderByRaw('CASE WHEN stok <= stok_minimum THEN 0 ELSE 1 END ASC')
            ->orderBy('stok')
            ->orderByDesc('updated_at')
            ->limit(10)
            ->get();

        $masukTerbaru = TransaksiMasuk::with(['buku.kategori', 'user'])
            ->orderByDesc('tanggal_masuk')
            ->limit(6)
            ->get()
            ->map(function (TransaksiMasuk $item) {
                return (object) [
                    'tipe' => 'masuk',
                    'referensi' => $item->no_faktur,
                    'buku' => $item->buku,
                    'jumlah' => $item->jumlah_masuk,
                    'detail' => 'Supplier: ' . $item->nama_supplier,
                    'petugas' => $item->user?->nama_lengkap ?? '-',
                    'waktu' => $item->tanggal_masuk,
                ];
            });

        $keluarTerbaru = TransaksiKeluar::with(['buku.kategori', 'user'])
            ->orderByDesc('tanggal_keluar')
            ->limit(6)
            ->get()
            ->map(function (TransaksiKeluar $item) {
                return (object) [
                    'tipe' => 'keluar',
                    'referensi' => $item->no_referensi,
                    'buku' => $item->buku,
                    'jumlah' => $item->jumlah_keluar,
                    'detail' => 'Jenis: ' . ucfirst($item->jenis_keluar),
                    'petugas' => $item->user?->nama_lengkap ?? '-',
                    'waktu' => $item->tanggal_keluar,
                ];
            });

        $mutasiTerbaru = $masukTerbaru
            ->concat($keluarTerbaru)
            ->sortByDesc('waktu')
            ->take(8)
            ->values();

        return view('dashboard.index', compact(
            'totalJudul',
            'totalEksemplar',
            'stokMenipisCount',
            'transaksiHariIni',
            'bukuStokMenipis',
            'bukuMonitoring',
            'mutasiTerbaru'
        ));
    }
}
