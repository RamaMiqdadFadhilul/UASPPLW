@extends('layouts.user-dashboard')

@section('title', 'Dashboard Pelanggan')

@section('dashboard-content')

<div class="welcome-banner mb-4">

    <span class="badge bg-white text-primary mb-3">
        Pelanggan
    </span>

    <h2 class="fw-bold">
        Selamat datang, {{ Auth::user()->name }}!
    </h2>

    <p class="mb-0 opacity-75">
        Kelola kebutuhan kebersihan dan perawatan
        properti kamu bersama CleanCare.
    </p>

</div>

<h5 class="fw-bold mb-3">Ringkasan Pemesanan</h5>

@php
    $statistics = [
        ['Total Pesanan', 'bi-receipt', 'primary', $stats['total']],
        ['Menunggu Verifikasi', 'bi-hourglass-split', 'warning', $stats['verifikasi']],
        ['Menunggu Pembayaran', 'bi-wallet2', 'danger', $stats['pembayaran']],
        ['Siap Dikerjakan', 'bi-calendar-check', 'primary', $stats['siap']],
        ['Dalam Pengerjaan', 'bi-tools', 'info', $stats['pengerjaan']],
        ['Pesanan Selesai', 'bi-check-circle', 'success', $stats['selesai']],
    ];
@endphp

<div class="row g-3 mb-4">

    @foreach ($statistics as [$label, $icon, $color, $value])

        <div class="col-6 col-md-4 col-xl-2">

            <div class="card dashboard-card h-100">

                <div class="card-body">

                    <div class="dashboard-icon
                                bg-{{ $color }}-subtle
                                text-{{ $color }} mb-3">

                        <i class="bi {{ $icon }}"></i>

                    </div>

                    <h3 class="fw-bold">
                        {{ $value }}
                    </h3>

                    <small class="text-muted">
                        {{ $label }}
                    </small>

                </div>

            </div>

        </div>

    @endforeach

</div>

<h5 class="fw-bold mb-3">Menu Pelanggan</h5>

@php
    $menus = [
        [
            'Katalog Layanan',
            'Lihat pilihan layanan dan harga yang tersedia pada formulir pemesanan.',
            'bi-grid',
            'primary',
            'pemesanan.create'
        ],
        [
            'Buat Pemesanan',
            'Pesan satu atau beberapa layanan kebersihan.',
            'bi-plus-circle',
            'success',
            'pemesanan.create'
        ],
        [
            'Pesanan Saya',
            'Pantau jadwal, status, dan riwayat pemesanan.',
            'bi-receipt',
            'info',
            'pemesanan.index'
        ],
        [
            'Pembayaran',
            'Pilih pesanan untuk melakukan pembayaran penuh atau melihat status verifikasi.',
            'bi-credit-card',
            'warning',
            'pemesanan.index'
        ],
        [
            'Rating dan Ulasan',
            'Pilih pesanan selesai untuk memberikan rating dan ulasan.',
            'bi-star',
            'danger',
            'pemesanan.index'
        ],
    ];
@endphp

<div class="row g-3">

    @foreach ($menus as [$label, $description, $icon, $color, $routeName])

        <div class="col-md-6 col-lg-4">

            <div class="card dashboard-card h-100">

                <div class="card-body p-4">

                    <div class="dashboard-icon
                                bg-{{ $color }}-subtle
                                text-{{ $color }} mb-3">

                        <i class="bi {{ $icon }}"></i>

                    </div>

                    <h5 class="fw-semibold">
                        {{ $label }}
                    </h5>

                    <p class="text-muted small">
                        {{ $description }}
                    </p>

                    <a href="{{ route($routeName) }}"
                       class="btn btn-outline-primary btn-sm">

                        Buka Menu
                        <i class="bi bi-arrow-right"></i>

                    </a>

                </div>

            </div>

        </div>

    @endforeach

    <div class="col-md-6 col-lg-4">

        <div class="card dashboard-card h-100">

            <div class="card-body p-4">

                <div class="dashboard-icon
                            bg-secondary-subtle
                            text-secondary mb-3">

                    <i class="bi bi-person-circle"></i>

                </div>

                <h5 class="fw-semibold">Profil Akun</h5>

                <p class="mb-1">
                    {{ Auth::user()->name }}
                </p>

                <p class="text-muted small text-break">
                    {{ Auth::user()->email }}
                </p>

                <span class="badge bg-success">
                    Akun Aktif
                </span>

            </div>

        </div>

    </div>

</div>

@endsection