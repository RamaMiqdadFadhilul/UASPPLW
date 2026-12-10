@extends('layouts.app')

@section('content')
<div class="page-heading mb-3">
    <h3>Verifikasi Pemesanan</h3>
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

    {{-- TABEL 1: MENUNGGU VERIFIKASI --}}
    <div class="card mb-4">
        <div class="card-body">

            {{-- Baris Pencarian --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <form method="GET"
                      action="{{ route('admin.verifikasi-pemesanan.index') }}"
                      class="d-flex"
                      style="min-width: 320px; max-width: 450px; width: 100%;">
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>
                        <input
                            type="text"
                            name="search"
                            value="{{ $search }}"
                            class="form-control"
                            placeholder="Cari no. pesanan, pelanggan, atau alamat..."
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
                            <th>Jenis Properti</th>
                            <th>Jadwal</th>
                            <th>Total Tagihan</th>
                            <th style="width: 150px;">Status</th>
                            <th style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pemesanan as $item)
                            <tr>
                                <td>{{ $pemesanan->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold text-nowrap">
                                    {{ $item->nomor_pemesanan }}
                                </td>
                                <td>
                                    {{ $item->pelanggan->nama_lengkap ?? $item->pelanggan->name ?? '-' }}
                                </td>
                                <td>
                                    {{ $item->jenisProperti->nama_jenis ?? '-' }}
                                </td>
                                <td class="text-nowrap">
                                    <div>{{ optional($item->tanggal_jadwal)->format('d/m/Y') }}</div>
                                    <small class="text-muted">
                                        {{ substr($item->jam_mulai, 0, 5) }} - {{ optional($item->estimasi_selesai)->format('H:i') }}
                                    </small>
                                </td>
                                <td class="text-nowrap">
                                    Rp {{ number_format((float) $item->total_tagihan, 0, ',', '.') }}
                                </td>
                                <td>
                                    <span class="badge bg-warning text-dark">
                                        {{ $item->status_pemesanan }}
                                    </span>
                                </td>
                                <td class="text-nowrap">
                                    <a href="{{ route('admin.verifikasi-pemesanan.show', $item) }}"
                                       class="btn btn-primary btn-sm text-nowrap">
                                        <i class="bi bi-check2-square"></i> Periksa
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    Tidak ada pesanan yang menunggu verifikasi.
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

    {{-- TABEL 2: RIWAYAT PEMESANAN --}}
    <div class="page-heading mb-3 mt-4">
        <h4>Riwayat Pemesanan</h4>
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
                            <th>Jenis Properti</th>
                            <th>Total Tagihan</th>
                            <th style="width: 105px;">Keputusan</th>
                            <th>Catatan</th>
                            <th>Diverifikasi Oleh</th>
                            <th>Waktu</th>
                            <th style="width: 110px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayat as $r)
                            <tr>
                                <td>{{ $riwayat->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold text-nowrap">
                                    {{ $r->pemesanan->nomor_pemesanan ?? '-' }}
                                </td>
                                <td>
                                    {{ $r->pemesanan->pelanggan->nama_lengkap ?? $r->pemesanan->pelanggan->name ?? '-' }}
                                </td>
                                <td>
                                    {{ $r->pemesanan->jenisProperti->nama_jenis ?? '-' }}
                                </td>
                                <td class="text-nowrap">
                                    Rp {{ number_format((float) ($r->pemesanan->total_tagihan ?? 0), 0, ',', '.') }}
                                </td>
                                <td>
                                    @if ($r->status_verifikasi === 'disetujui')
                                        <span class="badge bg-success">Disetujui</span>
                                    @else
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </td>
                                <td title="{{ $r->catatan }}">
                                    {{ \Illuminate\Support\Str::limit($r->catatan, 40) ?: '-' }}
                                </td>
                                <td class="text-nowrap">
                                    {{ $r->admin->name ?? '-' }}
                                </td>
                                <td class="text-nowrap">
                                    {{ optional($r->waktu_verifikasi)->format('d/m/Y H:i') }}
                                </td>
                                <td class="text-nowrap">
                                    @if ($r->pemesanan)
                                        <a href="{{ route('admin.verifikasi-pemesanan.show', $r->pemesanan) }}"
                                           class="btn btn-info btn-sm text-dark text-nowrap">
                                            <i class="bi bi-eye"></i> Detail
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-4 text-muted">
                                    Belum ada riwayat verifikasi.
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
</div>
@endsection