<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\TransaksiKeluar;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransaksiKeluarController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->input('q', ''));
        $jenis = $request->input('jenis_keluar');
        $tanggalAwal = $request->input('tanggal_awal');
        $tanggalAkhir = $request->input('tanggal_akhir');

        $query = TransaksiKeluar::with(['buku.kategori', 'user']);

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('no_referensi', 'like', "%{$keyword}%")
                    ->orWhereHas('buku', function ($bq) use ($keyword) {
                        $bq->where('isbn', 'like', "%{$keyword}%")
                            ->orWhere('judul_buku', 'like', "%{$keyword}%");
                    });
            });
        }

        if (in_array($jenis, ['penjualan', 'retur', 'rusak'], true)) {
            $query->where('jenis_keluar', $jenis);
        }

        if ($tanggalAwal) {
            $query->whereDate('tanggal_keluar', '>=', $tanggalAwal);
        }

        if ($tanggalAkhir) {
            $query->whereDate('tanggal_keluar', '<=', $tanggalAkhir);
        }

        $totalEksemplarKeluar = (clone $query)->sum('jumlah_keluar');
        $transaksiList = $query->orderByDesc('tanggal_keluar')
            ->orderByDesc('id_keluar')
            ->paginate(15)
            ->withQueryString();

        return view('transaksi_keluar.index', compact(
            'transaksiList',
            'totalEksemplarKeluar',
            'keyword',
            'jenis',
            'tanggalAwal',
            'tanggalAkhir'
        ));
    }

    public function create(Request $request): View
    {
        $bukuList = Buku::with('kategori')->orderBy('judul_buku')->get();
        $selectedBukuId = $request->integer('id_buku');

        return view('transaksi_keluar.create', compact('bukuList', 'selectedBukuId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_buku' => ['required', 'exists:buku,id_buku'],
            'no_referensi' => ['required', 'string', 'max:60'],
            'jenis_keluar' => ['required', Rule::in(['penjualan', 'retur', 'rusak'])],
            'jumlah_keluar' => ['required', 'integer', 'min:1'],
            'tanggal_keluar' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ], [
            'id_buku.required' => 'Judul buku / ISBN wajib dipilih.',
            'no_referensi.required' => 'Nomor referensi / nota wajib diisi.',
            'jenis_keluar.required' => 'Jenis pengeluaran stok wajib dipilih.',
            'jumlah_keluar.required' => 'Jumlah eksemplar keluar wajib diisi.',
            'jumlah_keluar.min' => 'Jumlah barang keluar harus lebih dari 0.',
            'tanggal_keluar.required' => 'Tanggal transaksi wajib diisi.',
        ]);

        $tanggalInput = $validated['tanggal_keluar'];
        $timestamp = strlen($tanggalInput) === 10
            ? Carbon::parse($tanggalInput . ' ' . now()->format('H:i:s'))
            : Carbon::parse($tanggalInput);

        $bukuUpdated = DB::transaction(function () use ($validated, $timestamp) {
            $buku = Buku::where('id_buku', $validated['id_buku'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($validated['jumlah_keluar'] > $buku->stok) {
                throw ValidationException::withMessages([
                    'jumlah_keluar' => 'Stok buku tidak mencukupi untuk transaksi keluar (stok tersedia: ' . $buku->stok . ' eks).',
                ]);
            }

            TransaksiKeluar::create([
                'id_buku' => $buku->id_buku,
                'id_user' => Auth::id(),
                'no_referensi' => $validated['no_referensi'],
                'jenis_keluar' => $validated['jenis_keluar'],
                'jumlah_keluar' => $validated['jumlah_keluar'],
                'tanggal_keluar' => $timestamp,
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            $buku->stok -= $validated['jumlah_keluar'];
            $buku->save();

            return $buku;
        });

        $redirect = redirect()->route('transaksi-keluar.index')
            ->with('success', 'Transaksi keluar berhasil dicatat. Stok "' . $bukuUpdated->judul_buku . '" berkurang -' . $validated['jumlah_keluar'] . ' menjadi ' . $bukuUpdated->stok . ' eks.');

        if ($bukuUpdated->isStokMenipis()) {
            $redirect->with('warning', 'Peringatan Stok Minimum: "' . $bukuUpdated->judul_buku . '" tersisa ' . $bukuUpdated->stok . ' eks (batas minimum ' . $bukuUpdated->stok_minimum . ' eks). Segera lakukan restock!');
        }

        return $redirect;
    }

    public function destroy(TransaksiKeluar $transaksiKeluar): RedirectResponse
    {
        DB::transaction(function () use ($transaksiKeluar) {
            $buku = Buku::where('id_buku', $transaksiKeluar->id_buku)
                ->lockForUpdate()
                ->firstOrFail();

            $buku->stok += $transaksiKeluar->jumlah_keluar;
            $buku->save();

            $transaksiKeluar->delete();
        });

        return redirect()->route('transaksi-keluar.index')
            ->with('success', 'Transaksi barang keluar berhasil dikoreksi dan saldo stok telah dikembalikan.');
    }
}
