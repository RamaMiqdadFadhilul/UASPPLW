@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Detail Verifikasi Pembayaran</h4>

        <a href="{{ route('admin.verifikasi-pembayaran.index') }}"
           class="btn btn-outline-secondary">
            Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">

        {{-- Informasi Pembayaran --}}
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">Informasi Pembayaran</h5>
                </div>

                <div class="card-body">

                    <table class="table table-borderless">
                        <tr>
                            <th>No. Pesanan</th>
                            <td>
                                {{ $pembayaran->pemesanan->nomor_pemesanan ?? '-' }}
                            </td>
                        </tr>

                        <tr>
                            <th>Pelanggan</th>
                            <td>
                                {{ $pembayaran->pemesanan->pelanggan->nama_lengkap ?? '-' }}
                            </td>
                        </tr>

                        <tr>
                            <th>Jenis Properti</th>
                            <td>
                                {{ $pembayaran->pemesanan->jenisProperti->nama_jenis ?? '-' }}
                            </td>
                        </tr>

                        <tr>
                            <th>Metode Pembayaran</th>
                            <td>{{ $pembayaran->metode_pembayaran }}</td>
                        </tr>

                        <tr>
                            <th>Nominal</th>
                            <td>
                                <strong>
                                    Rp {{ number_format((float) $pembayaran->nominal, 0, ',', '.') }}
                                </strong>
                            </td>
                        </tr>

                        <tr>
                            <th>Waktu Pembayaran</th>
                            <td>
                                {{ $pembayaran->waktu_pembayaran
                                    ? $pembayaran->waktu_pembayaran->format('d/m/Y H:i')
                                    : '-' }}
                            </td>
                        </tr>

                        <tr>
                            <th>Status</th>
                            <td>
                                @if ($pembayaran->status_pembayaran === 'Menunggu Verifikasi')
                                    <span class="badge bg-warning text-dark">
                                        Menunggu Verifikasi
                                    </span>
                                @elseif ($pembayaran->status_pembayaran === 'Lunas')
                                    <span class="badge bg-success">
                                        Lunas
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        Ditolak
                                    </span>
                                @endif
                            </td>
                        </tr>

                    </table>

                </div>
            </div>
        </div>

        {{-- Bukti Pembayaran --}}
        <div class="col-md-6 mb-3">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-0">Bukti Pembayaran</h5>
                </div>

                <div class="card-body text-center">

                    @if ($pembayaran->bukti_pembayaran)
                        <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}"
                           target="_blank">

                            <img
                                src="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}"
                                alt="Bukti Pembayaran"
                                class="img-fluid rounded border"
                                style="max-height: 350px; cursor: zoom-in;"
                            >
                        </a>

                        <p class="text-muted mt-2 mb-0">
                            Klik gambar untuk melihat ukuran penuh.
                        </p>
                    @else
                        <p class="text-muted py-5">
                            Bukti pembayaran belum tersedia.
                        </p>
                    @endif

                </div>
            </div>
        </div>

    </div>

    {{-- Form Verifikasi --}}
    @if ($pembayaran->status_pembayaran === 'Menunggu Verifikasi')

        <div class="card mt-2">
            <div class="card-header">
                <h5 class="mb-0">Form Verifikasi Admin</h5>
            </div>

            <div class="card-body">

                <form
                    method="POST"
                    action="{{ route('admin.verifikasi-pembayaran.store', $pembayaran) }}"
                >
                    @csrf

                    <div class="mb-3">
                        <label class="form-label d-block">
                            Keputusan Verifikasi
                        </label>

                        <div class="form-check form-check-inline">
                            <input
                                class="form-check-input @error('keputusan') is-invalid @enderror"
                                type="radio"
                                name="keputusan"
                                id="keputusanLunas"
                                value="Lunas"
                                {{ old('keputusan') === 'Lunas' ? 'checked' : '' }}
                                required
                            >
                            <label class="form-check-label text-success fw-semibold" for="keputusanLunas">
                                Terima Pembayaran
                            </label>
                        </div>

                        <div class="form-check form-check-inline">
                            <input
                                class="form-check-input @error('keputusan') is-invalid @enderror"
                                type="radio"
                                name="keputusan"
                                id="keputusanDitolak"
                                value="Ditolak"
                                {{ old('keputusan') === 'Ditolak' ? 'checked' : '' }}
                                required
                            >
                            <label class="form-check-label text-danger fw-semibold" for="keputusanDitolak">
                                Tolak Pembayaran
                            </label>
                        </div>

                        @error('keputusan')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Catatan / Alasan (Wajib jika ditolak)
                        </label>

                        <textarea
                            name="catatan_admin"
                            rows="3"
                            class="form-control @error('catatan_admin') is-invalid @enderror"
                            placeholder="Contoh: Bukti transfer buram atau nominal tidak sesuai"
                        >{{ old('catatan_admin') }}</textarea>

                        @error('catatan_admin')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-start gap-2">

                        <button type="submit"
                                class="btn btn-primary"
                                onclick="return confirm('Apakah kamu yakin ingin menyimpan keputusan verifikasi ini?')">
                            Simpan Verifikasi
                        </button>

                        <a href="{{ route('admin.verifikasi-pembayaran.index') }}"
                           class="btn btn-secondary">
                            Batal
                        </a>

                    </div>

                </form>

            </div>
        </div>

    @else

        {{-- Riwayat Verifikasi --}}
        <div class="card mt-2">
            <div class="card-header">
                <h5 class="mb-0">Riwayat Verifikasi</h5>
            </div>

            <div class="card-body">
                <p>
                    <strong>Keputusan:</strong>
                    {{ $pembayaran->status_pembayaran }}
                </p>

                <p>
                    <strong>Catatan Admin:</strong>
                    {{ $pembayaran->catatan_admin ?? '-' }}
                </p>

                <p>
                    <strong>Diverifikasi oleh:</strong>
                    {{ $pembayaran->verifikator->nama_lengkap ?? '-' }}
                </p>

                <p class="mb-0">
                    <strong>Waktu Verifikasi:</strong>
                    {{ $pembayaran->waktu_verifikasi
                        ? $pembayaran->waktu_verifikasi->format('d/m/Y H:i')
                        : '-' }}
                </p>
            </div>
        </div>

    @endif

</div>
@endsection