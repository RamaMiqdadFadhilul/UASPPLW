@extends('layouts.app')

@section('title', 'Ubah Kategori Layanan')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('kategori-layanan.update', $kategori->id_kategori) }}">
            @csrf
            @method('PUT')
            @include('admin.master.kategori-layanan._form')
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('kategori-layanan.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection