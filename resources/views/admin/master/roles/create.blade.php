@extends('layouts.app')

@section('title', 'Tambah Role')

@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Tambah Role Baru</h3></div>
    <form action="{{ route('roles.store') }}" method="POST">
        @csrf
        <div class="card-body">
            @include('admin.master.roles._form')
            <div class="alert alert-info mb-0">Role baru tidak otomatis memiliki hak akses sistem.</div>
        </div>
        <div class="card-footer d-flex gap-2">
            <a href="{{ route('roles.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
    </form>
</div>
@endsection
