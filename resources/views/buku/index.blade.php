@extends('layouts.app')

@section('title', 'Manajemen Data Buku & Katalog')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h2 class="h4 fw-bold mb-1 text-dark">
            {{ auth()->user()->isAdmin() ? 'Manajemen Data Master Buku & Katalog' : 'Katalog Buku & Pencarian Stok Real-Time' }}
        </h2>
        <p class="text-muted small mb-0">Cari buku berdasarkan ISBN, judul, pengarang, penerbit, atau lokasi rak secara real-time.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('transaksi-masuk.create') }}" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-box-arrow-in-down me-1"></i>Barang Masuk
        </a>
        <a href="{{ route('transaksi-keluar.create') }}" class="btn btn-outline-danger btn-sm">
            <i class="bi bi-box-arrow-up me-1"></i>Barang Keluar
        </a>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('buku.create') }}" class="btn btn-success btn-sm">
                <i class="bi bi-plus-lg me-1"></i>Tambah Buku
            </a>
        @endif
    </div>
</div>

{{-- Filter & Pencarian Cepat (FR-06) --}}
<div class="card card-panel mb-4">
    <div class="card-body">
        <form action="{{ route('buku.index') }}" method="GET" id="searchForm" class="row g-2 align-items-end">
            <div class="col-12 col-md-5">
                <label for="q" class="form-label small fw-semibold mb-1">Cari ISBN / Judul / Pengarang / Rak</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="q" id="q" value="{{ $keyword }}" class="form-control"
                           placeholder="Ketik ISBN, judul buku, atau pengarang...">
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <label for="kategori" class="form-label small fw-semibold mb-1">Kategori</label>
                <select name="kategori" id="kategori" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoriList as $kat)
                        <option value="{{ $kat->id_kategori }}" {{ (string) $kategoriId === (string) $kat->id_kategori ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }} ({{ $kat->kode_rak }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-sm-6 col-md-2">
                <label for="status" class="form-label small fw-semibold mb-1">Status Stok</label>
                <select name="status" id="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="menipis" {{ $status === 'menipis' ? 'selected' : '' }}>Stok Menipis / Habis</option>
                    <option value="aman" {{ $status === 'aman' ? 'selected' : '' }}>Stok Aman</option>
                    <option value="habis" {{ $status === 'habis' ? 'selected' : '' }}>Stok Habis (0)</option>
                </select>
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-funnel me-1"></i>Filter
                </button>
                @if ($keyword !== '' || $kategoriId || $status)
                    <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Tabel Katalog Buku (Gambar 4.2) --}}
<div class="card card-panel">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <span class="fw-bold small text-uppercase text-muted">Daftar Koleksi Buku ({{ $bukuList->total() }} Judul)</span>
        @if (auth()->user()->isAdmin())
            <div class="d-flex gap-2">
                <a href="{{ route('laporan.export-pdf') }}" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-file-earmark-pdf me-1"></i>PDF
                </a>
                <a href="{{ route('laporan.export-excel') }}" class="btn btn-sm btn-outline-success">
                    <i class="bi bi-file-earmark-excel me-1"></i>Excel
                </a>
            </div>
        @endif
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th>Kode ISBN</th>
                    <th>Judul Buku &amp; Pengarang</th>
                    <th>Kategori</th>
                    <th class="text-center">Rak</th>
                    <th class="text-end">Harga Jual</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center">Min</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bukuList as $index => $buku)
                    @php $statusStok = $buku->cekStokMin(); @endphp
                    <tr>
                        <td class="text-center text-muted small">{{ $bukuList->firstItem() + $index }}</td>
                        <td class="font-monospace small">{{ $buku->isbn }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $buku->judul_buku }}</div>
                            <div class="small text-muted">{{ $buku->pengarang }} &bull; {{ $buku->penerbit }} ({{ $buku->tahun_terbit }})</div>
                        </td>
                        <td class="small">{{ $buku->kategori?->nama_kategori ?? '-' }}</td>
                        <td class="text-center"><span class="badge bg-light text-dark border">{{ $buku->kategori?->kode_rak ?? '-' }}</span></td>
                        <td class="text-end small">Rp {{ number_format($buku->harga_jual, 0, ',', '.') }}</td>
                        <td class="text-center fw-bold">{{ $buku->stok }}</td>
                        <td class="text-center text-muted">{{ $buku->stok_minimum }}</td>
                        <td class="text-center">
                            @if ($statusStok === 'habis')
                                <span class="badge bg-danger">Stok Habis</span>
                            @elseif ($statusStok === 'menipis')
                                <span class="badge bg-warning text-dark">Stok Menipis</span>
                            @else
                                <span class="badge bg-success">Aman</span>
                            @endif
                        </td>
                        <td class="text-center text-nowrap">
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('transaksi-masuk.create', ['id_buku' => $buku->id_buku]) }}"
                                   class="btn btn-outline-primary" title="Catat Barang Masuk">
                                    <i class="bi bi-plus"></i>
                                </a>
                                <a href="{{ route('transaksi-keluar.create', ['id_buku' => $buku->id_buku]) }}"
                                   class="btn btn-outline-danger" title="Catat Barang Keluar">
                                    <i class="bi bi-dash"></i>
                                </a>
                                @if (auth()->user()->isAdmin())
                                    <a href="{{ route('buku.edit', $buku) }}" class="btn btn-outline-warning" title="Edit Buku">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('buku.destroy', $buku) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus buku &quot;{{ addslashes($buku->judul_buku) }}&quot;?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-secondary" title="Hapus Buku">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-4 d-block mb-1"></i>
                            Tidak ada data buku yang sesuai dengan kriteria pencarian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($bukuList->hasPages())
        <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="small text-muted">
                Menampilkan {{ $bukuList->firstItem() }}–{{ $bukuList->lastItem() }} dari {{ $bukuList->total() }} buku
            </div>
            <div>{{ $bukuList->links('pagination::bootstrap-5') }}</div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('kategori').addEventListener('change', function () {
        document.getElementById('searchForm').submit();
    });
    document.getElementById('status').addEventListener('change', function () {
        document.getElementById('searchForm').submit();
    });
</script>
@endpush
