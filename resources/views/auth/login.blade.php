<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | CleanCare</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #f4f6f9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }

        .login-card {
            border: none;
            border-radius: 12px;
        }

        .brand-icon {
            font-size: 42px;
            color: #0d6efd;
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="text-center mb-4">
        <i class="bi bi-stars brand-icon"></i>

        <h2 class="fw-bold mt-2">CleanCare</h2>

        <p class="text-muted">
            Cleaning Service & Property Maintenance
        </p>
    </div>

    <div class="card login-card shadow-sm">
        <div class="card-body p-4">

            <h4 class="fw-semibold mb-2">Selamat Datang</h4>

            <p class="text-muted mb-4">
                Silakan masuk ke akun kamu.
            </p>

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

           <form action="{{ route('login.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           id="email"
                           value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="Masukkan email"
                           autocomplete="email"
                           required
                           autofocus>

                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">
                        Password
                    </label>

                    <input type="password"
                           name="password"
                           id="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Masukkan password"
                           autocomplete="current-password"
                           required>

                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit"
                        class="btn btn-primary w-100">

                    <i class="bi bi-box-arrow-in-right me-1"></i>
                    Masuk

                </button>

            </form>

            <div class="text-center mt-4">
                <a href="{{ url('/') }}"
                   class="text-decoration-none text-muted">

                    <i class="bi bi-arrow-left"></i>
                    Kembali ke Beranda

                </a>
            </div>

        </div>
    </div>

    <p class="text-center text-muted small mt-4">
        &copy; {{ date('Y') }} CleanCare.
        All rights reserved.
    </p>

</div>

</body>
</html>