<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BukuController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        $keyword = trim((string) $request->input('q', ''));
        $kategoriId = $request->input('kategori');
        $status = $request->input('status');

        $query = Buku::with('kategori')->cari($keyword);

        if ($kategoriId) {
            $query->where('id_kategori', $kategoriId);
        }

        if ($status === 'menipis') {
            $query->whereColumn('stok', '<=', 'stok_minimum');
        } elseif ($status === 'habis') {
            $query->where('stok', '<=', 0);
        } elseif ($status === 'aman') {
            $query->whereColumn('stok', '>', 'stok_minimum');
        }

        $bukuList = $query
            ->orderByRaw('CASE WHEN stok <= stok_minimum THEN 0 ELSE 1 END ASC')
            ->orderBy('judul_buku')
            ->paginate(15)
            ->withQueryString();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'data' => $bukuList->items(),
                'total' => $bukuList->total(),
            ]);
        }

        $kategoriList = Kategori::orderBy('nama_kategori')->get();

        return view('buku.index', compact('bukuList', 'kategoriList', 'keyword', 'kategoriId', 'status'));
    }

    public function create(): View
    {
        $kategoriList = Kategori::orderBy('kode_rak')->orderBy('nama_kategori')->get();

        return view('buku.create', compact('kategoriList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateBuku($request);

        Buku::create($validated);

        return redirect()->route('buku.index')
            ->with('success', 'Data buku "' . $validated['judul_buku'] . '" berhasil ditambahkan ke katalog.');
    }

    public function edit(Buku $buku): View
    {
        $kategoriList = Kategori::orderBy('kode_rak')->orderBy('nama_kategori')->get();

        return view('buku.edit', compact('buku', 'kategoriList'));
    }

    public function update(Request $request, Buku $buku): RedirectResponse
    {
        $validated = $this->validateBuku($request, $buku->id_buku);

        $buku->update($validated);

        return redirect()->route('buku.index')
            ->with('success', 'Data buku "' . $buku->judul_buku . '" berhasil diperbarui.');
    }

    public function destroy(Buku $buku): RedirectResponse
    {
        if ($buku->transaksiMasuk()->exists() || $buku->transaksiKeluar()->exists()) {
            return back()->with('error', 'Buku "' . $buku->judul_buku . '" tidak dapat dihapus karena sudah memiliki riwayat transaksi mutasi.');
        }

        $judul = $buku->judul_buku;
        $buku->delete();

        return redirect()->route('buku.index')
            ->with('success', 'Data buku "' . $judul . '" berhasil dihapus.');
    }

    private function validateBuku(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'isbn' => [
                'required',
                'string',
                'max:30',
                Rule::unique('buku', 'isbn')->ignore($ignoreId, 'id_buku'),
            ],
            'judul_buku' => ['required', 'string', 'max:200'],
            'id_kategori' => ['required', 'exists:kategori,id_kategori'],
            'pengarang' => ['required', 'string', 'max:150'],
            'penerbit' => ['required', 'string', 'max:150'],
            'tahun_terbit' => ['required', 'integer', 'min:1900', 'max:' . (date('Y') + 1)],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'stok_minimum' => ['required', 'integer', 'min:1'],
        ], [
            'isbn.required' => 'Kode ISBN wajib diisi.',
            'isbn.unique' => 'Kode ISBN sudah terdaftar pada data buku lain (duplikasi ISBN ditolak).',
            'judul_buku.required' => 'Judul buku wajib diisi.',
            'id_kategori.required' => 'Kategori dan lokasi rak wajib dipilih.',
            'stok.min' => 'Stok awal tidak boleh bernilai negatif.',
            'stok_minimum.min' => 'Batas stok minimum minimal bernilai 1.',
        ]);
    }
}
