@php
    $user = Auth::user();
    $roleName = strtolower((string) optional($user?->role)->nama_role);
    $isPetugas = $roleName === 'petugas' || ($user?->can('perform-service') ?? false);

    $brandUrl = $isPetugas
        ? (Route::has('petugas.dashboard') ? route('petugas.dashboard') : url('/petugas/dashboard'))
        : (Route::has('landing') ? route('landing') : url('/'));

    $dashboardUrl = $isPetugas
        ? (Route::has('petugas.dashboard') ? route('petugas.dashboard') : url('/petugas/dashboard'))
        : (Route::has('pelanggan.dashboard')
            ? route('pelanggan.dashboard')
            : (Route::has('dashboard.home') ? route('dashboard.home') : url('/home')));

    $settingUrl = Route::has('user.setting') ? route('user.setting') : url('/user/setting');
@endphp

<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-primary" href="{{ $brandUrl }}">
            <span class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-2" style="width: 32px; height: 32px;">
                <i class="bi bi-house-check-fill"></i>
            </span>
            <span>CleanCare</span>
        </a>

        @unless ($isPetugas)
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCustomer" aria-controls="navbarCustomer" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        @endunless

        <div class="collapse navbar-collapse" id="navbarCustomer">
            @unless ($isPetugas)
                <ul class="navbar-nav mx-auto gap-lg-3 my-2 my-lg-0">
                    <li class="nav-item"><a class="nav-link text-secondary fw-medium" href="{{ route('landing') }}#katalog-layanan">Katalog Layanan</a></li>
                    <li class="nav-item"><a class="nav-link text-secondary fw-medium" href="{{ route('landing') }}#alur-pemesanan">Alur Pemesanan</a></li>
                    <li class="nav-item"><a class="nav-link text-secondary fw-medium" href="{{ route('landing') }}#mengapa-cleancare">Tentang CleanCare</a></li>
                    <li class="nav-item"><a class="nav-link text-secondary fw-medium" href="{{ route('landing') }}#faq">FAQ</a></li>
                </ul>
            @else
                <div class="flex-grow-1"></div>
            @endunless

            @auth
                <div class="dropdown ms-lg-auto">
                    <button class="btn btn-sm btn-outline-primary dropdown-toggle d-flex align-items-center gap-2 px-3" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle"></i>
                        <span>{{ $user->name }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li><h6 class="dropdown-header">Halo, {{ $user->name }}!</h6></li>
                        <li>
                            <a class="dropdown-item" href="{{ $dashboardUrl }}">
                                <i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ $settingUrl }}">
                                <i class="bi bi-gear me-2 text-primary"></i>Setting
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @endauth
        </div>
    </div>
</nav>