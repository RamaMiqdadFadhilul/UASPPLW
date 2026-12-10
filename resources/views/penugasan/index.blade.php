@extends('layouts.app')

@section('title', 'Penugasan Petugas')

@section('content')
<div class="page-heading mb-3">
    <h3>Penugasan Petugas</h3>
</div>

<div class="page-content">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    {{-- TABEL 1: DAFTAR PESANAN SIAP DIKERJAKAN --}}
    <div class="card mb-4">
        <div class="card-body">

            {{-- Baris Pencarian --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <form method="GET"
                      action="{{ route('admin.penugasan.index') }}"
                      class="d-flex"
                      style="min-width: 320px; max-width: 450px; width: 100%;">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>
                        <input
                            type="text"
                            name="search"
                            value="{{ $search ?? '' }}"
                            class="form-control"
                            placeholder="Cari nomor pesanan atau pelanggan..."
                        >
                        <button type="submit" class="btn btn-primary">
                            Cari
                        </button>
                    </div>
                </form>
            </div>

            {{-- Tabel Data --}}
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>No. Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th style="width: 150px;">Status</th>
                            <th style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pemesanan as $item)
                            <tr>
                                <td>{{ $pemesanan->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold text-nowrap">{{ $item->nomor_pemesanan }}</td>
                                <td>{{ $item->nama_pelanggan ?? $item->pelanggan ?? '-' }}</td>
                                <td class="text-nowrap">
                                    {{ \Carbon\Carbon::parse($item->tanggal_jadwal)->format('d/m/Y') }}
                                </td>
                                <td class="text-nowrap">
                                    {{ substr($item->jam_mulai, 0, 5) }}
                                </td>
                                <td>
                                    @if ($item->status_pemesanan === 'Siap Dikerjakan')
                                        <span class="badge bg-info text-dark">{{ $item->status_pemesanan }}</span>
                                    @else
                                        <span class="badge bg-primary">{{ $item->status_pemesanan }}</span>
                                    @endif
                                </td>
                                <td class="text-nowrap">
                                    <a href="{{ route('admin.penugasan.show', $item->id) }}"
                                       class="btn btn-primary btn-sm text-nowrap">
                                        <i class="bi bi-person-plus-fill"></i> Atur Petugas
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Belum ada pesanan yang siap dikerjakan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($pemesanan->hasPages())
                <div class="mt-3">
                    {{ $pemesanan->links('pagination::bootstrap-5') }}
                </div>
            @endif

        </div>
    </div>

    {{-- TABEL 2: RIWAYAT PENUGASAN (jika $riwayat dikirim dari Controller) --}}
    @isset($riwayat)
        <div class="page-heading mb-3 mt-4">
            <h4>Riwayat Penugasan</h4>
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
                                <th>Petugas</th>
                                <th>Jadwal</th>
                                <th style="width: 155px;">Status Penugasan</th>
                                <th>Ditugaskan Oleh</th>
                                <th>Waktu Penugasan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($riwayat as $r)
                                @php
                                    $warna = match ($r->status_penugasan) {
                                        'Menunggu Konfirmasi' => 'bg-warning text-dark',
                                        'Diterima'            => 'bg-info text-dark',
                                        'Dalam Pengerjaan'    => 'bg-primary',
                                        'Selesai'             => 'bg-success',
                                        'Ditolak'             => 'bg-danger',
                                        default               => 'bg-secondary',
                                    };
                                @endphp
                                <tr>
                                    <td>{{ $riwayat->firstItem() + $loop->index }}</td>
                                    <td class="fw-semibold text-nowrap">{{ $r->nomor_pemesanan }}</td>
                                    <td>{{ $r->pelanggan }}</td>
                                    <td>{{ $r->petugas }}</td>
                                    <td class="text-nowrap">
                                        {{ \Carbon\Carbon::parse($r->tanggal_jadwal)->format('d/m/Y') }}
                                        <span class="text-muted">({{ substr($r->jam_mulai, 0, 5) }})</span>
                                    </td>
                                    <td class="text-nowrap">
                                        <span class="badge {{ $warna }}">{{ $r->status_penugasan }}</span>
                                    </td>
                                    <td class="text-nowrap">{{ $r->admin ?? '-' }}</td>
                                    <td class="text-nowrap">
                                        {{ $r->waktu_penugasan ? \Carbon\Carbon::parse($r->waktu_penugasan)->format('d/m/Y H:i') : '-' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        Belum ada riwayat penugasan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($riwayat->hasPages())
                    <div class="mt-3">
                        {{ $riwayat->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>
    @endisset
</div>
@endsection