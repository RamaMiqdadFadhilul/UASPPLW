
@extends('layouts.app')

@section('content')
<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Verifikasi Pembayaran</h4>

        <form method="GET"
              action="{{ route('admin.verifikasi-pembayaran.index') }}"
              class="d-flex gap-2">

            <input
                type="text"
                name="search"
                value="{{ $search }}"
                class="form-control"
                placeholder="Cari no. pesanan / pelanggan"
            >

            <button type="submit" class="btn btn-primary">
                Cari
            </button>
        </form>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead>
                    <tr>
                        <th>No. Pesanan</th>
                        <th>Pelanggan</th>
                        <th>Jenis Properti</th>
                        <th>Metode Pembayaran</th>
                        <th>Nominal</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pembayaran as $item)
                        <tr>
                            <td>
                                <strong>
                                    {{ $item->pemesanan->nomor_pemesanan ?? '-' }}
                                </strong>
                            </td>

                            <td>
                                {{ $item->pemesanan->pelanggan->nama_lengkap ?? '-' }}
                            </td>

                            <td>
                                {{ $item->pemesanan->jenisProperti->nama_jenis ?? '-' }}
                            </td>

                            <td>
                                {{ $item->metode_pembayaran }}
                            </td>

                            <td>
                                Rp {{ number_format((float) $item->nominal, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="badge bg-warning text-dark">
                                    {{ $item->status_pembayaran }}
                                </span>
                            </td>

                            <td class="text-end">
                                <a
                                    href="{{ route('admin.verifikasi-pembayaran.show', $item) }}"
                                    class="btn btn-sm btn-outline-primary"
                                >
                                    Periksa & Verifikasi
                                </a>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Tidak ada pembayaran yang menunggu verifikasi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $pembayaran->links() }}
    </div>

</div>
@endsection
