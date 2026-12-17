@extends('layouts.app')

@section('title', 'Edit Role')

@section('content')
<div class="card">
    <div class="card-header"><h3 class="card-title">Edit Data Role</h3></div>
    <form action="{{ route('roles.update', $role) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body">
            @include('admin.master.roles._form')
        </div>
        <div class="card-footer d-flex gap-2">
            <a href="{{ route('roles.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
