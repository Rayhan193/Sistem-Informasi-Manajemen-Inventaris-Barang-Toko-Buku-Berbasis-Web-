<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\TransaksiMasuk;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TransaksiMasukController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->input('q', ''));
        $tanggalAwal = $request->input('tanggal_awal');
        $tanggalAkhir = $request->input('tanggal_akhir');

        $query = TransaksiMasuk::with(['buku.kategori', 'user']);

        if ($keyword !== '') {
            $query->where(function ($q) use ($keyword) {
                $q->where('no_faktur', 'like', "%{$keyword}%")
                    ->orWhere('nama_supplier', 'like', "%{$keyword}%")
                    ->orWhereHas('buku', function ($bq) use ($keyword) {
                        $bq->where('isbn', 'like', "%{$keyword}%")
                            ->orWhere('judul_buku', 'like', "%{$keyword}%");
                    });
            });
        }

        if ($tanggalAwal) {
            $query->whereDate('tanggal_masuk', '>=', $tanggalAwal);
        }

        if ($tanggalAkhir) {
            $query->whereDate('tanggal_masuk', '<=', $tanggalAkhir);
        }

        $totalEksemplarMasuk = (clone $query)->sum('jumlah_masuk');
        $transaksiList = $query->orderByDesc('tanggal_masuk')
            ->orderByDesc('id_masuk')
            ->paginate(15)
            ->withQueryString();

        return view('transaksi_masuk.index', compact(
            'transaksiList',
            'totalEksemplarMasuk',
            'keyword',
            'tanggalAwal',
            'tanggalAkhir'
        ));
    }

    public function create(Request $request): View
    {
        $bukuList = Buku::with('kategori')->orderBy('judul_buku')->get();
        $selectedBukuId = $request->integer('id_buku');

        return view('transaksi_masuk.create', compact('bukuList', 'selectedBukuId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_buku' => ['required', 'exists:buku,id_buku'],
            'no_faktur' => ['required', 'string', 'max:60'],
            'nama_supplier' => ['required', 'string', 'max:150'],
            'jumlah_masuk' => ['required', 'integer', 'min:1'],
            'tanggal_masuk' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ], [
            'id_buku.required' => 'Judul buku / ISBN wajib dipilih.',
            'no_faktur.required' => 'Nomor faktur wajib diisi.',
            'nama_supplier.required' => 'Nama supplier / penerbit wajib diisi.',
            'jumlah_masuk.required' => 'Jumlah eksemplar masuk wajib diisi.',
            'jumlah_masuk.min' => 'Jumlah barang masuk harus lebih dari 0.',
            'tanggal_masuk.required' => 'Tanggal transaksi wajib diisi.',
        ]);

        $tanggalInput = $validated['tanggal_masuk'];
        $timestamp = strlen($tanggalInput) === 10
            ? Carbon::parse($tanggalInput . ' ' . now()->format('H:i:s'))
            : Carbon::parse($tanggalInput);

        $bukuUpdated = DB::transaction(function () use ($validated, $timestamp) {
            $buku = Buku::where('id_buku', $validated['id_buku'])
                ->lockForUpdate()
                ->firstOrFail();

            TransaksiMasuk::create([
                'id_buku' => $buku->id_buku,
                'id_user' => Auth::id(),
                'no_faktur' => $validated['no_faktur'],
                'nama_supplier' => $validated['nama_supplier'],
                'jumlah_masuk' => $validated['jumlah_masuk'],
                'tanggal_masuk' => $timestamp,
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            $buku->stok += $validated['jumlah_masuk'];
            $buku->save();

            return $buku;
        });

        return redirect()->route('transaksi-masuk.index')
            ->with('success', 'Transaksi masuk berhasil dicatat. Stok "' . $bukuUpdated->judul_buku . '" bertambah +' . $validated['jumlah_masuk'] . ' menjadi ' . $bukuUpdated->stok . ' eks.');
    }

    public function destroy(TransaksiMasuk $transaksiMasuk): RedirectResponse
    {
        try {
            DB::transaction(function () use ($transaksiMasuk) {
                $buku = Buku::where('id_buku', $transaksiMasuk->id_buku)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($buku->stok < $transaksiMasuk->jumlah_masuk) {
                    throw ValidationException::withMessages([
                        'stok' => 'Koreksi dibatalkan: stok buku saat ini (' . $buku->stok . ' eks) lebih kecil dari jumlah transaksi yang akan dibatalkan (' . $transaksiMasuk->jumlah_masuk . ' eks).',
                    ]);
                }

                $buku->stok -= $transaksiMasuk->jumlah_masuk;
                $buku->save();

                $transaksiMasuk->delete();
            });
        } catch (ValidationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first());
        }

        return redirect()->route('transaksi-masuk.index')
            ->with('success', 'Transaksi barang masuk berhasil dikoreksi dan saldo stok telah disesuaikan.');
    }
}
