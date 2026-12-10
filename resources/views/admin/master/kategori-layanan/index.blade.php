@extends('layouts.app')

@section('title', 'Kategori Layanan')

@section('content')
<div class="card">
    
    <div class="card-body">
        <!-- Baris Pencarian (Kiri) & Tombol Tambah (Kanan) Sejajar -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
            <form method="GET" action="{{ route('kategori-layanan.index') }}" class="flex-grow-1" style="max-width: 450px;">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-search"></i>
                    </span>

                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           class="form-control"
                           placeholder="Cari kategori..."
                           aria-label="Cari kategori">

                    <button type="submit" class="btn btn-primary">
                        Cari
                    </button>

                    @if (request('q'))
                        <a href="{{ route('kategori-layanan.index') }}" class="btn btn-secondary">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <div>
                <a href="{{ route('kategori-layanan.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>
                    Tambah Kategori
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px">No</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th style="width: 180px">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($kategori as $k)
                        <tr>
                            <td>{{ $kategori->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $k->nama_kategori }}</td>
                            <td>{{ $k->deskripsi ?? '-' }}</td>
                            <td>
                                @if ($k->is_active)
                                    <span class="badge text-bg-success">Aktif</span>
                                @else
                                    <span class="badge text-bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('kategori-layanan.edit', $k->id_kategori) }}"
                                       class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i>
                                        Ubah
                                    </a>

                                    <form method="POST"
                                          action="{{ route('kategori-layanan.destroy', $k->id_kategori) }}"
                                          onsubmit="return confirm('Hapus kategori ini?')">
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
                            <td colspan="5" class="text-center text-muted py-4">
                                @if (request('q'))
                                    Tidak ada kategori yang sesuai dengan pencarian "{{ request('q') }}".
                                @else
                                    Belum ada data kategori.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $kategori->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection