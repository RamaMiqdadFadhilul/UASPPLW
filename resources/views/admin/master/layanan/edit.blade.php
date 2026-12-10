@extends('layouts.app')

@section('title', 'Ubah Layanan')

@section('content')
<div class="card">
    <div class="card-body">
        <form method="POST" action="{{ route('layanan.update', $layanan->id_layanan) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.master.layanan._form')
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('layanan.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection