@extends('layouts.pekerjaan')

@php
    $judulHalaman = match ($filter ?? null) {
        'jadwal' => 'Jadwal Kerja',
        'pelaksanaan' => 'Pelaksanaan Pekerjaan',
        'riwayat' => 'Riwayat Pekerjaan',
        default => 'Penugasan Saya',
    };

    $deskripsiHalaman = match ($filter ?? null) {
        'jadwal' => 'Lihat tanggal, jam, dan lokasi pada daftar penugasan kamu.',
        'pelaksanaan' => 'Pilih penugasan untuk memperbarui progres dan dokumentasi pekerjaan.',
        'riwayat' => 'Lihat status pekerjaan yang pernah ditugaskan.',
        default => 'Pantau status, jadwal, dan riwayat penugasan pekerjaan CleanCare kamu.',
    };
@endphp

@section('title', $judulHalaman)

@section('work-content')

<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">{{ $judulHalaman }}</h2>
        <p class="text-muted mb-0">{{ $deskripsiHalaman }}</p>
    </div>

    @if (Route::has('petugas.dashboard'))
        <a href="{{ route('petugas.dashboard') }}" class="btn btn-outline-primary px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
    @endif
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h5 class="fw-bold mb-0">Daftar Penugasan</h5>
            <span class="text-muted small">{{ $penugasan->total() }} penugasan</span>
        </div>

        @if ($penugasan->isEmpty())
            <div class="text-center py-5 border rounded-3 bg-light bg-opacity-50">
                <i class="bi bi-clipboard-x display-5 text-muted"></i>
                <h6 class="fw-bold mt-3 mb-1">Belum ada penugasan</h6>
                <p class="text-muted small mb-0">Penugasan dari admin akan ditampilkan di halaman ini.</p>
            </div>
        @else
            <div class="d-flex flex-column gap-3">
                @foreach ($penugasan as $item)
                    @php
                        $warnaPenugasan = match ($item->status_penugasan) {
                            'Menunggu Konfirmasi' => 'warning',
                            'Diterima' => 'primary',
                            'Ditolak' => 'danger',
                            'Dalam Pengerjaan' => 'info',
                            'Selesai' => 'success',
                            'Dibatalkan' => 'secondary',
                            default => 'secondary',
                        };

                        $warnaPekerjaan = match ($item->status_pekerjaan) {
                            'Menunggu Pengerjaan' => 'secondary',
                            'Menuju Lokasi' => 'primary',
                            'Dalam Pengerjaan' => 'info',
                            'Selesai' => 'success',
                            default => 'secondary',
                        };
                    @endphp

                    <div class="border rounded-3 p-3 p-md-4 bg-white">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <span class="badge bg-{{ $warnaPenugasan }}-subtle text-{{ $warnaPenugasan }} border border-{{ $warnaPenugasan }}-subtle">
                                    {{ $item->status_penugasan }}
                                </span>
                                <span class="badge bg-{{ $warnaPekerjaan }}-subtle text-{{ $warnaPekerjaan }} border border-{{ $warnaPekerjaan }}-subtle">
                                    {{ $item->status_pekerjaan ?? 'Belum tersedia' }}
                                </span>
                                <span class="text-muted small">
                                    #{{ $penugasan->firstItem() + $loop->index }}
                                </span>
                            </div>

                            <span class="text-muted small fw-medium">
                                {{ $item->nomor_pemesanan }}
                            </span>
                        </div>

                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 pt-2 border-top">
                            <div class="d-flex flex-column gap-1 small text-muted">
                                <div class="fw-semibold text-dark fs-6">
                                    Jadwal {{ \Carbon\Carbon::parse($item->tanggal_jadwal)->format('d M Y') }} · {{ substr($item->jam_mulai, 0, 5) }}
                                </div>
                                <div>
                                    <i class="bi bi-geo-alt me-1"></i>{{ $item->alamat_pengerjaan }}
                                </div>
                            </div>

                            <a href="{{ route('petugas.pekerjaan.show', $item->id) }}" class="btn btn-outline-primary btn-sm px-3 align-self-start align-self-md-end text-nowrap">
                                Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($penugasan->hasPages())
                <div class="mt-4">
                    {{ $penugasan->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @endif
    </div>
</div>

@endsection