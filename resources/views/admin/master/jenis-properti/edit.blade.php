@extends('layouts.app')

@section('title', 'Ubah Jenis Properti')

@section('content')
<div class="card">
    <div class="card-header"><h4 class="card-title">Ubah Jenis Properti</h4></div>
    <form action="{{ route('jenis-properti.update', $properti) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body">
            @include('admin.master.jenis-properti._form')
        </div>
        <div class="card-footer d-flex gap-2">
            <a href="{{ route('jenis-properti.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
