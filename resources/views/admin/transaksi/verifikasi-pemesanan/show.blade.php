@extends('layouts.app')

@section('content')
<div class="container py-4">
    <a href="{{ route('admin.verifikasi-pemesanan.index') }}" class="btn btn-link px-0 mb-3">&larr; Kembali ke Daftar</a>

    <div class="card mb-4">
        <div class="card-header">
            <strong>Detail Pesanan: {{ $pemesanan->nomor_pemesanan }}</strong>
            <span class="badge bg-warning text-dark float-end">{{ $pemesanan->status_pemesanan }}</span>
        </div>
        <div class="card-body">
            <p><strong>Pelanggan:</strong> {{ $pemesanan->pelanggan->name ?? $pemesanan->pelanggan->nama_lengkap ?? '-' }}</p>
            <p><strong>Jenis Properti:</strong> {{ $pemesanan->jenisProperti->nama_jenis ?? '-' }}</p>
            <p><strong>Alamat Pengerjaan:</strong> {{ $pemesanan->alamat_pengerjaan }}</p>
            <p>
                <strong>Jadwal:</strong>
                {{ $pemesanan->tanggal_jadwal?->format('d/m/Y') ?? '-' }},
                {{ $pemesanan->jam_mulai ? substr((string) $pemesanan->jam_mulai, 0, 5) : '-' }}
                -
                {{
                    $pemesanan->estimasi_selesai instanceof \Carbon\CarbonInterface
                        ? $pemesanan->estimasi_selesai->format('H:i')
                        : ($pemesanan->estimasi_selesai ? substr((string) $pemesanan->estimasi_selesai, 0, 5) : '-')
                }}
            </p>
            <p><strong>Catatan Pelanggan:</strong> {{ $pemesanan->catatan_pelanggan ?: '-' }}</p>

            <h6 class="mt-4">Rincian Layanan</h6>
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th>Layanan</th>
                        <th>Harga Satuan (Snapshot)</th>
                        <th>Kuantitas</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pemesanan->detailPemesanan as $detail)
                        <tr>
                            <td>{{ $detail->layanan->nama_layanan ?? '-' }}</td>
                            <td>Rp {{ number_format((float) $detail->harga_satuan, 0, ',', '.') }}</td>
                            <td>{{ $detail->kuantitas }}</td>
                            <td>Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="text-end fs-5">
                <strong>Total Tagihan: Rp {{ number_format((float) $pemesanan->total_tagihan, 0, ',', '.') }}</strong>
            </div>
        </div>
    </div>

    @if ($pemesanan->status_pemesanan === 'Menunggu Verifikasi')
        <div class="card">
            <div class="card-header"><strong>Form Verifikasi Admin</strong></div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form
                    method="POST"
                    action="{{ route('admin.verifikasi-pemesanan.store', $pemesanan) }}"
                    onsubmit="return confirm('Yakin ingin menyimpan keputusan verifikasi untuk pesanan ini?');"
                >
                    @csrf

                    <div class="mb-3">
                        <label class="form-label d-block">Keputusan Verifikasi</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="keputusan" id="setuju" value="disetujui" {{ old('keputusan') === 'disetujui' ? 'checked' : '' }} required>
                            <label class="form-check-label text-success fw-semibold" for="setuju">Setujui Pesanan</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="keputusan" id="tolak" value="ditolak" {{ old('keputusan') === 'ditolak' ? 'checked' : '' }}>
                            <label class="form-check-label text-danger fw-semibold" for="tolak">Tolak Pesanan</label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="catatan" class="form-label">Catatan / Alasan (Wajib jika ditolak)</label>
                        <textarea name="catatan" id="catatan" rows="3" class="form-control" placeholder="Contoh: Lokasi di luar kota operasional atau jadwal penuh">{{ old('catatan') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">Simpan Verifikasi</button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection