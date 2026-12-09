@extends('layouts.auth')

@section('title', 'Login')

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

    <div class="text-center mt-3">
        <span class="text-muted small">Belum punya akun?</span>
        <a href="{{ route('register') }}"
        class="text-decoration-none small fw-semibold">
            Daftar sekarang
        </a>
    </div>

    <p class="text-center text-muted small mt-4">
        &copy; {{ date('Y') }} CleanCare.
        All rights reserved.
    </p>

</div>

@endsection