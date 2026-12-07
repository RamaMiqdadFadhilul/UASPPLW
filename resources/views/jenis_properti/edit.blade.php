
@extends('layouts.app')

@section('title', 'Ubah Jenis Properti')

@section('content')

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="card">
    <div class="card-header">
        <h4>Edit Jenis Properti</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('jenis-properti.update', $properti->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Jenis Properti</label>
                <input type="text" name="nama_jenis"
                       class="form-control"
                       value="{{ old('nama_jenis', $properti->nama_jenis) }}"
                       maxlength="100" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control"
                          rows="4">{{ old('deskripsi', $properti->deskripsi) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>

                <select name="is_active" class="form-select">
                    <option value="1"
                        {{ old('is_active', $properti->is_active) == 1 ? 'selected' : '' }}>
                        Aktif
                    </option>

                    <option value="0"
                        {{ old('is_active', $properti->is_active) == 0 ? 'selected' : '' }}>
                        Nonaktif
                    </option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="{{ route('jenis-properti.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>

@endsection
