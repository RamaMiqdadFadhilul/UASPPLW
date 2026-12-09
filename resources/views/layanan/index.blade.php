@extends('layouts.app')

@section('title', 'Layanan')

@section('content')
<div class="card">

    <div class="card-body">
        <!-- Baris Filter & Pencarian (Kiri) + Tombol Tambah (Kanan) Sejajar -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
            <form method="GET" action="{{ route('layanan.index') }}" class="d-flex flex-column flex-sm-row gap-2 flex-grow-1" style="max-width: 600px;">
                <select name="kategori" class="form-select" style="max-width: 200px;">
                    <option value="">Semua kategori</option>
                    @foreach ($daftarKategori as $k)
                        <option value="{{ $k->id_kategori }}"
                            {{ (string) request('kategori') === (string) $k->id_kategori ? 'selected' : '' }}>
                            {{ $k->nama_kategori }}
                        </option>
                    @endforeach
                </select>

                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-search"></i>
                    </span>

                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           class="form-control"
                           placeholder="Cari layanan..."
                           aria-label="Cari layanan">

                    <button type="submit" class="btn btn-primary">
                        Cari
                    </button>

                    @if (request('kategori') || request('q'))
                        <a href="{{ route('layanan.index') }}" class="btn btn-secondary">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <div>
                <a href="{{ route('layanan.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>
                    Tambah Layanan
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px">No</th>
                        <th style="width: 90px">Gambar</th>
                        <th>Kategori</th>
                        <th>Nama Layanan</th>
                        <th>Harga</th>
                        <th>Durasi</th>
                        <th>Status</th>
                        <th style="width: 180px">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($layanan as $l)
                        @php
                            $rawGambar = trim((string) ($l->gambar ?? ''));
                            $imgUrl = $rawGambar !== ''
                                ? (str_starts_with($rawGambar, 'http://') || str_starts_with($rawGambar, 'https://')
                                    ? $rawGambar
                                    : asset('storage/' . ltrim($rawGambar, '/')))
                                : null;
                        @endphp
                        <tr>
                            <td>{{ $layanan->firstItem() + $loop->index }}</td>
                            <td class="text-center">
                                @if ($imgUrl)
                                    <img src="{{ $imgUrl }}"
                                         alt="{{ $l->nama_layanan }}"
                                         class="rounded object-fit-cover border"
                                         style="width: 64px; height: 44px;">
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td>
                                <span>
                                    {{ $l->kategori->nama_kategori }}
                                </span>
                            </td>
                            <td class="fw-semibold">{{ $l->nama_layanan }}</td>
                            <td>Rp {{ number_format($l->harga_satuan, 0, ',', '.') }} / {{ str_replace('per ', '', $l->satuan_harga) }}</td>
                            <td>{{ $l->estimasi_durasi }} menit</td>
                            <td>
                                @if ($l->is_active)
                                    <span class="badge text-bg-success">Aktif</span>
                                @else
                                    <span class="badge text-bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('layanan.edit', $l->id_layanan) }}"
                                       class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i>
                                        Ubah
                                    </a>

                                    <form method="POST"
                                          action="{{ route('layanan.destroy', $l->id_layanan) }}"
                                          onsubmit="return confirm('Hapus layanan ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                @if (request('kategori') || request('q'))
                                    Tidak ada layanan yang sesuai dengan filter pencarian.
                                @else
                                    Belum ada data layanan.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $layanan->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection