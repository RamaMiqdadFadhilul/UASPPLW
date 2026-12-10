@extends('layouts.app')

@section('title', 'Tambah Layanan')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('layanan.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.master.layanan._form')
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('layanan.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection