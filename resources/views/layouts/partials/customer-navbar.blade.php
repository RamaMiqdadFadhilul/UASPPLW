<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-primary" href="{{ route('landing') }}">
            <span class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-2" style="width: 32px; height: 32px;">
                <i class="bi bi-house-check-fill"></i>
            </span>
            <span>CleanCare</span>
        </a>

        @if (strtolower((string) optional(Auth::user()->role)->nama_role) !== 'petugas')
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCustomer" aria-controls="navbarCustomer" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
        @endif

        <div class="collapse navbar-collapse" id="navbarCustomer">
            @if (strtolower((string) optional(Auth::user()->role)->nama_role) !== 'petugas')
                <ul class="navbar-nav mx-auto gap-lg-3 my-2 my-lg-0">
                    <li class="nav-item"><a class="nav-link text-secondary fw-medium" href="{{ route('landing') }}#katalog-layanan">Katalog Layanan</a></li>
                    <li class="nav-item"><a class="nav-link text-secondary fw-medium" href="{{ route('landing') }}#alur-pemesanan">Alur Pemesanan</a></li>
                    <li class="nav-item"><a class="nav-link text-secondary fw-medium" href="{{ route('landing') }}#mengapa-cleancare">Tentang CleanCare</a></li>
                    <li class="nav-item"><a class="nav-link text-secondary fw-medium" href="{{ route('landing') }}#faq">FAQ</a></li>
                </ul>
            @else
                <div class="flex-grow-1"></div>
            @endif

            <div class="dropdown ms-lg-auto">
                <button class="btn btn-sm btn-outline-primary dropdown-toggle d-flex align-items-center gap-2 px-3" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle"></i>
                    <span>{{ strtolower((string) optional(Auth::user()->role)->nama_role) === 'petugas' ? 'Petugas CleanCare' : Auth::user()->name }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li><h6 class="dropdown-header">Halo, {{ Auth::user()->name }}!</h6></li>
                    <li>
                        <a class="dropdown-item" href="{{ strtolower((string) optional(Auth::user()->role)->nama_role) === 'petugas' ? route('petugas.dashboard') : route('pelanggan.dashboard') }}">
                            <i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard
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
        </div>
    </div>
</nav>