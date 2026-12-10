@extends('layouts.auth')

@push('styles')
<style>
    body { display: block; background: #f8f9fb; min-height: 100vh; }
    .dashboard-container { max-width: 1200px; margin: auto; padding: 32px 20px; }
</style>
@endpush

@section('content')
    @include('layouts.partials.customer-navbar')

    <main class="dashboard-container">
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

        @yield('dashboard-content')

        <footer class="text-center text-muted small mt-5 pb-3">
            &copy; {{ date('Y') }} CleanCare. Cleaning Service &amp; Property Maintenance.
        </footer>
    </main>
@endsection