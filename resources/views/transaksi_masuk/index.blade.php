@extends('layouts.app')

@section('title', 'Transaksi Barang Masuk (Restock)')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h2 class="h4 fw-bold mb-1">Transaksi Barang Masuk (Restock Supplier)</h2>
        <p class="text-muted small mb-0">Pencatatan penerimaan buku dari penerbit/distributor dengan pembaruan stok otomatis dan stempel waktu.</p>
    </div>
    <a href="{{ route('transaksi-masuk.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Tambah Transaksi Masuk
    </a>
</div>

{{-- Filter --}}
<div class="card card-panel mb-4">
    <div class="card-body">
        <form action="{{ route('transaksi-masuk.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label small fw-semibold mb-1">Cari No Faktur / Supplier / Buku / ISBN</label>
                <input type="text" name="q" value="{{ $keyword }}" class="form-control" placeholder="Cari faktur, supplier, atau judul...">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small fw-semibold mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_awal" value="{{ $tanggalAwal }}" class="form-control">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label small fw-semibold mb-1">Sampai Tanggal</label>
                <input type="date" name="tanggal_akhir" value="{{ $tanggalAkhir }}" class="form-control">
            </div>
            <div class="col-12 col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-funnel me-1"></i>Filter</button>
                @if ($keyword !== '' || $tanggalAwal || $tanggalAkhir)
                    <a href="{{ route('transaksi-masuk.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-arrow-counterclockwise"></i></a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card card-panel">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <span class="fw-bold small text-uppercase text-muted">Riwayat Barang Masuk ({{ $transaksiList->total() }} Transaksi)</span>
        <span class="badge bg-success-subtle text-success border border-success-subtle fs-6">
            Total Masuk: +{{ number_format($totalEksemplarMasuk, 0, ',', '.') }} Eks
        </span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Waktu Transaksi</th>
                    <th>No Faktur</th>
                    <th>Buku &amp; ISBN</th>
                    <th>Supplier</th>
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
                            <div class="fw-semibold">{{ $trx->tanggal_masuk->format('d/m/Y') }}</div>
                            <div class="text-muted">{{ $trx->tanggal_masuk->format('H:i:s') }}</div>
                        </td>
                        <td class="font-monospace small">{{ $trx->no_faktur }}</td>
                        <td>
                            <div class="fw-semibold">{{ $trx->buku?->judul_buku ?? '-' }}</div>
                            <div class="small text-muted">ISBN: {{ $trx->buku?->isbn ?? '-' }} &bull; Rak: {{ $trx->buku?->kategori?->kode_rak ?? '-' }}</div>
                        </td>
                        <td class="small">{{ $trx->nama_supplier }}</td>
                        <td class="text-center">
                            <span class="badge bg-success">+{{ $trx->jumlah_masuk }}</span>
                        </td>
                        <td class="small">{{ $trx->user?->nama_lengkap ?? '-' }}</td>
                        <td class="small text-muted">{{ $trx->keterangan ?? '-' }}</td>
                        @if (auth()->user()->isAdmin())
                            <td class="text-center">
                                <form action="{{ route('transaksi-masuk.destroy', $trx) }}" method="POST"
                                      onsubmit="return confirm('Koreksi/batalkan transaksi ini? Stok buku akan dikurangi kembali sebesar {{ $trx->jumlah_masuk }} eks.')">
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
                            Belum ada transaksi barang masuk.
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
