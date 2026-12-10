@extends('layouts.pemesanan')

@section('title', 'Riwayat Pemesanan')

@section('pemesanan-content')

<div class="d-flex justify-content-between
            align-items-center flex-wrap gap-3 mb-4">

    <div>
        <h2 class="fw-bold mb-1">Riwayat Pemesanan</h2>

        <p class="text-muted mb-0">
            Lihat dan pantau seluruh pemesanan kamu.
        </p>
    </div>

    <a href="{{ route('pemesanan.create') }}"
       class="btn btn-primary">

        <i class="bi bi-plus-circle me-1"></i>
        Buat Pemesanan

    </a>

</div>

<div class="card shadow-sm">
    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nomor Pemesanan</th>
                        <th>Tanggal Pemesanan</th>
                        <th>Jadwal Pengerjaan</th>
                        <th>Total Tagihan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($pemesanan as $item)

                        <tr>

                            <td>
                                {{ $pemesanan->firstItem() + $loop->index }}
                            </td>

                            <td class="fw-semibold">
                                {{ $item->nomor_pemesanan }}
                            </td>

                            <td>
                                {{ $item->created_at->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                {{ $item->tanggal_jadwal->format('d/m/Y') }}

                                <div class="text-muted small">
                                    {{ substr($item->jam_mulai, 0, 5) }}
                                </div>
                            </td>

                            <td class="fw-semibold">
                                Rp{{ number_format($item->total_tagihan, 2, ',', '.') }}
                            </td>

                            <td>

                                @php
                                    $statusColor = match ($item->status_pemesanan) {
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
                                @endphp

                                <span class="badge text-bg-{{ $statusColor }}">
                                    {{ $item->status_pemesanan }}
                                </span>

                            </td>

                            <td>

                                <a href="{{ route('pemesanan.show', $item) }}"
                                   class="btn btn-outline-primary btn-sm">

                                    <i class="bi bi-eye"></i>
                                    Detail

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="text-center py-5">

                                <i class="bi bi-inbox fs-1 text-muted"></i>

                                <h5 class="mt-3">
                                    Belum Ada Pemesanan
                                </h5>

                                <p class="text-muted">
                                    Kamu belum pernah melakukan pemesanan layanan.
                                </p>

                                <a href="{{ route('pemesanan.create') }}"
                                   class="btn btn-primary">

                                    Buat Pemesanan Pertama

                                </a>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">
            {{ $pemesanan->links('pagination::bootstrap-5') }}
        </div>

    </div>
</div>

@endsection