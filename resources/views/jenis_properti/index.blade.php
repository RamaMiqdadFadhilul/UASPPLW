
@extends('jenis_properti.layout')

@section('content')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Data Jenis Properti</h4>

        <a href="{{ route('jenis-properti.create') }}" class="btn btn-primary">
            + Tambah Data
        </a>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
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
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('jenis-properti.edit', $properti->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Edit
                                </a>

                                @if($properti->is_active)
                                    <form action="{{ route('jenis-properti.destroy', $properti->id) }}"
                                          method="POST" class="d-inline">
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
                                Belum ada data jenis properti.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $jenisProperti->links('pagination::bootstrap-5') }}
    </div>
</div>

@endsection
