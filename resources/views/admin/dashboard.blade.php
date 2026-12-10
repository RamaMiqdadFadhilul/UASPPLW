@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="page-content">

    {{-- BARIS 1: STATISTIK UTAMA --}}
    <div class="row g-3 mb-3">
        <div class="col-md-6 col-xl-3">
            @include('layouts.partials.stat-card', [
                'title' => 'Total Pelanggan',
                'value' => $stats['pelanggan'],
                'icon'  => 'bi-people-fill',
                'color' => 'purple',
            ])
        </div>

        <div class="col-md-6 col-xl-3">
            @include('layouts.partials.stat-card', [
                'title' => 'Petugas Aktif',
                'value' => $stats['petugas'],
                'icon'  => 'bi-person-badge-fill',
                'color' => 'blue',
            ])
        </div>

        <div class="col-md-6 col-xl-3">
            @include('layouts.partials.stat-card', [
                'title' => 'Total Layanan',
                'value' => $stats['layanan'],
                'icon'  => 'bi-brush-fill',
                'color' => 'green',
            ])
        </div>

        <div class="col-md-6 col-xl-3">
            @include('layouts.partials.stat-card', [
                'title' => 'Pendapatan Terverifikasi',
                'value' => 'Rp ' . number_format($stats['pendapatan'], 0, ',', '.'),
                'icon'  => 'bi-cash-stack',
                'color' => 'red',
            ])
        </div>
    </div>

    {{-- BARIS 2: STATISTIK OPERASIONAL --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            @include('layouts.partials.stat-card', [
                'title' => 'Pesanan Menunggu Verifikasi',
                'value' => $stats['pesananMenunggu'],
                'icon'  => 'bi-clipboard-check-fill',
                'color' => 'purple',
                'href'  => route('admin.verifikasi-pemesanan.index'),
            ])
        </div>

        <div class="col-md-4">
            @include('layouts.partials.stat-card', [
                'title' => 'Pembayaran Menunggu Verifikasi',
                'value' => $stats['pembayaranMenunggu'],
                'icon'  => 'bi-wallet-fill',
                'color' => 'blue',
                'href'  => route('admin.verifikasi-pembayaran.index'),
            ])
        </div>

        <div class="col-md-4">
            @include('layouts.partials.stat-card', [
                'title' => 'Pekerjaan Sedang Berlangsung',
                'value' => $stats['berlangsung'],
                'icon'  => 'bi-hourglass-split',
                'color' => 'green',
            ])
        </div>
    </div>

    {{-- TABEL PESANAN TERBARU --}}
    <div class="page-heading mb-3">
        <h4>Pesanan Terbaru</h4>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>No. Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Total Tagihan</th>
                            <th style="width: 160px;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pesananTerbaru as $p)
                            @php
                                $warna = match ($p->status_pemesanan) {
                                    'Menunggu Verifikasi'   => 'bg-warning text-dark',
                                    'Siap Dikerjakan'       => 'bg-info text-dark',
                                    'Dalam Pengerjaan'      => 'bg-primary',
                                    'Selesai'               => 'bg-success',
                                    'Ditolak', 'Dibatalkan' => 'bg-danger',
                                    default                 => 'bg-secondary',
                                };
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold text-nowrap">{{ $p->nomor_pemesanan }}</td>
                                <td>{{ $p->pelanggan }}</td>
                                <td class="text-nowrap">Rp {{ number_format((float) $p->total_tagihan, 0, ',', '.') }}</td>
                                <td><span class="badge {{ $warna }}">{{ $p->status_pemesanan }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Belum ada pesanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection