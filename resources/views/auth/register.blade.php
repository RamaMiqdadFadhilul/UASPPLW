@extends('layouts.auth')

@section('title', 'Daftar Akun')

@section('content')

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

            <h4 class="fw-semibold mb-2">Buat Akun Pelanggan</h4>

            <p class="text-muted mb-4">
                Daftar untuk mulai memesan layanan kebersihan dan perawatan properti.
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

            <form action="{{ route('register.store') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">
                        Nama Lengkap
                    </label>

                    <input type="text"
                           name="name"
                           id="name"
                           value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror"
                           placeholder="Masukkan nama lengkap"
                           autocomplete="name"
                           required
                           autofocus>

                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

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
                           required>

                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">
                        Password
                    </label>

                    <input type="password"
                           name="password"
                           id="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Minimal 8 karakter"
                           autocomplete="new-password"
                           required>

                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">
                        Konfirmasi Password
                    </label>

                    <input type="password"
                           name="password_confirmation"
                           id="password_confirmation"
                           class="form-control"
                           placeholder="Ulangi password"
                           autocomplete="new-password"
                           required>
                </div>

                <button type="submit"
                        class="btn btn-primary w-100">

                    <i class="bi bi-person-plus me-1"></i>
                    Daftar

                </button>

            </form>

            <div class="text-center mt-3">
                <span class="text-muted small">Sudah punya akun?</span>
                <a href="{{ route('login') }}"
                   class="text-decoration-none small fw-semibold">
                    Masuk di sini
                </a>
            </div>

            <div class="text-center mt-3">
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

@endsection