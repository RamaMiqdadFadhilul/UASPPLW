@extends('layouts.app')

@section('content')
<div class="page-heading">
    <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-secondary mb-2">
        &larr; Kembali ke Daftar
    </a>
    <h3>Tambah User Petugas</h3>
</div>

<div class="page-content">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('users.store') }}">
                @csrf
                @include('admin.master.users._form', ['isEdit' => false])

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('users.index') }}" class="btn btn-light">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection