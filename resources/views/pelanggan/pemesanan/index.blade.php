@extends('layouts.pemesanan')

@section('title', 'Pesanan Saya')

@section('pemesanan-content')
@php
    $tabs = [
        'Semua' => ['label' => 'Semua', 'count' => array_sum($statusCounts->toArray())],
        'Menunggu Verifikasi' => ['label' => 'Menunggu Verifikasi', 'count' => $statusCounts['Menunggu Verifikasi'] ?? 0],
        'Menunggu Pembayaran' => ['label' => 'Menunggu Pembayaran', 'count' => $statusCounts['Menunggu Pembayaran'] ?? 0],
        'Siap Dikerjakan' => ['label' => 'Siap Dikerjakan', 'count' => $statusCounts['Siap Dikerjakan'] ?? 0],
        'Dalam Pengerjaan' => ['label' => 'Dalam Pengerjaan', 'count' => $statusCounts['Dalam Pengerjaan'] ?? 0],
        'Selesai' => ['label' => 'Selesai', 'count' => $statusCounts['Selesai'] ?? 0],
        'Tidak Berhasil' => ['label' => 'Tidak Berhasil', 'count' => ($statusCounts['Ditolak'] ?? 0) + ($statusCounts['Dibatalkan'] ?? 0)],
    ];
    $statusStyles = [
        'Menunggu Verifikasi' => 'warning',
        'Menunggu Pembayaran' => 'info',
        'Siap Dikerjakan' => 'primary',
        'Dalam Pengerjaan' => 'primary',
        'Selesai' => 'success',
        'Ditolak' => 'danger',
        'Dibatalkan' => 'danger',
        'Pembatalan Diajukan' => 'warning',
    ];
@endphp

<style>
    .orders-page { max-width: 1160px; margin: 0 auto; }
    .order-filter { white-space: nowrap; border-radius: 999px; }
    .order-card { border: 1px solid #e9ecef; border-radius: 14px; box-shadow: 0 2px 8px rgba(15, 23, 42, .04); }
    .order-meta { color: #6c757d; font-size: .875rem; }
    .order-service-icon { width: 54px; height: 54px; display: grid; place-items: center; border-radius: 12px; background: #eaf2ff; color: #0d6efd; font-size: 1.4rem; flex-shrink: 0; }
    .order-total { min-width: 165px; border-left: 1px solid #edf0f2; padding-left: 1.25rem; }
    @media (max-width: 767.98px) { .order-total { border-left: 0; padding-left: 0; min-width: 0; } }
</style>

<div class="orders-page">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Daftar Pesanan</h2>
            <p class="text-secondary mb-0">Pantau status, jadwal, dan riwayat layanan CleanCare kamu.</p>
        </div>
        <a href="{{ route('pemesanan.create') }}" class="btn btn-primary px-3">
            <i class="bi bi-plus-lg me-1"></i> Buat Pesanan
        </a>
    </div>

    <div class="card border rounded-3 shadow-sm mb-3">
        <div class="card-body p-3 p-lg-4">
            <form method="GET" action="{{ route('pemesanan.index') }}" class="row g-2">
                <div class="col-12 col-md">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search text-secondary"></i></span>
                        <input type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Cari nomor pesanan atau alamat...">
                    </div>
                </div>
                @if ($status !== 'Semua')
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                <div class="col-12 col-md-auto">
                    <button class="btn btn-outline-primary w-100" type="submit">Cari Pesanan</button>
                </div>
                @if ($search !== '' || $status !== 'Semua')
                    <div class="col-12 col-md-auto">
                        <a href="{{ route('pemesanan.index') }}" class="btn btn-light w-100">Reset Filter</a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <div class="d-flex align-items-center gap-2 flex-wrap mb-3 pb-3 border-bottom">
        <span class="fw-semibold me-1">Status</span>
        @foreach ($tabs as $tabStatus => $tab)
            <a href="{{ route('pemesanan.index', array_filter(['status' => $tabStatus === 'Semua' ? null : $tabStatus, 'search' => $search ?: null])) }}"
               class="btn btn-sm order-filter {{ $status === $tabStatus ? 'btn-primary' : 'btn-outline-secondary' }}">
                {{ $tab['label'] }}
                @if ($tabStatus !== 'Semua')
                    <span class="ms-1">{{ $tab['count'] }}</span>
                @endif
            </a>
        @endforeach
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">{{ $status === 'Semua' ? 'Semua Pesanan' : $status }}</h5>
        <span class="small text-secondary">{{ $pemesanan->total() }} pesanan</span>
    </div>

    @forelse ($pemesanan as $item)
        @php
            $badgeColor = $statusStyles[$item->status_pemesanan] ?? 'secondary';
            $tanggalPesan = $item->created_at?->translatedFormat('d M Y');
        @endphp
        <article class="card order-card mb-3">
            <div class="card-body p-3 p-lg-4">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3 order-meta">
                    <i class="bi bi-receipt text-primary"></i>
                    <strong class="text-dark">CleanCare</strong>
                    <span>{{ $tanggalPesan }}</span>
                    <span class="badge text-bg-{{ $badgeColor }}">{{ $item->status_pemesanan }}</span>
                    <span class="ms-lg-auto">{{ $item->nomor_pemesanan }}</span>
                </div>

                <div class="d-flex flex-column flex-md-row gap-3 align-items-md-center">
                    <div class="order-service-icon"><i class="bi bi-house-check"></i></div>
                    <div class="flex-grow-1">
                        <h6 class="fw-bold mb-1">{{ $item->detailPemesanan->pluck('layanan.nama_layanan')->filter()->join(', ') ?: 'Pesanan Layanan CleanCare' }}</h6>
                        <div class="order-meta mb-1">{{ $item->detailPemesanan->count() }} jenis layanan</div>
                        <div class="order-meta mb-1">
                            <i class="bi bi-calendar-event me-1"></i>
                            Jadwal {{ $item->tanggal_jadwal?->translatedFormat('d M Y') ?? '-' }}
                            · {{ substr((string) $item->jam_mulai, 0, 5) }}
                        </div>
                        <div class="order-meta text-truncate" style="max-width: 620px;">
                            <i class="bi bi-geo-alt me-1"></i>{{ $item->alamat_pengerjaan }}
                        </div>
                    </div>
                    <div class="order-total">
                        <div class="order-meta">Total Tagihan</div>
                        <div class="fw-bold fs-5 text-dark">Rp{{ number_format((float) $item->total_tagihan, 0, ',', '.') }}</div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 flex-wrap border-top mt-3 pt-3">
                    <a href="{{ route('pemesanan.show', $item) }}" class="btn btn-outline-primary btn-sm px-3">
                        Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </article>
    @empty
        <div class="card border rounded-3 text-center py-5">
            <div class="card-body">
                <i class="bi bi-inbox display-4 text-secondary"></i>
                <h5 class="fw-bold mt-3">Pesanan tidak ditemukan</h5>
                <p class="text-secondary mb-3">
                    {{ $search !== '' || $status !== 'Semua' ? 'Coba ubah kata kunci atau filter status.' : 'Kamu belum memiliki pesanan. Mulai pesan layanan CleanCare sekarang.' }}
                </p>
                @if ($search !== '' || $status !== 'Semua')
                    <a href="{{ route('pemesanan.index') }}" class="btn btn-outline-primary">Tampilkan Semua Pesanan</a>
                @else
                    <a href="{{ route('pemesanan.create') }}" class="btn btn-primary">Buat Pesanan Pertama</a>
                @endif
            </div>
        </div>
    @endforelse

    @if ($pemesanan->hasPages())
        <div class="mt-4">{{ $pemesanan->links('pagination::bootstrap-5') }}</div>
    @endif
</div>
@endsection