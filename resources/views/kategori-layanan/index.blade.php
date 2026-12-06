@extends('layouts.app')

@section('title', 'Kategori Layanan')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center w-100">
        <form method="GET" action="{{ route('kategori-layanan.index') }}" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}"
                   class="form-control form-control-sm" placeholder="Cari kategori...">
            <button type="submit" class="btn btn-secondary btn-sm ml-auto">Cari</button>
        </form>
        <a href="{{ route('kategori-layanan.create') }}" class="btn btn-primary btn-sm ms-auto">Tambah Kategori</a>
    </div>

    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead>
                <tr><th>No</th><th>Nama Kategori</th><th>Deskripsi</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($kategori as $k)
                    <tr>
                        <td>{{ $kategori->firstItem() + $loop->index }}</td>
                        <td>{{ $k->nama_kategori }}</td>
                        <td>{{ $k->deskripsi }}</td>
                        <td>
                            @if ($k->is_active)
                                <span class="badge text-bg-success">Aktif</span>
                            @else
                                <span class="badge text-bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('kategori-layanan.edit', $k->id_kategori) }}"
                               class="btn btn-warning btn-sm">Ubah</a>
                            <form method="POST" style="display:inline"
                                  action="{{ route('kategori-layanan.destroy', $k->id_kategori) }}"
                                  onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer">{{ $kategori->links() }}</div>
</div>
@endsection