@extends('layouts.app')

@section('title', 'Tambah Kategori Layanan')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('kategori-layanan.store') }}">
            @csrf
            @include('admin.master.kategori-layanan._form')
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('kategori-layanan.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection