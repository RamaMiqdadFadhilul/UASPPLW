
@extends('layouts.app')

@section('title', 'Jenis Properti')

@section('content')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center w-100">

        <form method="GET" action="{{ route('jenis-properti.index') }}" class="d-flex gap-2">

            <input type="text" name="q"
                   value="{{ request('q') }}"
                   class="form-control form-control-sm"
                   placeholder="Cari jenis properti...">

            <button type="submit" class="btn btn-secondary btn-sm">
                Cari
            </button>

        </form>

        <a href="{{ route('jenis-properti.create') }}"
           class="btn btn-primary btn-sm ms-auto">
            Tambah Properti
        </a>

    </div>

    <div class="card-body p-0">
        <div class="table-responsive">

            <table class="table table-striped mb-0">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Jenis Properti</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($jenisProperti as $properti)

                        <tr>
                            <td>{{ $jenisProperti->firstItem() + $loop->index }}</td>
                            <td>{{ $properti->nama_jenis }}</td>
                            <td>{{ $properti->deskripsi ?? '-' }}</td>

                            <td>
                                @if($properti->is_active)
                                    <span class="badge text-bg-success">Aktif</span>
                                @else
                                    <span class="badge text-bg-secondary">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('jenis-properti.edit', $properti->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Ubah
                                </a>

                                @if($properti->is_active)

                                    <form method="POST"
                                          action="{{ route('jenis-properti.destroy', $properti->id) }}"
                                          class="d-inline">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Nonaktifkan
                                        </button>

                                    </form>

                                @endif
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada data.
                            </td>
                        </tr>

                    @endforelse
                </tbody>

            </table>

        </div>
    </div>

    <div class="card-footer">
        {{ $jenisProperti->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection
