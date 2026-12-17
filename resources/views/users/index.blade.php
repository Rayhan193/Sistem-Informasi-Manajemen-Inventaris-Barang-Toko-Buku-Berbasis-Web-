@extends('layouts.app')

@section('title', 'Manajemen User & Hak Akses')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h2 class="h4 fw-bold mb-1">Manajemen Akun Pengguna &amp; Hak Akses</h2>
        <p class="text-muted small mb-0">Tambah akun Staff atau Admin baru, ubah peran (role), reset password, serta aktif/nonaktifkan akun.</p>
    </div>
    <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahUser">
        <i class="bi bi-person-plus me-1"></i>Tambah User Baru
    </button>
</div>

<div class="card card-panel">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th class="text-center">Role</th>
                    <th class="text-center">Status Akun</th>
                    <th>Dibuat</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $index => $user)
                    <tr>
                        <td class="text-center text-muted small">{{ $index + 1 }}</td>
                        <td class="fw-semibold">
                            {{ $user->nama_lengkap }}
                            @if ($user->id_user === auth()->id())
                                <span class="badge bg-secondary-subtle text-secondary ms-1">Anda</span>
                            @endif
                        </td>
                        <td class="font-monospace small">{{ $user->username }}</td>
                        <td class="text-center">
                            @if ($user->role === 'admin')
                                <span class="badge bg-warning text-dark">Admin / Pemilik Toko</span>
                            @else
                                <span class="badge bg-info text-dark">Staff Gudang / Kasir</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if ($user->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $user->created_at?->format('d/m/Y') ?? '-' }}</td>
                        <td class="text-center text-nowrap">
                            <button type="button" class="btn btn-sm btn-outline-warning"
                                    data-bs-toggle="modal" data-bs-target="#modalEditUser{{ $user->id_user }}" title="Edit / Reset Password">
                                <i class="bi bi-pencil"></i> Edit
                            </button>

                            @if ($user->id_user !== auth()->id())
                                <form action="{{ route('users.toggle-status', $user) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $user->is_active ? 'btn-outline-secondary' : 'btn-outline-success' }}"
                                            title="{{ $user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}">
                                        <i class="bi {{ $user->is_active ? 'bi-person-slash' : 'bi-person-check' }}"></i>
                                        {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>

                                <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus akun &quot;{{ addslashes($user->nama_lengkap) }}&quot;?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Akun">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>

                    {{-- Modal Edit User --}}
                    <div class="modal fade" id="modalEditUser{{ $user->id_user }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <form action="{{ route('users.update', $user) }}" method="POST" class="modal-content">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title fw-bold">Edit Akun &amp; Reset Password</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                        <input type="text" name="nama_lengkap" value="{{ $user->nama_lengkap }}" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Username <span class="text-danger">*</span></label>
                                        <input type="text" name="username" value="{{ $user->username }}" class="form-control" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold">Role Hak Akses <span class="text-danger">*</span></label>
                                        <select name="role" class="form-select" required>
                                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin / Pemilik Toko</option>
                                            <option value="staff" {{ $user->role === 'staff' ? 'selected' : '' }}>Staff Gudang / Kasir</option>
                                        </select>
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label small fw-semibold">Reset Password Baru (Opsional)</label>
                                        <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah password">
                                        <div class="form-text">Minimal 6 karakter, disimpan dengan hashing Bcrypt.</div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Tambah User --}}
<div class="modal fade" id="modalTambahUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('users.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Akun Pengguna Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="nama_lengkap" class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="username" class="form-label small fw-semibold">Username <span class="text-danger">*</span></label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="role" class="form-label small fw-semibold">Role Hak Akses <span class="text-danger">*</span></label>
                    <select id="role" name="role" class="form-select" required>
                        <option value="staff" {{ old('role') === 'staff' ? 'selected' : '' }}>Staff Gudang / Kasir</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin / Pemilik Toko</option>
                    </select>
                </div>
                <div class="mb-0">
                    <label for="password" class="form-label small fw-semibold">Password <span class="text-danger">*</span></label>
                    <input type="password" id="password" name="password" class="form-control" minlength="6" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success">Buat Akun</button>
            </div>
        </form>
    </div>
</div>
@endsection
