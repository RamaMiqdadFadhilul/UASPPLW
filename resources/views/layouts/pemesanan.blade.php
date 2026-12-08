@extends('layouts.auth')

@push('styles')
<style>
    body {
        display: block;
        min-height: 100vh;
    }

    .booking-container {
        max-width: 1200px;
        margin: auto;
    }

    .booking-summary {
        position: sticky;
        top: 20px;
    }
</style>
@endpush

@section('content')

<nav class="navbar navbar-light bg-white shadow-sm">
    <div class="container">

        <a class="navbar-brand fw-bold"
           href="{{ url('/') }}">
            <i class="bi bi-stars text-primary"></i>
            CleanCare
        </a>

        <div class="d-flex align-items-center gap-3">

            <span class="d-none d-md-inline">
                {{ Auth::user()->name }}
            </span>

            <form action="{{ route('logout') }}"
                  method="POST">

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

<main class="container booking-container py-4">

    <div class="d-flex flex-wrap gap-2 mb-4">

        <a href="{{ route('pemesanan.index') }}"
           class="btn btn-outline-primary">
            <i class="bi bi-clock-history"></i>
            Riwayat Pemesanan
        </a>

        <a href="{{ route('pemesanan.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-circle"></i>
            Buat Pemesanan
        </a>

    </div>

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

    @yield('pemesanan-content')

</main>

@endsection