@extends('layouts.app')

@section('title', 'Layanan')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <form method="GET" action="{{ route('layanan.index') }}" class="d-flex gap-2">
            <select name="kategori" class="form-select form-select-sm">
                <option value="">Semua kategori</option>
                @foreach ($daftarKategori as $k)
                    <option value="{{ $k->id_kategori }}"
                        {{ (string) request('kategori') === (string) $k->id_kategori ? 'selected' : '' }}>
                        {{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>
            <input type="text" name="q" value="{{ request('q') }}"
                   class="form-control form-control-sm" placeholder="Cari layanan...">
            <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
        </form>
        <a href="{{ route('layanan.create') }}" class="btn btn-primary btn-sm ms-auto">Tambah Layanan</a>
    </div>

    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead>
                <tr>
                    <th>No</th><th>Kategori</th><th>Nama Layanan</th>
                    <th>Harga</th><th>Durasi</th><th>Status</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($layanan as $l)
                    <tr>
                        <td>{{ $layanan->firstItem() + $loop->index }}</td>
                        <td>{{ $l->kategori->nama_kategori }}</td>
                        <td>{{ $l->nama_layanan }}</td>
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
                            <a href="{{ route('layanan.edit', $l->id_layanan) }}"
                               class="btn btn-warning btn-sm">Ubah</a>
                            <form method="POST" style="display:inline"
                                  action="{{ route('layanan.destroy', $l->id_layanan) }}"
                                  onsubmit="return confirm('Hapus layanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer">{{ $layanan->links() }}</div>
</div>
@endsection