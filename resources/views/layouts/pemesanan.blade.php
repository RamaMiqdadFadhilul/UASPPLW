@extends('layouts.auth')

@push('styles')
<style>
    body { display: block; background: #f8f9fb; min-height: 100vh; }
    .booking-container { max-width: 1200px; margin: auto; }
    .booking-summary { position: sticky; top: 20px; }
</style>
@endpush

@section('content')
    @include('layouts.partials.customer-navbar')

    <main class="container booking-container py-4">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('pemesanan-content')
    </main>
@endsection