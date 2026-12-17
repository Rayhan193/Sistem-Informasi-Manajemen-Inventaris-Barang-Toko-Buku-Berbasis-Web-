@extends('layouts.app')

@section('title', 'Laporan Inventaris & Mutasi Stok')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h2 class="h4 fw-bold mb-1">Laporan Inventaris &amp; Rekapitulasi Mutasi</h2>
        <p class="text-muted small mb-0">Filter laporan stok dan mutasi barang berdasarkan rentang tanggal serta ekspor ke PDF atau Excel (.xlsx).</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('laporan.export-pdf', ['tanggal_awal' => $tanggalAwal, 'tanggal_akhir' => $tanggalAkhir, 'id_kategori' => $kategoriId]) }}"
           class="btn btn-danger btn-sm">
            <i class="bi bi-file-earmark-pdf me-1"></i>Ekspor PDF
        </a>
        <a href="{{ route('laporan.export-excel', ['tanggal_awal' => $tanggalAwal, 'tanggal_akhir' => $tanggalAkhir, 'id_kategori' => $kategoriId]) }}"
           class="btn btn-success btn-sm">
            <i class="bi bi-file-earmark-excel me-1"></i>Ekspor Excel (.xlsx)
        </a>
    </div>
</div>

{{-- Filter Periode --}}
<div class="card card-panel mb-4">
    <div class="card-body">
        <form action="{{ route('laporan.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-12 col-sm-6 col-md-3">
                <label for="tanggal_awal" class="form-label small fw-semibold mb-1">Tanggal Awal</label>
                <input type="date" id="tanggal_awal" name="tanggal_awal" value="{{ $tanggalAwal }}" class="form-control" required>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <label for="tanggal_akhir" class="form-label small fw-semibold mb-1">Tanggal Akhir</label>
                <input type="date" id="tanggal_akhir" name="tanggal_akhir" value="{{ $tanggalAkhir }}" class="form-control" required>
            </div>
            <div class="col-12 col-md-4">
                <label for="id_kategori" class="form-label small fw-semibold mb-1">Filter Kategori</label>
                <select id="id_kategori" name="id_kategori" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoriList as $kat)
                        <option value="{{ $kat->id_kategori }}" {{ (string) $kategoriId === (string) $kat->id_kategori ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }} ({{ $kat->kode_rak }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-funnel me-1"></i>Tampilkan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Ringkasan Laporan --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card kpi-card h-100">
            <div class="card-body">
                <div class="small text-muted fw-semibold">Total Barang Masuk</div>
                <div class="fs-4 fw-bold text-success mt-1">+{{ number_format($ringkasan['total_masuk_eksemplar'], 0, ',', '.') }} Eks</div>
                <div class="small text-muted">{{ $ringkasan['total_masuk_transaksi'] }} transaksi</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card kpi-card h-100">
            <div class="card-body">
                <div class="small text-muted fw-semibold">Total Barang Keluar</div>
                <div class="fs-4 fw-bold text-danger mt-1">-{{ number_format($ringkasan['total_keluar_eksemplar'], 0, ',', '.') }} Eks</div>
                <div class="small text-muted">{{ $ringkasan['total_keluar_transaksi'] }} transaksi</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card kpi-card h-100">
            <div class="card-body">
                <div class="small text-muted fw-semibold">Saldo Stok Saat Ini</div>
                <div class="fs-4 fw-bold text-primary mt-1">{{ number_format($ringkasan['total_stok_eksemplar'], 0, ',', '.') }} Eks</div>
                <div class="small text-muted">{{ $ringkasan['total_judul_buku'] }} judul ({{ $ringkasan['stok_menipis'] }} menipis)</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="card kpi-card h-100">
            <div class="card-body">
                <div class="small text-muted fw-semibold">Estimasi Nilai Aset (Beli)</div>
                <div class="fs-4 fw-bold text-dark mt-1">Rp {{ number_format($ringkasan['nilai_aset_beli'], 0, ',', '.') }}</div>
                <div class="small text-muted">Valuasi persediaan</div>
            </div>
        </div>
    </div>
</div>

{{-- Tab Mutasi & Stok --}}
<ul class="nav nav-tabs mb-3" id="laporanTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active fw-semibold" id="mutasi-tab" data-bs-toggle="tab" data-bs-target="#mutasi-pane" type="button" role="tab">
            Rekapitulasi Mutasi ({{ $mutasi->count() }})
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link fw-semibold" id="stok-tab" data-bs-toggle="tab" data-bs-target="#stok-pane" type="button" role="tab">
            Posisi Stok Inventaris ({{ $stokBuku->count() }})
        </button>
    </li>
</ul>

<div class="tab-content">
    <div class="tab-pane fade show active" id="mutasi-pane" role="tabpanel">
        <div class="card card-panel">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal &amp; Waktu</th>
                            <th>Jenis Mutasi</th>
                            <th>No Faktur / Ref</th>
                            <th>ISBN &amp; Judul Buku</th>
                            <th>Supplier / Jenis Keluar</th>
                            <th class="text-center">Jumlah</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mutasi as $row)
                            <tr>
                                <td class="small text-nowrap">{{ $row->tanggal->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if ($row->jenis_mutasi === 'Barang Masuk')
                                        <span class="badge bg-success">Barang Masuk</span>
                                    @else
                                        <span class="badge bg-danger">Barang Keluar</span>
                                    @endif
                                </td>
                                <td class="font-monospace small">{{ $row->referensi }}</td>
                                <td>
                                    <div class="fw-semibold small">{{ $row->judul_buku }}</div>
                                    <div class="small text-muted">{{ $row->isbn }} &bull; {{ $row->kategori_rak }}</div>
                                </td>
                                <td class="small">{{ $row->pihak_terkait }}</td>
                                <td class="text-center fw-bold">
                                    {{ $row->jenis_mutasi === 'Barang Masuk' ? '+' : '-' }}{{ $row->jumlah }}
                                </td>
                                <td class="small">{{ $row->petugas }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Tidak ada mutasi barang pada periode tanggal ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="stok-pane" role="tabpanel">
        <div class="card card-panel">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ISBN</th>
                            <th>Judul Buku</th>
                            <th>Kategori &amp; Rak</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Min</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Nilai Stok (Beli)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stokBuku as $buku)
                            @php $statusStok = $buku->cekStokMin(); @endphp
                            <tr>
                                <td class="font-monospace small">{{ $buku->isbn }}</td>
                                <td class="fw-semibold small">{{ $buku->judul_buku }}</td>
                                <td class="small">{{ $buku->kategori?->nama_kategori ?? '-' }} ({{ $buku->kategori?->kode_rak ?? '-' }})</td>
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
                                <td class="text-end small">Rp {{ number_format($buku->stok * $buku->harga_beli, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Tidak ada data buku.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
