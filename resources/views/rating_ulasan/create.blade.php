@extends('layouts.pemesanan')

@section('title', 'Rating dan Ulasan')

@section('pemesanan-content')

<div class="mb-4">
    <h2 class="fw-bold">Rating dan Ulasan</h2>
    <p class="text-muted">
        Berikan penilaian terhadap layanan CleanCare.
    </p>
</div>

@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-body p-4">

        <div class="mb-4">
            <label class="text-muted">
                Nomor Pemesanan
            </label>

            <h5 class="fw-bold">
                {{ $pemesanan->nomor_pemesanan }}
            </h5>
        </div>

        <form method="POST"
              action="{{ route('rating-ulasan.store', $pemesanan->id) }}">

            @csrf

            <div class="mb-3">
                <label class="form-label">Rating</label>

                <select name="rating"
                        class="form-select" required>

                    <option value="">Pilih rating</option>

                    @for ($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}"
                            @selected(old('rating') == $i)>
                            {{ $i }} Bintang
                        </option>
                    @endfor

                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Ulasan</label>

                <textarea name="ulasan"
                          class="form-control"
                          rows="5"
                          maxlength="1000"
                          placeholder="Tuliskan pengalaman kamu...">{{ old('ulasan') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Kirim Ulasan
            </button>

            <a href="{{ route('pemesanan.show', $pemesanan->id) }}"
               class="btn btn-secondary">
                Kembali
            </a>

        </form>
    </div>
</div>

@endsection