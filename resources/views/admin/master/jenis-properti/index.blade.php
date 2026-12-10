@extends('layouts.app')

@section('title', 'Jenis Properti')

@section('content')
<div class="card">

    <div class="card-body">
        <!-- Baris Pencarian (Kiri) & Tombol Tambah (Kanan) Sejajar -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
            <form method="GET" action="{{ route('jenis-properti.index') }}" class="flex-grow-1" style="max-width: 450px;">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-search"></i>
                    </span>

                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           class="form-control"
                           placeholder="Cari jenis properti..."
                           aria-label="Cari jenis properti">

                    <button type="submit" class="btn btn-primary">
                        Cari
                    </button>

                    @if (request('q'))
                        <a href="{{ route('jenis-properti.index') }}" class="btn btn-secondary">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <div>
                <a href="{{ route('jenis-properti.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-1"></i>
                    Tambah Properti
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px">No</th>
                        <th>Nama Jenis Properti</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th style="width: 210px">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($jenisProperti as $properti)
                        <tr>
                            <td>{{ $jenisProperti->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $properti->nama_jenis }}</td>
                            <td>{{ $properti->deskripsi ?? '-' }}</td>

                            <td>
                                @if ($properti->is_active)
                                    <span class="badge text-bg-success">Aktif</span>
                                @else
                                    <span class="badge text-bg-secondary">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('jenis-properti.edit', $properti->id) }}"
                                       class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i>
                                        Ubah
                                    </a>

                                    @if ($properti->is_active)
                                        <form method="POST"
                                              action="{{ route('jenis-properti.destroy', $properti->id) }}"
                                              onsubmit="return confirm('Nonaktifkan jenis properti ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="bi bi-slash-circle"></i>
                                                Nonaktifkan
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                @if (request('q'))
                                    Tidak ada jenis properti yang sesuai dengan pencarian "{{ request('q') }}".
                                @else
                                    Belum ada data jenis properti.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $jenisProperti->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection