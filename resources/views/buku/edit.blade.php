@extends('layouts.app')

@section('title', 'Edit Data Buku')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1">Edit Data Master Buku</h2>
        <p class="text-muted small mb-0">Perbarui informasi buku "{{ $buku->judul_buku }}".</p>
    </div>
    <a href="{{ route('buku.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="card card-panel">
    <div class="card-body p-4">
        <form action="{{ route('buku.update', $buku) }}" method="POST">
            @csrf
            @method('PUT')
            @include('buku._form', ['buku' => $buku])
            <div class="mt-4 d-flex justify-content-end gap-2">
                <a href="{{ route('buku.index') }}" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg me-1"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
