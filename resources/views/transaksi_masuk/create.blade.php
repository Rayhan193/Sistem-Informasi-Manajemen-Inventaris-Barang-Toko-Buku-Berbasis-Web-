@extends('layouts.app')

@section('title', 'Tambah Transaksi Barang Masuk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1">Catat Transaksi Barang Masuk (Restock)</h2>
        <p class="text-muted small mb-0">Pilih buku dan masukkan jumlah eksemplar yang diterima dari distributor atau penerbit.</p>
    </div>
    <a href="{{ route('transaksi-masuk.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="card card-panel">
            <div class="card-body p-4">
                <form action="{{ route('transaksi-masuk.store') }}" method="POST">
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
                                        [{{ $buku->isbn }}] {{ $buku->judul_buku }} (Stok: {{ $buku->stok }} | Rak: {{ $buku->kategori?->kode_rak ?? '-' }})
                                    </option>
                                @endforeach
                            </select>
                            @error('id_buku')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="no_faktur" class="form-label fw-semibold small">Nomor Faktur / Surat Jalan <span class="text-danger">*</span></label>
                            <input type="text" id="no_faktur" name="no_faktur" value="{{ old('no_faktur', 'FKT-' . now()->format('Ymd-His')) }}"
                                   class="form-control @error('no_faktur') is-invalid @enderror" required>
                            @error('no_faktur')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="nama_supplier" class="form-label fw-semibold small">Nama Supplier / Distributor <span class="text-danger">*</span></label>
                            <input type="text" id="nama_supplier" name="nama_supplier" value="{{ old('nama_supplier') }}"
                                   class="form-control @error('nama_supplier') is-invalid @enderror" placeholder="Contoh: PT Gramedia Pustaka Utama" required>
                            @error('nama_supplier')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="jumlah_masuk" class="form-label fw-semibold small">Jumlah Masuk (Eksemplar) <span class="text-danger">*</span></label>
                            <input type="number" id="jumlah_masuk" name="jumlah_masuk" min="1" value="{{ old('jumlah_masuk', 1) }}"
                                   class="form-control @error('jumlah_masuk') is-invalid @enderror" required>
                            @error('jumlah_masuk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="tanggal_masuk" class="form-label fw-semibold small">Tanggal &amp; Waktu Masuk <span class="text-danger">*</span></label>
                            <input type="datetime-local" id="tanggal_masuk" name="tanggal_masuk"
                                   value="{{ old('tanggal_masuk', now()->format('Y-m-d\TH:i')) }}"
                                   class="form-control @error('tanggal_masuk') is-invalid @enderror" required>
                            @error('tanggal_masuk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label for="keterangan" class="form-label fw-semibold small">Keterangan</label>
                            <textarea id="keterangan" name="keterangan" rows="2" class="form-control"
                                      placeholder="Catatan penerimaan barang (opsional)">{{ old('keterangan') }}</textarea>
                        </div>
                    </div>

                    <div class="mt-4 d-flex justify-content-end gap-2">
                        <a href="{{ route('transaksi-masuk.index') }}" class="btn btn-light border">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>Simpan Transaksi Masuk
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-4">
        <div class="card card-panel">
            <div class="card-header bg-white fw-bold small text-uppercase text-muted py-3">
                <i class="bi bi-info-circle me-1 text-primary"></i>Pratinjau Saldo Stok
            </div>
            <div class="card-body">
                <div class="mb-2 small text-muted">ISBN: <span id="infoIsbn" class="fw-semibold text-dark font-monospace">-</span></div>
                <div class="mb-2 small text-muted">Lokasi Rak: <span id="infoRak" class="badge bg-light text-dark border">-</span></div>
                <hr>
                <div class="d-flex justify-content-between mb-2">
                    <span class="small text-muted">Stok Saat Ini</span>
                    <span id="infoStok" class="fw-bold">-</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="small text-muted">Penambahan</span>
                    <span id="infoTambah" class="fw-bold text-success">+0</span>
                </div>
                <div class="d-flex justify-content-between pt-2 border-top">
                    <span class="fw-semibold">Estimasi Stok Akhir</span>
                    <span id="infoAkhir" class="fw-bold fs-5 text-primary">-</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function updatePreviewMasuk() {
        const select = document.getElementById('id_buku');
        const opt = select.options[select.selectedIndex];
        const qty = parseInt(document.getElementById('jumlah_masuk').value || '0', 10);

        if (!opt || !opt.value) {
            document.getElementById('infoIsbn').textContent = '-';
            document.getElementById('infoRak').textContent = '-';
            document.getElementById('infoStok').textContent = '-';
            document.getElementById('infoTambah').textContent = '+0';
            document.getElementById('infoAkhir').textContent = '-';
            return;
        }

        const stok = parseInt(opt.dataset.stok || '0', 10);
        document.getElementById('infoIsbn').textContent = opt.dataset.isbn;
        document.getElementById('infoRak').textContent = opt.dataset.rak;
        document.getElementById('infoStok').textContent = stok + ' eks';
        document.getElementById('infoTambah').textContent = '+' + Math.max(qty, 0) + ' eks';
        document.getElementById('infoAkhir').textContent = (stok + Math.max(qty, 0)) + ' eks';
    }

    document.getElementById('id_buku').addEventListener('change', updatePreviewMasuk);
    document.getElementById('jumlah_masuk').addEventListener('input', updatePreviewMasuk);
    updatePreviewMasuk();
</script>
@endpush
