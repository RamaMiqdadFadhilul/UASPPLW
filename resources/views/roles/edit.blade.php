@extends('layouts.app')

@section('title', 'Edit Role')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="bi bi-pencil-square me-2"></i>
            Edit Data Role
        </h3>
    </div>

    <form action="{{ route('roles.update', $role) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card-body">

            <div class="mb-3">
                <label for="nama_role" class="form-label">
                    Nama Role
                </label>

                <input type="text"
                       name="nama_role"
                       id="nama_role"
                       value="{{ old('nama_role', $role->nama_role) }}"
                       class="form-control @error('nama_role') is-invalid @enderror"
                       maxlength="255"
                       @readonly($role->isCore())
                       required>

                @error('nama_role')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror

                @if ($role->isCore())
                    <div class="form-text">
                        Nama role inti tidak dapat diubah karena
                        berkaitan dengan hak akses sistem.
                    </div>
                @endif
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">
                    Deskripsi
                </label>

                <textarea name="deskripsi"
                          id="deskripsi"
                          rows="4"
                          maxlength="1000"
                          class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $role->deskripsi) }}</textarea>

                @error('deskripsi')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

        </div>

        <div class="card-footer">
            <a href="{{ route('roles.index') }}"
               class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i>
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection