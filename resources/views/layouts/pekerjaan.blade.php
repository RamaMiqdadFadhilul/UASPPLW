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

<nav class="navbar bg-white border-bottom">
    <div class="container py-2">

        <a class="navbar-brand"
           href="{{ Route::has('petugas.dashboard')
                ? route('petugas.dashboard')
                : route('petugas.pekerjaan.index') }}">

            <i class="bi bi-stars"></i>
            CleanCare

        </a>

        <div class="d-flex align-items-center gap-3">

            <span class="fw-semibold">
                {{ Auth::user()->name }}
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                        class="btn btn-outline-danger btn-sm">

                    <i class="bi bi-box-arrow-right"></i>
                    Keluar

                </button>
            </form>

        </div>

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