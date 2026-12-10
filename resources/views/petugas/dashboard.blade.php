@extends('layouts.user-dashboard')

@section('title', 'Dashboard Petugas')

@section('dashboard-content')

<div class="mb-4">
    <h2 class="fw-bold mb-1">Dashboard Petugas</h2>
    <p class="text-muted mb-0">
        Selamat datang, {{ Auth::user()->name }}! Kelola penugasan, jadwal kerja, progres, dan dokumentasi pekerjaan di CleanCare.
    </p>
</div>

@php
    $statistics = [
        ['Total Penugasan', 'bi-clipboard-check', 'primary', $stats['total']],
        ['Menunggu Konfirmasi', 'bi-hourglass-split', 'warning', $stats['menunggu']],
        ['Jadwal Hari Ini / Mendatang', 'bi-calendar-event', 'info', $stats['jadwal']],
        ['Pekerjaan Berlangsung', 'bi-tools', 'danger', $stats['berlangsung']],
        ['Pekerjaan Selesai', 'bi-check-circle', 'success', $stats['selesai']],
    ];
@endphp

<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h5 class="fw-bold mb-0">Ringkasan Pekerjaan</h5>
            <span class="text-muted small">Status terkini</span>
        </div>

        <div class="row g-3">
            @foreach ($statistics as [$label, $icon, $color, $value])
                <div class="col-6 col-lg">
                    <div class="border rounded-3 p-3 bg-light bg-opacity-50 h-100">
                        <div class="d-flex align-items-center justify-content-between mb-2">
                            <span class="small text-muted fw-medium">{{ $label }}</span>
                            <span class="d-inline-flex align-items-center justify-content-center rounded-2 bg-{{ $color }}-subtle text-{{ $color }}" style="width: 30px; height: 30px;">
                                <i class="bi {{ $icon }}"></i>
                            </span>
                        </div>
                        <div class="fs-4 fw-bold text-dark">{{ $value }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

@php
    $menus = [
        [
            'Penugasan Saya',
            'Lihat dan respons penugasan baru dari admin.',
            'bi-clipboard-check',
            'primary',
            route('petugas.pekerjaan.index', ['filter' => 'penugasan']),
        ],
        [
            'Jadwal Kerja',
            'Lihat tanggal, jam, dan lokasi pada daftar penugasan.',
            'bi-calendar-event',
            'info',
            route('petugas.pekerjaan.index', ['filter' => 'jadwal']),
        ],
        [
            'Pelaksanaan Pekerjaan',
            'Pilih penugasan untuk memperbarui progres dan dokumentasi.',
            'bi-tools',
            'warning',
            route('petugas.pekerjaan.index', ['filter' => 'pelaksanaan']),
        ],
        [
            'Riwayat Pekerjaan',
            'Lihat status pekerjaan yang pernah ditugaskan.',
            'bi-clock-history',
            'success',
            route('petugas.pekerjaan.index', ['filter' => 'riwayat']),
        ],
    ];
@endphp

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h5 class="fw-bold mb-0">Menu Petugas</h5>
            <span class="text-muted small">{{ count($menus) }} menu tersedia</span>
        </div>

        <div class="d-flex flex-column gap-3">
            @foreach ($menus as [$label, $description, $icon, $color, $url])
                <div class="border rounded-3 p-3 p-md-4 bg-white">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                        <div class="d-flex align-items-start gap-3">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-{{ $color }}-subtle text-{{ $color }} flex-shrink-0" style="width: 42px; height: 42px;">
                                <i class="bi {{ $icon }} fs-5"></i>
                            </span>
                            <div>
                                <h6 class="fw-bold mb-1">{{ $label }}</h6>
                                <p class="text-muted small mb-0">{{ $description }}</p>
                            </div>
                        </div>

                        <a href="{{ $url }}" class="btn btn-outline-primary btn-sm px-3 align-self-start align-self-md-center text-nowrap">
                            Buka Menu <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

@endsection