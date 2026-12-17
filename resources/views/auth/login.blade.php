<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sistem Inventaris - Toko Buku Usaha Jaya</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #122643 0%, #1b365d 55%, #2a4f87 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .login-card {
            max-width: 440px;
            width: 100%;
            border: 0;
            border-radius: 1rem;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.28);
            overflow: hidden;
        }
        .login-header {
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 1.75rem 2rem 1.25rem;
            text-align: center;
        }
        .btn-navy {
            background-color: #1b365d;
            border-color: #1b365d;
            color: #ffffff;
            font-weight: 600;
            letter-spacing: 0.03em;
        }
        .btn-navy:hover {
            background-color: #122643;
            border-color: #122643;
            color: #ffffff;
        }
    </style>
</head>
<body>
    <div class="card login-card">
        <div class="login-header">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10 text-primary mb-3" style="width: 56px; height: 56px;">
                <i class="bi bi-book-half fs-3" style="color: #1b365d;"></i>
            </div>
            <h1 class="h5 fw-bold mb-1" style="color: #1b365d;">LOGIN SISTEM INVENTARIS</h1>
            <p class="text-muted small mb-0">Toko Buku Usaha Jaya</p>
        </div>

        <div class="card-body p-4">
            @if (session('success'))
                <div class="alert alert-success small py-2">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger small py-2">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" novalidate>
                @csrf
                <div class="mb-3">
                    <label for="username" class="form-label fw-semibold small">Username</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                        <input type="text" id="username" name="username" class="form-control @error('username') is-invalid @enderror"
                               value="{{ old('username') }}" placeholder="Masukkan username" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                        <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror"
                               placeholder="Masukkan password" required>
                        <button type="button" class="btn btn-outline-secondary" id="togglePassword" aria-label="Tampilkan Password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small text-muted" for="remember">Ingat sesi saya</label>
                </div>

                <button type="submit" class="btn btn-navy w-100 py-2">
                    MASUK KE SISTEM
                </button>
            </form>
        </div>

        <div class="card-footer bg-light text-center py-2 border-top">
            <small class="text-muted">Autentikasi Berbasis Session &amp; Bcrypt Hashing</small>
        </div>
    </div>

    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const pwd = document.getElementById('password');
            const icon = this.querySelector('i');
            if (pwd.type === 'password') {
                pwd.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                pwd.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });
    </script>
</body>
</html>
