@extends('layouts.pekerjaan')

@section('title', 'Penugasan Saya')

@section('work-content')

<div class="page-banner mb-4">

    <span class="badge bg-white text-primary mb-3">
        Petugas
    </span>

    <h2 class="fw-bold">
        Penugasan Saya
    </h2>

    <p class="mb-0 opacity-75">
        Lihat dan kelola seluruh penugasan pekerjaan
        yang diberikan oleh admin.
    </p>

</div>

<div class="d-flex justify-content-between
            align-items-center flex-wrap gap-2 mb-3">

    <div>
        <h5 class="fw-bold mb-1">
            Daftar Penugasan
        </h5>

        <small class="text-muted">
            Total {{ $penugasan->total() }} penugasan
        </small>
    </div>

    @if (Route::has('petugas.dashboard'))

        <a href="{{ route('petugas.dashboard') }}"
           class="btn btn-outline-secondary">

            <i class="bi bi-arrow-left"></i>
            Dashboard

        </a>

    @endif

</div>

<div class="card work-card">

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-hover mb-0">

                <thead class="table-light">

                    <tr>
                        <th>No.</th>
                        <th>Nomor Pemesanan</th>
                        <th>Jadwal</th>
                        <th>Alamat</th>
                        <th>Status Penugasan</th>
                        <th>Status Pekerjaan</th>
                        <th>Aksi</th>
                    </tr>

                </thead>

                <tbody>

                    @forelse ($penugasan as $item)

                        @php
                            $warnaPenugasan = match (
                                $item->status_penugasan
                            ) {
                                'Menunggu Konfirmasi' => 'warning',
                                'Diterima' => 'primary',
                                'Ditolak' => 'danger',
                                'Dalam Pengerjaan' => 'info',
                                'Selesai' => 'success',
                                'Dibatalkan' => 'secondary',
                                default => 'secondary',
                            };

                            $warnaPekerjaan = match (
                                $item->status_pekerjaan
                            ) {
                                'Menunggu Pengerjaan' => 'secondary',
                                'Menuju Lokasi' => 'primary',
                                'Dalam Pengerjaan' => 'info',
                                'Selesai' => 'success',
                                default => 'secondary',
                            };
                        @endphp

                        <tr>

                            <td>
                                {{ $penugasan->firstItem()
                                    + $loop->index }}
                            </td>

                            <td class="fw-semibold">
                                {{ $item->nomor_pemesanan }}
                            </td>

                            <td>

                                {{ \Carbon\Carbon::parse(
                                    $item->tanggal_jadwal
                                )->format('d/m/Y') }}

                                <div class="small text-muted">
                                    {{ substr(
                                        $item->jam_mulai,
                                        0,
                                        5
                                    ) }}
                                </div>

                            </td>

                            <td style="min-width: 180px;">

                                {{ \Illuminate\Support\Str::limit(
                                    $item->alamat_pengerjaan,
                                    70
                                ) }}

                            </td>

                            <td>

                                <span class="badge
                                    bg-{{ $warnaPenugasan }}
                                    text-dark
                                    bg-opacity-25">

                                    {{ $item->status_penugasan }}

                                </span>

                            </td>

                            <td>

                                <span class="badge
                                    bg-{{ $warnaPekerjaan }}
                                    text-dark
                                    bg-opacity-25">

                                    {{ $item->status_pekerjaan
                                        ?? 'Belum tersedia' }}

                                </span>

                            </td>

                            <td>

                                <a href="{{ route(
                                    'petugas.pekerjaan.show',
                                    $item->id
                                ) }}"
                                   class="btn btn-outline-primary
                                          btn-sm text-nowrap">

                                    <i class="bi bi-eye"></i>
                                    Detail

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7"
                                class="text-center py-5">

                                <i class="bi bi-clipboard-x
                                          display-5 text-muted">
                                </i>

                                <h5 class="mt-3">
                                    Belum ada penugasan
                                </h5>

                                <p class="text-muted mb-0">
                                    Penugasan dari admin akan
                                    ditampilkan di halaman ini.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    @if ($penugasan->hasPages())

        <div class="card-footer bg-white">

            {{ $penugasan->links(
                'pagination::bootstrap-5'
            ) }}

        </div>

    @endif

</div>

@endsection