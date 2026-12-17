<?php

namespace App\Http\Controllers;

use App\Exports\LaporanMutasiExport;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\TransaksiKeluar;
use App\Models\TransaksiMasuk;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class LaporanController extends Controller
{
    public function index(Request $request): View
    {
        $data = $this->buildReportData($request);
        $kategoriList = Kategori::orderBy('nama_kategori')->get();

        return view('laporan.index', array_merge($data, compact('kategoriList')));
    }

    public function exportPdf(Request $request): Response
    {
        $data = $this->buildReportData($request);

        $pdf = Pdf::loadView('laporan.pdf', $data)
            ->setPaper('a4', 'landscape');

        $filename = 'laporan-inventaris-pustaka-borneo-' . $data['tanggalAwal'] . '-sd-' . $data['tanggalAkhir'] . '.pdf';

        return $pdf->download($filename);
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        $data = $this->buildReportData($request);
        $filename = 'laporan-inventaris-pustaka-borneo-' . $data['tanggalAwal'] . '-sd-' . $data['tanggalAkhir'] . '.xlsx';

        return Excel::download(
            new LaporanMutasiExport($data['mutasi'], $data['stokBuku']),
            $filename
        );
    }

    private function buildReportData(Request $request): array
    {
        $tanggalAwal = $request->input('tanggal_awal', now()->startOfMonth()->toDateString());
        $tanggalAkhir = $request->input('tanggal_akhir', now()->toDateString());
        $kategoriId = $request->input('id_kategori');

        $start = Carbon::parse($tanggalAwal)->startOfDay();
        $end = Carbon::parse($tanggalAkhir)->endOfDay();

        $masukQuery = TransaksiMasuk::with(['buku.kategori', 'user'])
            ->whereBetween('tanggal_masuk', [$start, $end]);

        $keluarQuery = TransaksiKeluar::with(['buku.kategori', 'user'])
            ->whereBetween('tanggal_keluar', [$start, $end]);

        $stokQuery = Buku::with('kategori')->orderBy('judul_buku');

        if ($kategoriId) {
            $masukQuery->whereHas('buku', fn ($q) => $q->where('id_kategori', $kategoriId));
            $keluarQuery->whereHas('buku', fn ($q) => $q->where('id_kategori', $kategoriId));
            $stokQuery->where('id_kategori', $kategoriId);
        }

        $transaksiMasuk = $masukQuery->orderByDesc('tanggal_masuk')->get();
        $transaksiKeluar = $keluarQuery->orderByDesc('tanggal_keluar')->get();
        $stokBuku = $stokQuery->get();

        $mutasi = $this->mergeMutasi($transaksiMasuk, $transaksiKeluar);

        $ringkasan = [
            'total_masuk_transaksi' => $transaksiMasuk->count(),
            'total_masuk_eksemplar' => (int) $transaksiMasuk->sum('jumlah_masuk'),
            'total_keluar_transaksi' => $transaksiKeluar->count(),
            'total_keluar_eksemplar' => (int) $transaksiKeluar->sum('jumlah_keluar'),
            'total_judul_buku' => $stokBuku->count(),
            'total_stok_eksemplar' => (int) $stokBuku->sum('stok'),
            'stok_menipis' => $stokBuku->filter(fn (Buku $b) => $b->isStokMenipis())->count(),
            'nilai_aset_beli' => (float) $stokBuku->sum(fn (Buku $b) => $b->stok * $b->harga_beli),
        ];

        return [
            'tanggalAwal' => $tanggalAwal,
            'tanggalAkhir' => $tanggalAkhir,
            'kategoriId' => $kategoriId,
            'mutasi' => $mutasi,
            'stokBuku' => $stokBuku,
            'ringkasan' => $ringkasan,
        ];
    }

    private function mergeMutasi(Collection $masuk, Collection $keluar): Collection
    {
        $mappedMasuk = $masuk->map(function (TransaksiMasuk $item) {
            return (object) [
                'tanggal' => $item->tanggal_masuk,
                'jenis_mutasi' => 'Barang Masuk',
                'referensi' => $item->no_faktur,
                'isbn' => $item->buku?->isbn ?? '-',
                'judul_buku' => $item->buku?->judul_buku ?? '-',
                'kategori_rak' => ($item->buku?->kategori?->nama_kategori ?? '-') . ' (' . ($item->buku?->kategori?->kode_rak ?? '-') . ')',
                'pihak_terkait' => $item->nama_supplier,
                'jumlah' => $item->jumlah_masuk,
                'petugas' => $item->user?->nama_lengkap ?? '-',
                'keterangan' => $item->keterangan,
            ];
        });

        $mappedKeluar = $keluar->map(function (TransaksiKeluar $item) {
            return (object) [
                'tanggal' => $item->tanggal_keluar,
                'jenis_mutasi' => 'Barang Keluar',
                'referensi' => $item->no_referensi,
                'isbn' => $item->buku?->isbn ?? '-',
                'judul_buku' => $item->buku?->judul_buku ?? '-',
                'kategori_rak' => ($item->buku?->kategori?->nama_kategori ?? '-') . ' (' . ($item->buku?->kategori?->kode_rak ?? '-') . ')',
                'pihak_terkait' => ucfirst($item->jenis_keluar),
                'jumlah' => $item->jumlah_keluar,
                'petugas' => $item->user?->nama_lengkap ?? '-',
                'keterangan' => $item->keterangan,
            ];
        });

        return $mappedMasuk->concat($mappedKeluar)->sortByDesc('tanggal')->values();
    }
}
