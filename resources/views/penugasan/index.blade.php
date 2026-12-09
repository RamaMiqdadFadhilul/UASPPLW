@extends('layouts.app')

@section('title', 'Penugasan Petugas')

@section('content')

<p class="text-muted">
    Tugaskan petugas untuk pemesanan yang telah lunas.
</p>

@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

@forelse ($pemesanan as $pesanan)

    <div class="card">

        <div class="card-header">
            <div class="d-flex justify-content-between">
                <h5>{{ $pesanan->nomor_pemesanan }}</h5>

                <span class="badge bg-success">
                    Pembayaran Lunas
                </span>
            </div>
        </div>

        <div class="card-body">

            <div class="row mb-4">

                <div class="col-md-6">

                    <p class="mb-2">
                        <strong>Pelanggan:</strong>
                        {{ $pesanan->pelanggan }}
                    </p>

                    <p class="mb-2">
                        <strong>Alamat:</strong>
                        {{ $pesanan->alamat_pengerjaan }}
                    </p>

                    <p class="mb-2">
                        <strong>Jadwal:</strong>
                        {{ $pesanan->tanggal_jadwal }}
                        {{ $pesanan->jam_mulai }}
                    </p>

                </div>

                <div class="col-md-6">

                    <p class="mb-2">
                        <strong>Total Tagihan:</strong>
                        Rp {{ number_format(
                            $pesanan->total_tagihan,
                            0, ',', '.'
                        ) }}
                    </p>

                    <p class="mb-2">
                        <strong>Status:</strong>
                        {{ $pesanan->status_pemesanan }}
                    </p>

                </div>

            </div>

            <h6>Petugas yang Ditugaskan</h6>

            @php
                $tugas = $penugasan->get(
                    $pesanan->id,
                    collect()
                );

                $assignedIds = $tugas->pluck('petugas_id');
            @endphp

            @forelse ($tugas as $item)

                <div class="d-flex justify-content-between
                            align-items-center border rounded p-2 mb-2">

                    <span>{{ $item->nama_lengkap }}</span>

                    <span class="badge bg-primary">
                        {{ $item->status_penugasan }}
                    </span>

                </div>

            @empty

                <p class="text-muted">
                    Belum ada petugas yang ditugaskan.
                </p>

            @endforelse

            <hr>

            <form method="POST"
                  action="{{ route('admin.penugasan.store', $pesanan->id) }}">

                @csrf

                <h6>Pilih Petugas</h6>

                @forelse ($petugas as $item)

                    <div class="form-check mb-3">

                        <input type="checkbox"
                               name="petugas_id[]"
                               value="{{ $item->id }}"
                               id="petugas-{{ $pesanan->id }}-{{ $item->id }}"
                               class="form-check-input"
                               @disabled($assignedIds->contains($item->id))>

                        <label class="form-check-label"
                               for="petugas-{{ $pesanan->id }}-{{ $item->id }}">

                            {{ $item->nama_lengkap }}

                            <small class="text-muted">
                                ({{ $item->keahlian ?? 'Petugas Cleaning' }})
                            </small>

                            @if ($assignedIds->contains($item->id))
                                — Sudah ditugaskan
                            @endif

                        </label>

                    </div>

                @empty

                    <p class="text-danger">
                        Tidak ada profil petugas aktif.
                    </p>

                @endforelse

                <button type="submit"
                        class="btn btn-primary"
                        @disabled($petugas->isEmpty() ||
                            $petugas->every(fn ($pt) =>
                                $assignedIds->contains($pt->id)
                            ))>

                    <i class="bi bi-person-check"></i>
                    Tugaskan Petugas

                </button>

            </form>

        </div>
    </div>

@empty

    <div class="card">
        <div class="card-body text-center py-5">

            <i class="bi bi-clipboard-check fs-1 text-muted"></i>

            <h5 class="mt-3">
                Belum Ada Pesanan Siap Dikerjakan
            </h5>

            <p class="text-muted">
                Pesanan akan muncul setelah pembayaran diverifikasi.
            </p>

        </div>
    </div>

@endforelse

{{ $pemesanan->links('pagination::bootstrap-5') }}

@endsection