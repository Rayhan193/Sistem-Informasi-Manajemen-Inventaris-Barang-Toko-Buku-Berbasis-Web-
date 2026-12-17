@extends('layouts.app')

@section('title', 'Tambah Transaksi Barang Keluar')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1">Catat Transaksi Barang Keluar</h2>
        <p class="text-muted small mb-0">Catat penjualan, retur ke supplier, atau buku rusak dengan validasi saldo stok real-time.</p>
    </div>
    <a href="{{ route('transaksi-keluar.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="card card-panel">
            <div class="card-body p-4">
                <form action="{{ route('transaksi-keluar.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="id_buku" class="form-label fw-semibold small">Pilih Judul Buku / ISBN <span class="text-danger">*</span></label>
                            <select id="id_buku" name="id_buku" class="form-select @error('id_buku') is-invalid @enderror" required>
                                <option value="">-- Pilih Buku --</option>
                                @foreach ($bukuList as $buku)
                                    <option value="{{ $buku->id_buku }}"
                                            data-isbn="{{ $buku->isbn }}"
                                            data-rak="{{ $buku->kategori?->kode_rak ?? '-' }}"
                                            data-stok="{{ $buku->stok }}"
                                            data-min="{{ $buku->stok_minimum }}"
                                            {{ (string) old('id_buku', $selectedBukuId) === (string) $buku->id_buku ? 'selected' : '' }}>
                                        [{{ $buku->isbn }}] {{ $buku->judul_buku }} (Tersedia: {{ $buku->stok }} eks | Rak: {{ $buku->kategori?->kode_rak ?? '-' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('id_buku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="no_referensi" class="form-label fw-semibold small">Nomor Referensi / Nota <span class="text-danger">*</span></label>
                            <input type="text" id="no_referensi" name="no_referensi" value="{{ old('no_referensi', 'OUT-' . now()->format('Ymd-His')) }}"
                                   class="form-control @error('no_referensi') is-invalid @enderror" required>
                            @error('no_referensi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="jenis_keluar" class="form-label fw-semibold small">Jenis Keluar <span class="text-danger">*</span></label>
                            <select id="jenis_keluar" name="jenis_keluar" class="form-select @error('jenis_keluar') is-invalid @enderror" required>
                                <option value="penjualan" {{ old('jenis_keluar', 'penjualan') === 'penjualan' ? 'selected' : '' }}>Penjualan</option>
                                <option value="retur" {{ old('jenis_keluar') === 'retur' ? 'selected' : '' }}>Retur ke Supplier</option>
                                <option value="rusak" {{ old('jenis_keluar') === 'rusak' ? 'selected' : '' }}>Rusak / Cacat</option>
                            </select>
                            @error('jenis_keluar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="jumlah_keluar" class="form-label fw-semibold small">Jumlah Keluar (Eksemplar) <span class="text-danger">*</span></label>
                            <input type="number" id="jumlah_keluar" name="jumlah_keluar" min="1" value="{{ old('jumlah_keluar', 1) }}"
                                   class="form-control @error('jumlah_keluar') is-invalid @enderror" required>
                            @error('jumlah_keluar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="tanggal_keluar" class="form-label fw-semibold small">Tanggal &amp; Waktu Keluar <span class="text-danger">*</span></label>
                            <input type="datetime-local" id="tanggal_keluar" name="tanggal_keluar"
                                   value="{{ old('tanggal_keluar', now()->format('Y-m-d\TH:i')) }}"
                                   class="form-control @error('tanggal_keluar') is-invalid @enderror" required>
                            @error('tanggal_keluar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label for="keterangan" class="form-label fw-semibold small">Keterangan</label>
                            <textarea id="keterangan" name="keterangan" rows="2" class="form-control"
                                      placeholder="Catatan transaksi keluar (opsional)">{{ old('keterangan') }}</textarea>
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <a href="{{ route('transaksi-keluar.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-check-circle me-1"></i>Simpan Transaksi Keluar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card card-panel">
            <div class="card-header bg-white fw-bold small text-uppercase text-muted py-3">
                <i class="bi bi-shield-check me-1 text-danger"></i>Validasi Saldo Stok
            </div>
            <div class="card-body">
                <div class="mb-2 small text-muted">ISBN: <span id="infoIsbn" class="fw-semibold text-dark font-monospace">-</span></div>
                <div class="mb-2 small text-muted">Lokasi Rak: <span id="infoRak" class="badge bg-light text-dark border">-</span></div>
                <hr>
                <div class="d-flex justify-content-between mb-2">
                    <span class="small text-muted">Stok Tersedia</span>
                    <span id="infoStok" class="fw-bold">-</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="small text-muted">Jumlah Keluar</span>
                    <span id="infoKeluar" class="fw-bold text-danger">-0</span>
                </div>
                <div class="d-flex justify-content-between pt-2 border-top mb-3">
                    <span class="fw-semibold">Sisa Stok</span>
                    <span id="infoSisa" class="fw-bold fs-5">-</span>
                </div>
                <div id="stokWarningBox" class="alert alert-danger small py-2 mb-0 d-none">
                    <i class="bi bi-exclamation-octagon-fill me-1"></i>
                    Jumlah keluar melebihi stok tersedia!
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function updatePreviewKeluar() {
        const select = document.getElementById('id_buku');
        const opt = select.options[select.selectedIndex];
        const qty = parseInt(document.getElementById('jumlah_keluar').value || '0', 10);
        const warningBox = document.getElementById('stokWarningBox');
        const infoSisa = document.getElementById('infoSisa');

        if (!opt || !opt.value) {
            document.getElementById('infoIsbn').textContent = '-';
            document.getElementById('infoRak').textContent = '-';
            document.getElementById('infoStok').textContent = '-';
            document.getElementById('infoKeluar').textContent = '-0';
            infoSisa.textContent = '-';
            warningBox.classList.add('d-none');
            return;
        }

        const stok = parseInt(opt.dataset.stok || '0', 10);
        const min = parseInt(opt.dataset.min || '5', 10);
        const sisa = stok - Math.max(qty, 0);

        document.getElementById('infoIsbn').textContent = opt.dataset.isbn;
        document.getElementById('infoRak').textContent = opt.dataset.rak;
        document.getElementById('infoStok').textContent = stok + ' eks';
        document.getElementById('infoKeluar').textContent = '-' + Math.max(qty, 0) + ' eks';
        infoSisa.textContent = sisa + ' eks';

        if (sisa < 0) {
            infoSisa.className = 'fw-bold fs-5 text-danger';
            warningBox.classList.remove('d-none');
        } else if (sisa <= min) {
            infoSisa.className = 'fw-bold fs-5 text-warning';
            warningBox.classList.add('d-none');
        } else {
            infoSisa.className = 'fw-bold fs-5 text-success';
            warningBox.classList.add('d-none');
        }
    }

    document.getElementById('id_buku').addEventListener('change', updatePreviewKeluar);
    document.getElementById('jumlah_keluar').addEventListener('input', updatePreviewKeluar);
    updatePreviewKeluar();
</script>
@endpush
