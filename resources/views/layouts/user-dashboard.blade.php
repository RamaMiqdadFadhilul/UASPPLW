@extends('layouts.auth')

@push('styles')
<style>
    body {
        display: block;
        background: #f4f6f9;
        min-height: 100vh;
    }

    .dashboard-container {
        max-width: 1200px;
        margin: auto;
        padding: 32px 20px;
    }

    .dashboard-card {
        border: none;
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(0, 0, 0, .05);
        height: 100%;
    }

    .dashboard-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 22px;
    }

    .welcome-banner {
        background: linear-gradient(135deg, #0d6efd, #084298);
        color: white;
        border-radius: 16px;
        padding: 32px;
    }

    .navbar-brand {
        font-weight: 700;
        color: #0d6efd;
    }
</style>
@endpush

@section('content')

<nav class="navbar bg-white border-bottom">
    <div class="container py-2">

        <a class="navbar-brand"
           href="{{ route('dashboard.home') }}">
            <i class="bi bi-stars"></i>
            CleanCare
        </a>

        <div class="d-flex align-items-center gap-3">

            <div class="text-end d-none d-sm-block">
                <div class="fw-semibold">
                    {{ Auth::user()->name }}
                </div>

                <small class="text-muted">
                    {{ ucfirst(Auth::user()->role?->nama_role ?? '') }}
                </small>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button class="btn btn-outline-danger btn-sm"
                        type="submit">
                    <i class="bi bi-box-arrow-right"></i>
                    Keluar
                </button>
            </form>

        </div>
    </div>
</nav>

<main class="dashboard-container">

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

    @yield('dashboard-content')

    <footer class="text-center text-muted small mt-5">
        &copy; {{ date('Y') }} CleanCare.
        Cleaning Service & Property Maintenance.
    </footer>

</main>

@endsection