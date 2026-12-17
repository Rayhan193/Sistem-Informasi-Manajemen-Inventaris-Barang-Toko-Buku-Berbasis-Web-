@extends('layouts.app')

@section('title', 'Dashboard & Monitoring Stok')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h2 class="h4 fw-bold mb-1 text-dark">Dashboard &amp; Monitoring Stok Real-Time</h2>
        <p class="text-muted small mb-0">Ringkasan ketersediaan koleksi buku, peringatan stok minimum, dan mutasi terbaru.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('transaksi-masuk.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i>Barang Masuk
        </a>
        <a href="{{ route('transaksi-keluar.create') }}" class="btn btn-outline-danger btn-sm">
            <i class="bi bi-dash-circle me-1"></i>Barang Keluar
        </a>
    </div>
</div>

{{-- 4 KPI Cards (Gambar 3.8) --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card kpi-card h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Total Judul Buku</div>
                    <div class="fs-3 fw-bold text-dark mt-1">{{ number_format($totalJudul, 0, ',', '.') }} Judul</div>
                </div>
                <div class="kpi-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-journals"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card kpi-card h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Total Eksemplar</div>
                    <div class="fs-3 fw-bold text-success mt-1">{{ number_format($totalEksemplar, 0, ',', '.') }} Eks</div>
                </div>
                <div class="kpi-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-stack"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card kpi-card h-100 {{ $stokMenipisCount > 0 ? 'border border-warning' : '' }}">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Stok Menipis</div>
                    <div class="fs-3 fw-bold {{ $stokMenipisCount > 0 ? 'text-warning' : 'text-secondary' }} mt-1">
                        {{ number_format($stokMenipisCount, 0, ',', '.') }} Judul
                    </div>
                </div>
                <div class="kpi-icon bg-warning bg-opacity-25 text-warning">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card kpi-card h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold">Transaksi Hari Ini</div>
                    <div class="fs-3 fw-bold text-info mt-1">{{ number_format($transaksiHariIni, 0, ',', '.') }} Mutasi</div>
                </div>
                <div class="kpi-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-arrow-left-right"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Banner Peringatan Stok Minimum (FR-07 & Gambar 3.8) --}}
@if ($stokMenipisCount > 0)
    <div class="alert alert-warning border-warning shadow-sm mb-4" role="alert">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <div class="fw-bold text-dark">
                <i class="bi bi-bell-fill text-danger me-1"></i>
                PERINGATAN STOK MINIMUM: {{ $stokMenipisCount }} judul buku mencapai batas minimum stok (&le; stok_minimum). Segera lakukan restock!
            </div>
            <a href="{{ route('buku.index', ['status' => 'menipis']) }}" class="btn btn-sm btn-warning fw-semibold">
                Lihat Semua Stok Menipis
            </a>
        </div>
        <div class="d-flex flex-wrap gap-2">
            @foreach ($bukuStokMenipis->take(6) as $alertBuku)
                <a href="{{ route('transaksi-masuk.create', ['id_buku' => $alertBuku->id_buku]) }}"
                   class="badge text-decoration-none {{ $alertBuku->stok <= 0 ? 'bg-danger' : 'bg-dark text-warning' }} px-2 py-2">
                    {{ $alertBuku->judul_buku }} (Stok: {{ $alertBuku->stok }} / Min: {{ $alertBuku->stok_minimum }}) &rarr; + Restock
                </a>
            @endforeach
        </div>
    </div>
@else
    <div class="alert alert-success d-flex align-items-center gap-2 mb-4" role="alert">
        <i class="bi bi-shield-check fs-5"></i>
        <div>Semua stok judul buku berada di atas ambang batas stok minimum.</div>
    </div>
@endif

<div class="row g-4">
    {{-- Tabel Monitoring Inventaris --}}
    <div class="col-12 col-xl-7">
        <div class="card card-panel h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0 fw-bold fs-6">
                    <i class="bi bi-clipboard-data me-1 text-primary"></i>Tabel Monitoring Inventaris
                </h5>
                <a href="{{ route('buku.index') }}" class="btn btn-sm btn-outline-primary">Katalog Lengkap</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ISBN</th>
                            <th>Judul Buku</th>
                            <th>Rak</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Min</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bukuMonitoring as $buku)
                            @php $statusStok = $buku->cekStokMin(); @endphp
                            <tr>
                                <td class="small font-monospace">{{ $buku->isbn }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $buku->judul_buku }}</div>
                                    <div class="small text-muted">{{ $buku->kategori?->nama_kategori ?? '-' }}</div>
                                </td>
                                <td><span class="badge bg-light text-dark border">{{ $buku->kategori?->kode_rak ?? '-' }}</span></td>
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
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada data buku terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Riwayat Mutasi Terbaru --}}
    <div class="col-12 col-xl-5">
        <div class="card card-panel h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0 fw-bold fs-6">
                    <i class="bi bi-clock-history me-1 text-primary"></i>Riwayat Mutasi Terbaru
                </h5>
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('laporan.index') }}" class="btn btn-sm btn-outline-secondary">Lihat Laporan</a>
                @endif
            </div>
            <div class="list-group list-group-flush">
                @forelse ($mutasiTerbaru as $mutasi)
                    <div class="list-group-item py-3">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    @if ($mutasi->tipe === 'masuk')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">
                                            <i class="bi bi-arrow-down-left me-1"></i>Masuk +{{ $mutasi->jumlah }}
                                        </span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                            <i class="bi bi-arrow-up-right me-1"></i>Keluar -{{ $mutasi->jumlah }}
                                        </span>
                                    @endif
                                    <span class="small font-monospace text-muted">{{ $mutasi->referensi }}</span>
                                </div>
                                <div class="fw-semibold small text-dark">{{ $mutasi->buku?->judul_buku ?? '-' }}</div>
                                <div class="small text-muted">{{ $mutasi->detail }} &bull; Petugas: {{ $mutasi->petugas }}</div>
                            </div>
                            <div class="text-end small text-muted text-nowrap">
                                {{ $mutasi->waktu->format('d/m/Y') }}<br>
                                <span class="fw-semibold">{{ $mutasi->waktu->format('H:i') }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-4 text-center text-muted">Belum ada transaksi mutasi barang.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
