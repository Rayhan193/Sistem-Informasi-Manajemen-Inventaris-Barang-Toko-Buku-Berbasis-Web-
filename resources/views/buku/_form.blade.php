<div class="row g-3">
    <div class="col-12 col-md-4">
        <label for="isbn" class="form-label fw-semibold small">Kode ISBN <span class="text-danger">*</span></label>
        <input type="text" id="isbn" name="isbn" value="{{ old('isbn', $buku->isbn ?? '') }}"
               class="form-control @error('isbn') is-invalid @enderror" placeholder="Contoh: 978-602-03-8912-1" required>
        @error('isbn')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-8">
        <label for="judul_buku" class="form-label fw-semibold small">Judul Buku <span class="text-danger">*</span></label>
        <input type="text" id="judul_buku" name="judul_buku" value="{{ old('judul_buku', $buku->judul_buku ?? '') }}"
               class="form-control @error('judul_buku') is-invalid @enderror" placeholder="Masukkan judul lengkap buku" required>
        @error('judul_buku')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="id_kategori" class="form-label fw-semibold small">Kategori &amp; Lokasi Rak <span class="text-danger">*</span></label>
        <select id="id_kategori" name="id_kategori" class="form-select @error('id_kategori') is-invalid @enderror" required>
            <option value="">-- Pilih Kategori &amp; Kode Rak --</option>
            @foreach ($kategoriList as $kat)
                <option value="{{ $kat->id_kategori }}"
                    {{ (string) old('id_kategori', $buku->id_kategori ?? '') === (string) $kat->id_kategori ? 'selected' : '' }}>
                    {{ $kat->nama_kategori }} (Rak: {{ $kat->kode_rak }})
                </option>
            @endforeach
        </select>
        @error('id_kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="pengarang" class="form-label fw-semibold small">Pengarang <span class="text-danger">*</span></label>
        <input type="text" id="pengarang" name="pengarang" value="{{ old('pengarang', $buku->pengarang ?? '') }}"
               class="form-control @error('pengarang') is-invalid @enderror" placeholder="Nama pengarang / penulis" required>
        @error('pengarang')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="penerbit" class="form-label fw-semibold small">Penerbit <span class="text-danger">*</span></label>
        <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit', $buku->penerbit ?? '') }}"
               class="form-control @error('penerbit') is-invalid @enderror" placeholder="Nama penerbit" required>
        @error('penerbit')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="tahun_terbit" class="form-label fw-semibold small">Tahun Terbit <span class="text-danger">*</span></label>
        <input type="number" id="tahun_terbit" name="tahun_terbit" min="1900" max="{{ date('Y') + 1 }}"
               value="{{ old('tahun_terbit', $buku->tahun_terbit ?? date('Y')) }}"
               class="form-control @error('tahun_terbit') is-invalid @enderror" required>
        @error('tahun_terbit')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-sm-6 col-md-3">
        <label for="harga_beli" class="form-label fw-semibold small">Harga Beli (Rp) <span class="text-danger">*</span></label>
        <input type="number" id="harga_beli" name="harga_beli" min="0" step="100"
               value="{{ old('harga_beli', isset($buku) ? (int) $buku->harga_beli : 0) }}"
               class="form-control @error('harga_beli') is-invalid @enderror" required>
        @error('harga_beli')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-sm-6 col-md-3">
        <label for="harga_jual" class="form-label fw-semibold small">Harga Jual (Rp) <span class="text-danger">*</span></label>
        <input type="number" id="harga_jual" name="harga_jual" min="0" step="100"
               value="{{ old('harga_jual', isset($buku) ? (int) $buku->harga_jual : 0) }}"
               class="form-control @error('harga_jual') is-invalid @enderror" required>
        @error('harga_jual')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-sm-6 col-md-3">
        <label for="stok" class="form-label fw-semibold small">Stok {{ isset($buku) ? 'Saat Ini' : 'Awal' }} <span class="text-danger">*</span></label>
        <input type="number" id="stok" name="stok" min="0"
               value="{{ old('stok', $buku->stok ?? 0) }}"
               class="form-control @error('stok') is-invalid @enderror" required>
        @error('stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-sm-6 col-md-3">
        <label for="stok_minimum" class="form-label fw-semibold small">Batas Stok Minimum <span class="text-danger">*</span></label>
        <input type="number" id="stok_minimum" name="stok_minimum" min="1"
               value="{{ old('stok_minimum', $buku->stok_minimum ?? 5) }}"
               class="form-control @error('stok_minimum') is-invalid @enderror" required>
        @error('stok_minimum')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
