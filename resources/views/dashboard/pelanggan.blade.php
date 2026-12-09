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

<div class="row g-3 mb-4">

    @php
        $statistics = [
    ['Total Pesanan', 'bi-receipt', 'primary', $stats['total']],
    ['Menunggu Verifikasi', 'bi-hourglass-split', 'warning', $stats['verifikasi']],
    ['Menunggu Pembayaran', 'bi-wallet2', 'danger', $stats['pembayaran']],
    ['Dalam Pengerjaan', 'bi-tools', 'info', $stats['pengerjaan']],
    ['Pesanan Selesai', 'bi-check-circle', 'success', $stats['selesai']],
];
    @endphp

   @foreach ($statistics as [$label, $icon, $color, $value])

        <div class="col-6 col-md">

            <div class="card dashboard-card">
                <div class="card-body">

                    <div class="dashboard-icon
                                bg-{{ $color }}-subtle
                                text-{{ $color }} mb-3">

                        <i class="bi {{ $icon }}"></i>

                    </div>

                  <h3 class="fw-bold">{{ $value ?? '—' }}</h3>

                    <small class="text-muted">
                        {{ $label }}
                    </small>

                </div>
            </div>

        </div>

    @endforeach

</div>

<h5 class="fw-bold mb-3">Menu Pelanggan</h5>

<div class="row g-3">

    @php
        $menus = [
            [
                'Katalog Layanan',
                'Temukan layanan sesuai kebutuhan properti.',
                'bi-grid',
                'primary',
                null
            ],
            [
                'Buat Pemesanan',
                'Pesan satu atau beberapa layanan.',
                'bi-plus-circle',
                'success',
                'pemesanan.create'
            ],
            [
                'Pesanan Saya',
                'Pantau status dan riwayat pemesanan.',
                'bi-receipt',
                'info',
                'pemesanan.index'
            ],
            [
                'Riwayat Pembayaran',
                'Lihat pembayaran DP dan pelunasan.',
                'bi-credit-card',
                'warning',
                null
            ],
            [
                'Ulasan Saya',
                'Berikan rating dan ulasan layanan.',
                'bi-star',
                'danger',
                null
            ],
            [
                'Profil Akun',
                'Kelola informasi pribadi kamu.',
                'bi-person-circle',
                'secondary',
                null
            ],
        ];
    @endphp

    @foreach ($menus as [$label, $description, $icon, $color, $routeName])

        <div class="col-md-6 col-lg-4">

            <div class="card dashboard-card">
                <div class="card-body p-4">

                    <div class="dashboard-icon
                                bg-{{ $color }}-subtle
                                text-{{ $color }} mb-3">

                        <i class="bi {{ $icon }}"></i>

                    </div>

                    <h5 class="fw-semibold">{{ $label }}</h5>

                    <p class="text-muted small">
                        {{ $description }}
                    </p>

                    @if ($routeName && Route::has($routeName))

                        <a href="{{ route($routeName) }}"
                           class="btn btn-outline-primary btn-sm">
                            Buka Menu
                            <i class="bi bi-arrow-right"></i>
                        </a>

                    @else

                        <span class="badge bg-light text-secondary border">
                            Belum terintegrasi
                        </span>

                    @endif

                </div>
            </div>

        </div>

    @endforeach

</div>

@endsection