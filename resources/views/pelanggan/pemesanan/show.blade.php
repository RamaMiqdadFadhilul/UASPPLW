@extends('layouts.pemesanan')

@section('title', 'Detail Pemesanan')

@section('pemesanan-content')

@php
    $statusColor = match ($pemesanan->status_pemesanan) {
        'Menunggu Verifikasi' => 'warning',
        'Menunggu Pembayaran' => 'info',
        'Siap Dikerjakan' => 'primary',
        'Dalam Pengerjaan' => 'primary',
        'Selesai' => 'success',
        'Ditolak', 'Dibatalkan' => 'danger',
        'Pembatalan Diajukan' => 'warning',
        default => 'secondary',
    };

    $totalDurasi = $detailPemesanan->sum(function ($detail) {
        return $detail->estimasi_durasi_menit * $detail->kuantitas;
    });

    $pembayaranTerakhir = $pemesanan->pembayaran
        ->sortByDesc('created_at')
        ->first();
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

        {{-- Dokumentasi Hasil Pekerjaan --}}
        @if ($dokumentasi->isNotEmpty())
            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-1">Dokumentasi Pekerjaan</h5>
                    <p class="text-muted small mb-3">Foto kondisi sebelum dan sesudah dikerjakan oleh petugas.</p>
                    <div class="row g-3">
                        @foreach ($dokumentasi as $foto)
                            <div class="col-12 col-sm-6">
                                <a href="{{ route('pemesanan.photo', [$pemesanan->id, $foto->id]) }}" target="_blank" rel="noopener noreferrer">
                                    <img src="{{ route('pemesanan.photo', [$pemesanan->id, $foto->id]) }}"
                                         alt="Foto {{ $foto->jenis_foto }} pekerjaan"
                                         class="w-100 rounded border"
                                         loading="lazy"
                                         style="height: 220px; object-fit: cover;">
                                </a>
                                <div class="d-flex justify-content-between align-items-center gap-2 mt-2">
                                    <span class="badge {{ $foto->jenis_foto === 'sesudah' ? 'text-bg-success' : 'text-bg-primary' }}">
                                        Foto {{ ucfirst($foto->jenis_foto) }}
                                    </span>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($foto->created_at)->format('d/m/Y H:i') }}</small>
                                </div>
                                @if ($foto->keterangan)
                                    <p class="small text-muted mt-1 mb-0">{{ $foto->keterangan }}</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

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

    {{-- Ringkasan Tagihan & Form Pembayaran --}}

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
                        Pemesanan kamu sedang menunggu verifikasi dari admin.
                    </div>

                @elseif ($pemesanan->status_pemesanan === 'Menunggu Verifikasi Pembayaran')

                    <h6 class="fw-bold mb-3">Pembayaran</h6>

                    <div class="alert alert-warning mb-0">
                        <i class="bi bi-hourglass-split me-1"></i>
                        Bukti pembayaran sudah dikirim. Silakan tunggu verifikasi admin.
                    </div>

                @elseif ($pemesanan->status_pemesanan === 'Menunggu Pembayaran')

                    <h6 class="fw-bold mb-3">Pembayaran</h6>

                    @if ($pembayaranTerakhir && $pembayaranTerakhir->status_pembayaran === 'Menunggu Verifikasi')

                        <div class="alert alert-warning mb-0">
                            <i class="bi bi-hourglass-split me-1"></i>
                            Bukti pembayaran sudah dikirim. Silakan tunggu verifikasi admin.
                        </div>

                    @else

                        @if ($pembayaranTerakhir && $pembayaranTerakhir->status_pembayaran === 'Ditolak')
                            <div class="alert alert-danger">
                                <strong>Pembayaran ditolak.</strong>
                                <p class="mb-0 mt-1 small">
                                    {{ $pembayaranTerakhir->catatan_admin ?? 'Silakan kirim ulang bukti pembayaran.' }}
                                </p>
                            </div>
                        @else
                            <p class="text-muted small mb-3">
                                Silakan lakukan pembayaran penuh untuk melanjutkan pesanan.
                            </p>
                        @endif

                        <form action="{{ route('pembayaran.store', $pemesanan) }}"
                              method="POST"
                              enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label">Metode Pembayaran</label>
                                <select name="metode_pembayaran" id="metodePembayaran" class="form-select" required>
                                    <option value="">Pilih metode</option>
                                    <option value="Transfer Bank">Transfer Bank</option>
                                    <option value="E-Wallet">E-Wallet / QRIS</option>
                                </select>
                            </div>

                            {{-- Info Rekening (Muncul jika pilih Transfer Bank) --}}
                            <div id="infoTransfer" class="alert alert-light border small mb-3 d-none">
                                <div class="text-muted">Transfer ke Rekening BCA:</div>
                                <div class="fw-bold fs-6 my-1">1234-5678-90</div>
                                <div class="text-muted">a.n. <strong>PT CleanCare Indonesia</strong></div>
                            </div>

                            {{-- QR Code Simulasi (Muncul jika pilih E-Wallet / QRIS) --}}
                            <div id="infoQr" class="border rounded p-3 text-center bg-light mb-3 d-none">
                                <div class="small fw-semibold mb-2">Scan QRIS untuk Membayar</div>
                                
                                @php
                                    $qrData = urlencode("SIMULASI-BAYAR|{$pemesanan->nomor_pemesanan}|Rp{$pemesanan->total_tagihan}");
                                @endphp
                                
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data={{ $qrData }}" 
                                     alt="QRIS Simulasi" 
                                     class="img-fluid rounded border bg-white p-2 mb-2">
                                     
                                <div class="text-muted" style="font-size: 0.75rem;">
                                    NMID: ID1020304050607 (Simulasi)<br>
                                    a.n. <strong>CleanCare Official</strong>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Bukti Pembayaran</label>
                                <input type="file"
                                       name="bukti_pembayaran"
                                       class="form-control"
                                       accept=".jpg,.jpeg,.png,.webp"
                                       required>
                                <small class="text-muted d-block mt-1">
                                    Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                                </small>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                {{ ($pembayaranTerakhir && $pembayaranTerakhir->status_pembayaran === 'Ditolak') ? 'Kirim Ulang Pembayaran' : 'Kirim Bukti Pembayaran' }}
                            </button>
                        </form>

                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                const selectMetode = document.getElementById('metodePembayaran');
                                const infoTransfer = document.getElementById('infoTransfer');
                                const infoQr = document.getElementById('infoQr');

                                if (selectMetode) {
                                    selectMetode.addEventListener('change', function () {
                                        infoTransfer.classList.add('d-none');
                                        infoQr.classList.add('d-none');

                                        if (this.value === 'Transfer Bank') {
                                            infoTransfer.classList.remove('d-none');
                                        } else if (this.value === 'E-Wallet') {
                                            infoQr.classList.remove('d-none');
                                        }
                                    });
                                }
                            });
                        </script>

                    @endif

                @elseif ($pembayaranTerakhir && $pembayaranTerakhir->status_pembayaran === 'Lunas')

                    <div class="alert alert-success mb-0">
                        <i class="bi bi-check-circle me-1"></i>
                        Pembayaran sudah lunas dan berhasil diverifikasi.
                    </div>

                @else

                    <div class="alert alert-light border mb-0">
                        Status saat ini:
                        <strong>{{ $pemesanan->status_pemesanan }}</strong>
                    </div>

                @endif

            </div>
        </div>

    </div>

</div>

@endsection