@extends('layouts.app')

@section('title', 'Transaksi Barang Keluar')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h2 class="h4 fw-bold mb-1">Transaksi Barang Keluar (Penjualan / Retur / Rusak)</h2>
        <p class="text-muted small mb-0">Pencatatan pengeluaran stok buku dengan validasi ketersediaan saldo otomatis.</p>
    </div>
    <a href="{{ route('transaksi-keluar.create') }}" class="btn btn-danger btn-sm">
        <i class="bi bi-dash-circle me-1"></i>Tambah Transaksi Keluar
    </a>
</div>

{{-- Filter --}}
<div class="card card-panel mb-4">
    <div class="card-body">
        <form action="{{ route('transaksi-keluar.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label small fw-semibold mb-1">Cari No Referensi / Buku / ISBN</label>
                <input type="text" name="q" value="{{ $keyword }}" class="form-control" placeholder="Cari no referensi, judul, atau ISBN...">
            </div>
            <div class="col-12 col-md-2">
                <label class="form-label small fw-semibold mb-1">Jenis Keluar</label>
                <select name="jenis_keluar" class="form-select">
                    <option value="">Semua Jenis</option>
                    <option value="penjualan" {{ $jenis === 'penjualan' ? 'selected' : '' }}>Penjualan</option>
                    <option value="retur" {{ $jenis === 'retur' ? 'selected' : '' }}>Retur</option>
                    <option value="rusak" {{ $jenis === 'rusak' ? 'selected' : '' }}>Rusak</option>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_awal" value="{{ $tanggalAwal }}" class="form-control">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
                <input type="date" name="tanggal_akhir" value="{{ $tanggalAkhir }}" class="form-control">
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i>Filter</button>
                @if ($keyword !== '' || $jenis || $tanggalAwal || $tanggalAkhir)
                    <a href="{{ route('transaksi-keluar.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card card-panel">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <span class="fw-bold small text-uppercase text-muted">Riwayat Barang Keluar ({{ $transaksiList->total() }} Transaksi)</span>
        <span class="badge bg-danger-subtle text-danger border border-danger-subtle fs-6">
            Total Keluar: -{{ number_format($totalEksemplarKeluar, 0, ',', '.') }} Eks
        </span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Waktu Transaksi</th>
                    <th>No Referensi</th>
                    <th>Buku &amp; ISBN</th>
                    <th class="text-center">Jenis</th>
                    <th class="text-center">Jumlah</th>
                    <th>Petugas</th>
                    <th>Keterangan</th>
                    @if (auth()->user()->isAdmin())
                        <th class="text-center">Koreksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($transaksiList as $trx)
                    <tr>
                        <td class="small text-nowrap">
                            <div class="fw-semibold">{{ $trx->tanggal_keluar->format('d/m/Y') }}</div>
                            <div class="text-muted">{{ $trx->tanggal_keluar->format('H:i:s') }}</div>
                        </td>
                        <td class="font-monospace small">{{ $trx->no_referensi }}</td>
                        <td>
                            <div class="fw-semibold">{{ $trx->buku?->judul_buku ?? '-' }}</div>
                            <div class="small text-muted">ISBN: {{ $trx->buku?->isbn ?? '-' }} &bull; Rak: {{ $trx->buku?->kategori?->kode_rak ?? '-' }}</div>
                        </td>
                        <td class="text-center">
                            @if ($trx->jenis_keluar === 'penjualan')
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Penjualan</span>
                            @elseif ($trx->jenis_keluar === 'retur')
                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Retur</span>
                            @else
                                <span class="badge bg-dark-subtle text-dark border border-dark-subtle">Rusak</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <span class="badge bg-danger">-{{ $trx->jumlah_keluar }}</span>
                        </td>
                        <td class="small">{{ $trx->user?->nama_lengkap ?? '-' }}</td>
                        <td class="small text-muted">{{ $trx->keterangan ?? '-' }}</td>
                        @if (auth()->user()->isAdmin())
                            <td class="text-center">
                                <form action="{{ route('transaksi-keluar.destroy', $trx) }}" method="POST"
                                      onsubmit="return confirm('Koreksi/batalkan transaksi ini? Stok buku akan dikembalikan sebesar {{ $trx->jumlah_keluar }} eks.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Batalkan / Koreksi">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()->isAdmin() ? 8 : 7 }}" class="text-center py-4 text-muted">
                            Belum ada transaksi barang keluar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($transaksiList->hasPages())
        <div class="card-footer bg-white">
            {{ $transaksiList->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
