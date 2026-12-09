@extends('layouts.pemesanan')

@section('title', 'Detail Pemesanan')

@section('pemesanan-content')

@php
    $statusColor = match ($pemesanan->status_pemesanan) {
        'Menunggu Verifikasi' => 'warning',
        'Menunggu DP' => 'info',
        'Siap Dikerjakan' => 'primary',
        'Dalam Pengerjaan' => 'primary',
        'Menunggu Pelunasan' => 'info',
        'Selesai' => 'success',
        'Ditolak', 'Dibatalkan' => 'danger',
        'Pembatalan Diajukan' => 'warning',
        default => 'secondary',
    };

    $totalDurasi = $detailPemesanan->sum(function ($detail) {
        return $detail->estimasi_durasi_menit * $detail->kuantitas;
    });
@endphp

<div class="mb-4">

    <a href="{{ route('pemesanan.index') }}"
       class="btn btn-outline-secondary btn-sm mb-3">

        <i class="bi bi-arrow-left"></i>
        Kembali

    </a>

    <h2 class="fw-bold mb-1">Detail Pemesanan</h2>

    <p class="text-muted">
        {{ $pemesanan->nomor_pemesanan }}
    </p>

    <span class="badge text-bg-{{ $statusColor }}">
        {{ $pemesanan->status_pemesanan }}
    </span>

</div>

<div class="row g-4">

    <div class="col-lg-8">

        {{-- Informasi Pemesanan --}}

        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-4">
                    Informasi Pemesanan
                </h5>

                <div class="row g-3">

                    <div class="col-md-6">

                        <div class="text-muted small">
                            Nomor Pemesanan
                        </div>

                        <div class="fw-semibold">
                            {{ $pemesanan->nomor_pemesanan }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="text-muted small">
                            Tanggal Pemesanan
                        </div>

                        <div class="fw-semibold">
                            {{ $pemesanan->created_at->format('d/m/Y H:i') }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="text-muted small">
                            Tanggal Pengerjaan
                        </div>

                        <div class="fw-semibold">
                            {{ $pemesanan->tanggal_jadwal->format('d/m/Y') }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="text-muted small">
                            Jam Mulai
                        </div>

                        <div class="fw-semibold">
                            {{ substr($pemesanan->jam_mulai, 0, 5) }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="text-muted small">
                            Estimasi Selesai
                        </div>

                        <div class="fw-semibold">
                            {{ $pemesanan->estimasi_selesai->format('d/m/Y H:i') }}
                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="text-muted small">
                            Estimasi Durasi
                        </div>

                        <div class="fw-semibold">
                            {{ intdiv($totalDurasi, 60) }} jam
                            {{ $totalDurasi % 60 }} menit
                        </div>

                    </div>

                    <div class="col-12">

                        <hr>

                        <div class="text-muted small mb-1">
                            Alamat Pengerjaan
                        </div>

                        <div style="white-space: pre-wrap;">{{ $pemesanan->alamat_pengerjaan }}</div>

                    </div>

                    <div class="col-12">

                        <div class="text-muted small mb-1">
                            Catatan Pelanggan
                        </div>

                        <div style="white-space: pre-wrap;">{{ $pemesanan->catatan_pelanggan ?? '-' }}</div>

                    </div>

                </div>

            </div>
        </div>

        {{-- Detail Layanan --}}

        <div class="card shadow-sm mb-4">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-3">
                    Detail Layanan
                </h5>

                <div class="table-responsive">

                    <table class="table table-bordered align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>Layanan</th>
                                <th>Harga Satuan</th>
                                <th>Qty</th>
                                <th>Durasi/Unit</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($detailPemesanan as $detail)

                                <tr>

                                    <td>
                                        {{ $detail->nama_layanan }}
                                    </td>

                                    <td>
                                        Rp{{ number_format($detail->harga_satuan, 2, ',', '.') }}
                                    </td>

                                    <td>
                                        {{ $detail->kuantitas }}
                                    </td>

                                    <td>
                                        {{ $detail->estimasi_durasi_menit }} menit
                                    </td>

                                    <td class="fw-semibold">
                                        Rp{{ number_format($detail->subtotal, 2, ',', '.') }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                        <tfoot class="table-light">

                            <tr>

                                <th colspan="4" class="text-end">
                                    Total Tagihan
                                </th>

                                <th>
                                    Rp{{ number_format($pemesanan->total_tagihan, 2, ',', '.') }}
                                </th>

                            </tr>

                        </tfoot>

                    </table>

                </div>

            </div>
        </div>

        {{-- Rating dan Ulasan --}}

        @can('give-review')

            @if (
                $pemesanan->status_pemesanan === 'Selesai'
                && (int) $pemesanan->pelanggan_id === (int) auth()->id()
            )

                <div class="card shadow-sm mb-4">
                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-3">
                            Rating dan Ulasan
                        </h5>

                        @if (session('success'))

                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>

                        @endif

                        @if ($pemesanan->ratingUlasan)

                            <div class="mb-3">

                                <div class="text-muted mb-1">
                                    Rating yang diberikan
                                </div>

                                <div class="text-warning fs-4">

                                    @for ($i = 1; $i <= 5; $i++)

                                        @if ($i <= $pemesanan->ratingUlasan->rating)

                                            <i class="bi bi-star-fill"></i>

                                        @else

                                            <i class="bi bi-star"></i>

                                        @endif

                                    @endfor

                                </div>

                                <strong>
                                    {{ $pemesanan->ratingUlasan->rating }}/5
                                </strong>

                            </div>

                            <div class="mb-3">

                                <div class="text-muted mb-1">
                                    Ulasan
                                </div>

                                <div style="white-space: pre-wrap;">{{ $pemesanan->ratingUlasan->ulasan ?? '-' }}</div>

                            </div>

                            <small class="text-muted">
                                Diberikan pada
                                {{ $pemesanan->ratingUlasan->created_at->format('d/m/Y H:i') }}
                            </small>

                        @else

                            <p class="text-muted">
                                Berikan penilaian terhadap layanan
                                CleanCare yang telah selesai.
                            </p>

                            <a href="{{ route('rating-ulasan.create', $pemesanan->id) }}"
                               class="btn btn-primary">

                                <i class="bi bi-star me-1"></i>
                                Berikan Ulasan

                            </a>

                        @endif

                    </div>
                </div>

            @endif

        @endcan

    </div>

    {{-- Ringkasan Tagihan --}}

    <div class="col-lg-4">

        <div class="card shadow-sm booking-summary">
            <div class="card-body p-4">

                <h5 class="fw-bold mb-4">
                    Ringkasan Tagihan
                </h5>

                <div class="d-flex justify-content-between mb-3">

                    <span>Jenis Layanan</span>

                    <strong>
                        {{ $detailPemesanan->count() }}
                    </strong>

                </div>

                <div class="d-flex justify-content-between mb-3">

                    <span>Total Kuantitas</span>

                    <strong>
                        {{ $detailPemesanan->sum('kuantitas') }}
                    </strong>

                </div>

                <hr>

                <div class="text-muted mb-1">
                    Total Tagihan
                </div>

                <h3 class="fw-bold text-primary">

                    Rp{{ number_format($pemesanan->total_tagihan, 2, ',', '.') }}

                </h3>

                <hr>

                @if ($pemesanan->status_pemesanan === 'Menunggu Verifikasi')

                    <div class="alert alert-warning mb-0">

                        <i class="bi bi-clock-history me-1"></i>

                        Pemesanan kamu sedang menunggu
                        verifikasi dari admin.

                    </div>

                @else

                    <div class="alert alert-light border mb-0">

                        Status saat ini:
                        <strong>
                            {{ $pemesanan->status_pemesanan }}
                        </strong>

                    </div>

                @endif

            </div>
        </div>

    </div>

</div>

@endsection