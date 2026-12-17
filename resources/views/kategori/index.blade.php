@extends('layouts.app')

@section('title', 'Kategori & Lokasi Rak')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h2 class="h4 fw-bold mb-1">Manajemen Kategori &amp; Lokasi Rak</h2>
        <p class="text-muted small mb-0">Kelola pengelompokan kategori buku dan kode lokasi rak penyimpanan.</p>
    </div>
    <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahKategori">
        <i class="bi bi-plus-lg me-1"></i>Tambah Kategori
    </button>
</div>

<div class="card card-panel">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th>Nama Kategori</th>
                    <th class="text-center">Kode Rak</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Jumlah Judul</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kategoriList as $index => $kat)
                    <tr>
                        <td class="text-center text-muted small">{{ $index + 1 }}</td>
                        <td class="fw-semibold">{{ $kat->nama_kategori }}</td>
                        <td class="text-center"><span class="badge bg-primary-subtle text-primary border border-primary-subtle">{{ $kat->kode_rak }}</span></td>
                        <td class="small text-muted">{{ $kat->deskripsi ?? '-' }}</td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border">{{ $kat->buku_count }} Buku</span>
                        </td>
                        <td class="text-center text-nowrap">
                            <button type="button" class="btn btn-sm btn-outline-warning"
                                    data-bs-toggle="modal" data-bs-target="#modalEditKategori{{ $kat->id_kategori }}">
                                <i class="bi bi-pencil"></i> Edit
                            </button>
                            <form action="{{ route('kategori.destroy', $kat) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus kategori &quot;{{ addslashes($kat->nama_kategori) }}&quot;?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>

                    {{-- Modal Edit Kategori --}}
                    <div class="modal fade" id="modalEditKategori{{ $kat->id_kategori }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <form action="{{ route('kategori.update', $kat) }}" method="POST" class="modal-content">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Edit Kategori &amp; Rak</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                                        <input type="text" name="nama_kategori" value="{{ $kat->nama_kategori }}" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Kode Rak <span class="text-danger">*</span></label>
                                        <input type="text" name="kode_rak" value="{{ $kat->kode_rak }}" class="form-control" required>
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label small fw-semibold">Deskripsi</label>
                                        <textarea name="deskripsi" rows="2" class="form-control">{{ $kat->deskripsi }}</textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">Belum ada kategori terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Tambah Kategori --}}
<div class="modal fade" id="modalTambahKategori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('kategori.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Kategori &amp; Kode Rak Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="nama_kategori" class="form-label small fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" id="nama_kategori" name="nama_kategori" value="{{ old('nama_kategori') }}"
                           class="form-control" placeholder="Contoh: Teknologi Informasi" required>
                </div>
                <div class="mb-3">
                    <label for="kode_rak" class="form-label small fw-semibold">Kode Rak <span class="text-danger">*</span></label>
                    <input type="text" id="kode_rak" name="kode_rak" value="{{ old('kode_rak') }}"
                           class="form-control" placeholder="Contoh: R-02" required>
                </div>
                <div class="mb-0">
                    <label for="deskripsi" class="form-label small fw-semibold">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="2" class="form-control" placeholder="Keterangan rak atau jenis koleksi">{{ old('deskripsi') }}</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>
@endsection
