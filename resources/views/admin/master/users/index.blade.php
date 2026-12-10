@extends('layouts.app')

@section('content')
<div class="page-heading">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h3>Master User (Petugas)</h3>
            <p class="text-subtitle text-muted mb-0">Kelola akun user dengan role Petugas</p>
        </div>
        <div class="d-flex gap-2">
            <form method="GET" action="{{ route('users.index') }}" class="d-flex gap-2">
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    class="form-control"
                    placeholder="Cari nama atau email"
                >
                <button type="submit" class="btn btn-outline-primary">Cari</button>
            </form>
            <a href="{{ route('users.create') }}" class="btn btn-primary">
                + Tambah Petugas
            </a>
        </div>
    </div>
</div>

<div class="page-content">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td class="fw-semibold">{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if ($user->is_active)
                                        <span class="badge bg-light-success text-success-emphasis">Aktif</span>
                                    @else
                                        <span class="badge bg-light-secondary text-secondary-emphasis">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-warning">
                                        Edit
                                    </a>
                                    @if ($user->is_active)
                                        <form
                                            method="POST"
                                            action="{{ route('users.destroy', $user) }}"
                                            class="d-inline"
                                            onsubmit="return confirm('Nonaktifkan akun petugas ini?');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                Nonaktifkan
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    Belum ada data user petugas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</div>
@endsection