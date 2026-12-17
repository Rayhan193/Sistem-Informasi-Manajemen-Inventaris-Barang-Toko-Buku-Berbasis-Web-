@extends('layouts.app')

@section('title', 'Tambah Data Buku')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1">Tambah Data Master Buku</h2>
        <p class="text-muted small mb-0">Daftarkan judul buku baru beserta kode ISBN unik, kategori rak, dan batas stok minimum.</p>
    </div>
    <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="card card-panel">
    <div class="card-body p-4">
        <form action="{{ route('buku.store') }}" method="POST">
            @csrf
            @include('buku._form')
            <div class="mt-4 d-flex justify-content-end gap-2">
                <a href="{{ route('buku.index') }}" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save me-1"></i>Simpan Data Buku
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
