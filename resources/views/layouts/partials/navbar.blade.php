<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                    <i class="bi bi-list"></i>
                </a>
            </li>
        </ul>

        <ul class="navbar-nav ms-auto">
            <li class="nav-item">
                <span class="nav-link">
                    {{ Auth::user()?->name ?? 'Tamu' }}
                </span>
            </li>

            @auth
                @if (Route::has('logout'))
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button type="submit"
                                    class="btn btn-link nav-link">
                                <i class="bi bi-box-arrow-right me-1"></i>
                                Keluar
                            </button>
                        </form>
                    </li>
                @endif
            @endauth
        </ul>
    </div>
</nav>