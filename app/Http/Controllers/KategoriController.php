<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KategoriController extends Controller
{
    public function index(): View
    {
        $kategoriList = Kategori::withCount('buku')
            ->orderBy('kode_rak')
            ->orderBy('nama_kategori')
            ->get();

        return view('kategori.index', compact('kategoriList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
            'kode_rak' => ['required', 'string', 'max:20'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'kode_rak.required' => 'Kode rak wajib diisi.',
        ]);

        $exists = Kategori::where('nama_kategori', $validated['nama_kategori'])
            ->where('kode_rak', $validated['kode_rak'])
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors([
                'nama_kategori' => 'Kombinasi nama kategori dan kode rak tersebut sudah terdaftar.',
            ]);
        }

        Kategori::create($validated);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori "' . $validated['nama_kategori'] . '" (Rak ' . $validated['kode_rak'] . ') berhasil ditambahkan.');
    }

    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
            'kode_rak' => ['required', 'string', 'max:20'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'kode_rak.required' => 'Kode rak wajib diisi.',
        ]);

        $exists = Kategori::where('nama_kategori', $validated['nama_kategori'])
            ->where('kode_rak', $validated['kode_rak'])
            ->where('id_kategori', '!=', $kategori->id_kategori)
            ->exists();

        if ($exists) {
            return back()->withInput()->withErrors([
                'nama_kategori' => 'Kombinasi nama kategori dan kode rak tersebut sudah terdaftar.',
            ]);
        }

        $kategori->update($validated);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori "' . $kategori->nama_kategori . '" berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori): RedirectResponse
    {
        if ($kategori->buku()->exists()) {
            return back()->with('error', 'Kategori "' . $kategori->nama_kategori . '" tidak dapat dihapus karena masih memiliki data buku terkait.');
        }

        $nama = $kategori->nama_kategori;
        $kategori->delete();

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori "' . $nama . '" berhasil dihapus.');
    }
}
