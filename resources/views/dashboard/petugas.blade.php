@extends('layouts.user-dashboard')

@section('title', 'Dashboard Petugas')

@section('dashboard-content')

<div class="welcome-banner mb-4">

    <span class="badge bg-white text-primary mb-3">
        Petugas
    </span>

    <h2 class="fw-bold">
        Selamat datang, {{ Auth::user()->name }}!
    </h2>

    <p class="mb-0 opacity-75">
        Kelola penugasan, jadwal kerja, progres,
        dan dokumentasi pekerjaan di CleanCare.
    </p>

</div>

<h5 class="fw-bold mb-3">Ringkasan Pekerjaan</h5>

@php
    $statistics = [
        ['Total Penugasan', 'bi-clipboard-check', 'primary', $stats['total']],
        ['Menunggu Konfirmasi', 'bi-hourglass-split', 'warning', $stats['menunggu']],
        ['Jadwal Hari Ini / Mendatang', 'bi-calendar-event', 'info', $stats['jadwal']],
        ['Pekerjaan Berlangsung', 'bi-tools', 'danger', $stats['berlangsung']],
        ['Pekerjaan Selesai', 'bi-check-circle', 'success', $stats['selesai']],
    ];
@endphp

<div class="row g-3 mb-4">

    @foreach ($statistics as [$label, $icon, $color, $value])

        <div class="col-6 col-md">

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

<h5 class="fw-bold mb-3">Menu Petugas</h5>

@php
    $menus = [
        [
            'Penugasan Saya',
            'Lihat dan respons penugasan dari admin.',
            'bi-clipboard-check',
            'primary'
        ],
        [
            'Jadwal Kerja',
            'Lihat tanggal, jam, dan lokasi pada daftar penugasan.',
            'bi-calendar-event',
            'info'
        ],
        [
            'Pelaksanaan Pekerjaan',
            'Pilih penugasan untuk memperbarui progres dan dokumentasi.',
            'bi-tools',
            'warning'
        ],
        [
            'Riwayat Pekerjaan',
            'Lihat status pekerjaan yang pernah ditugaskan.',
            'bi-clock-history',
            'success'
        ],
    ];
@endphp

<div class="row g-3">

    @foreach ($menus as [$label, $description, $icon, $color])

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

                    <a href="{{ route('petugas.pekerjaan.index') }}"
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