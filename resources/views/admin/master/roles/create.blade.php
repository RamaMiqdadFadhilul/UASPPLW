@extends('layouts.app')

@section('title', 'Tambah Role')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="bi bi-plus-circle me-2"></i>
            Tambah Role Baru
        </h3>
    </div>

    <form action="{{ route('roles.store') }}" method="POST">
        @csrf

        <div class="card-body">

            <div class="mb-3">
                <label for="nama_role" class="form-label">
                    Nama Role
                    <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="nama_role"
                       id="nama_role"
                       value="{{ old('nama_role') }}"
                       class="form-control @error('nama_role') is-invalid @enderror"
                       placeholder="Masukkan nama role"
                       maxlength="255"
                       required>

                @error('nama_role')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">
                    Deskripsi
                </label>

                <textarea name="deskripsi"
                          id="deskripsi"
                          rows="4"
                          maxlength="1000"
                          class="form-control @error('deskripsi') is-invalid @enderror"
                          placeholder="Masukkan deskripsi role">{{ old('deskripsi') }}</textarea>

                @error('deskripsi')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="alert alert-info mb-0">
                <i class="bi bi-info-circle me-1"></i>
                Role baru tidak otomatis memiliki hak akses sistem.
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
                Simpan
            </button>
        </div>
    </form>
</div>
@endsection