@extends('layouts.auth')

@section('title', 'Pelaksanaan Pekerjaan')

@push('styles')
<style>
    body {
        display: block;
        background: #f4f6f9;
        min-height: 100vh;
    }

    .page-container {
        max-width: 1250px;
        margin: auto;
        padding: 32px 20px;
    }

    .work-card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, .05);
    }

    .page-banner {
        background: linear-gradient(135deg, #0d6efd, #084298);
        color: white;
        padding: 30px;
        border-radius: 16px;
    }

    .navbar-brand {
        font-weight: 700;
        color: #0d6efd;
    }

    .table th {
        white-space: nowrap;
    }

    .table td {
        vertical-align: middle;
    }
</style>
@endpush

@section('content')

@php
    $brandUrl = Route::has('petugas.dashboard')
        ? route('petugas.dashboard')
        : route('petugas.pekerjaan.index');

    $dashboardUrl = Route::has('petugas.dashboard')
        ? route('petugas.dashboard')
        : route('petugas.pekerjaan.index');

    $settingUrl = Route::has('user.setting')
        ? route('user.setting')
        : url('/user/setting');
@endphp

<nav class="navbar navbar-expand-lg bg-white border-bottom shadow-sm">
    <div class="container py-2">

        <a class="navbar-brand d-flex align-items-center gap-2"
           href="{{ $brandUrl }}">

            <i class="bi bi-stars"></i>
            CleanCare

        </a>

        @auth
            <div class="dropdown ms-auto">
                <button class="btn btn-primary btn-sm dropdown-toggle d-flex align-items-center gap-2 px-3"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false">
                    <i class="bi bi-person-circle"></i>
                    <span>{{ Auth::user()->name }}</span>
                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li>
                        <h6 class="dropdown-header">
                            Halo, {{ Auth::user()->name }}!
                        </h6>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ $dashboardUrl }}">
                            <i class="bi bi-speedometer2 me-2 text-primary"></i>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="{{ $settingUrl }}">
                            <i class="bi bi-gear me-2 text-primary"></i>
                            Pengaturan
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>
                                Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        @endauth

    </div>
</nav>

<main class="page-container">

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">

            <strong>Terjadi kesalahan:</strong>

            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    @yield('work-content')

    <footer class="text-center text-muted small mt-5">
        &copy; {{ date('Y') }} CleanCare.
        Cleaning Service & Property Maintenance.
    </footer>

</main>

@endsection