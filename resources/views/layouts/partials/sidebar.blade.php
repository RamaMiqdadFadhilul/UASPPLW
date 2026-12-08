
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
    <div class="sidebar-brand">
        <a href="/dashboard" class="brand-link">
            <span class="brand-text fw-light">CleanCare</span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu">

                <li class="nav-item">
                    <a href="/dashboard"
                       class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-speedometer"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="/kategori-layanan"
                       class="nav-link {{ request()->is('kategori-layanan*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-tags"></i>
                        <p>Kategori Layanan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="/layanan"
                    class="nav-link {{ request()->is('layanan*') ? 'active' : '' }}">
                        <i class="nav-icon bi bi-brush"></i>
                        <p>Layanan</p>
                    </a>
                </li>

                @if(Route::has('jenis-properti.index'))
                    <li class="nav-item">
                        <a href="{{ route('jenis-properti.index') }}"
                           class="nav-link {{ request()->is('jenis-properti*') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-house-door"></i>
                            <p>Jenis Properti</p>
                        </a>
                    </li>
                                       @can('manage-roles')
                        <li class="nav-item">
                            <a href="{{ route('roles.index') }}"
                               class="nav-link {{ request()->routeIs('roles.*') ? 'active' : '' }}">
                                <i class="nav-icon bi bi-shield-lock"></i>
                                <p>Master Role</p>
                            </a>
                        </li>
                    @endcan
                @endif

            </ul>
        </nav>
    </div>
</aside>
