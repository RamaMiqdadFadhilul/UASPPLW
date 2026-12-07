
@extends('layouts.app')

@section('title', 'Tambah Jenis Properti')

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
        <h4>Tambah Jenis Properti</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('jenis-properti.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Jenis Properti</label>
                <input type="text" name="nama_jenis"
                       class="form-control"
                       value="{{ old('nama_jenis') }}"
                       maxlength="100" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Deskripsi</label>
                <textarea name="deskripsi" class="form-control"
                          rows="4">{{ old('deskripsi') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan
            </button>

            <a href="{{ route('jenis-properti.index') }}" class="btn btn-secondary">
                Kembali
            </a>
        </form>
    </div>
</div>

@endsection
