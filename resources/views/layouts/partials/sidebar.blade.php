<div id="sidebar">
    <div class="sidebar-wrapper active">

        <div class="sidebar-header position-relative">
            <div class="d-flex justify-content-between align-items-center">

                <div class="logo">
                    <a href="{{ route('dashboard') }}"
                       class="fs-4 fw-bold text-primary">
                        CleanCare
                    </a>
                </div>

                {{-- Toggle Dark/Light Mode --}}
                <div class="theme-toggle d-flex gap-2 align-items-center mt-2">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="20"
                         height="20"
                         viewBox="0 0 21 21"
                         aria-hidden="true">

                        <g fill="none"
                           fill-rule="evenodd"
                           stroke="currentColor"
                           stroke-linecap="round"
                           stroke-linejoin="round">

                            <path d="M10.5 14.5c2.219 0 4-1.763 4-3.982a4.003 4.003 0 0 0-4-4.018c-2.219 0-4 1.781-4 4c0 2.219 1.781 4 4 4zM4.136 4.136L5.55 5.55m9.9 9.9l1.414 1.414M1.5 10.5h2m14 0h2M4.135 16.863L5.55 15.45m9.899-9.9l1.414-1.415M10.5 19.5v-2m0-14v-2"
                                  opacity=".3">
                            </path>

                            <g transform="translate(-210 -1)">
                                <path d="M220.5 2.5v2m6.5.5l-1.5 1.5"></path>
                                <circle cx="220.5" cy="11.5" r="4"></circle>
                                <path d="m214 5l1.5 1.5m5 14v-2m6.5-.5l-1.5-1.5M214 18l1.5-1.5m-4-5h2m14 0h2"></path>
                            </g>

                        </g>
                    </svg>

                    <div class="form-check form-switch fs-6">
                        <input class="form-check-input me-0"
                               type="checkbox"
                               id="toggle-dark"
                               style="cursor: pointer">

                        <label class="form-check-label"
                               for="toggle-dark">
                        </label>
                    </div>

                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="20"
                         height="20"
                         viewBox="0 0 24 24"
                         aria-hidden="true">

                        <path fill="currentColor"
                              d="m17.75 4.09l-2.53 1.94l.91 3.06l-2.63-1.81l-2.63 1.81l.91-3.06l-2.63-1.94L12.44 4l1.06-3l1.06 3l3.19.09m3.5 6.91l-1.64 1.25l.59 1.98l-1.7-1.17l-1.7 1.17l.59-1.98L15.75 11l2.06-.05L18.5 9l.69 1.95l2.06.05m-2.28 4.95c.83-.08 1.72 1.1 1.19 1.85c-.32.45-.66.87-1.08 1.27C15.17 23 8.84 23 4.94 19.07c-3.91-3.9-3.91-10.24 0-14.14c.4-.4.82-.76 1.27-1.08c.75-.53 1.93.36 1.85 1.19c-.27 2.86.69 5.83 2.89 8.02a9.96 9.96 0 0 0 8.02 2.89m-1.64 2.02c-2.77.22-5.64-1.38-7.82-3.55c-2.17-2.19-3.33-5-3.49-7.82c-2.81 3.14-2.7 7.96.31 10.98c3.02 3.01 7.84 3.12 10.98.31Z">
                        </path>
                    </svg>

                </div>

                <div class="sidebar-toggler x">
                    <a href="#"
                       class="sidebar-hide d-xl-none d-block">
                        <i class="bi bi-x bi-middle"></i>
                    </a>
                </div>

            </div>
        </div>

        <div class="sidebar-menu">
            <ul class="menu">

                {{-- MENU UTAMA --}}
                <li class="sidebar-title">
                    Menu Utama
                </li>

                <li class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}"
                       class="sidebar-link">

                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>

                    </a>
                </li>

                {{-- DATA MASTER --}}
                @can('manage-master-data')

                    <li class="sidebar-title">
                        Data Master
                    </li>

                    <li class="sidebar-item {{ request()->routeIs('kategori-layanan.*') ? 'active' : '' }}">
                        <a href="{{ route('kategori-layanan.index') }}"
                           class="sidebar-link">

                            <i class="bi bi-tags-fill"></i>
                            <span>Kategori Layanan</span>

                        </a>
                    </li>

                    <li class="sidebar-item {{ request()->routeIs('layanan.*') ? 'active' : '' }}">
                        <a href="{{ route('layanan.index') }}"
                           class="sidebar-link">

                            <i class="bi bi-brush-fill"></i>
                            <span>Layanan</span>

                        </a>
                    </li>

                    @if (Route::has('jenis-properti.index'))

                        <li class="sidebar-item {{ request()->routeIs('jenis-properti.*') ? 'active' : '' }}">
                            <a href="{{ route('jenis-properti.index') }}"
                               class="sidebar-link">

                                <i class="bi bi-house-door-fill"></i>
                                <span>Jenis Properti</span>

                            </a>
                        </li>

                    @endif

                @endcan

                {{-- MASTER ROLE --}}
                @can('manage-roles')

                    @if (Route::has('roles.index'))

                        <li class="sidebar-item {{ request()->routeIs('roles.*') ? 'active' : '' }}">
                            <a href="{{ route('roles.index') }}"
                               class="sidebar-link">

                                <i class="bi bi-shield-lock-fill"></i>
                                <span>Master Role</span>

                            </a>
                        </li>

                    @endif

                @endcan

                {{-- MASTER USER --}}
                @can('manage-master-data')

                    @if (Route::has('users.index'))

                        <li class="sidebar-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <a href="{{ route('users.index') }}"
                               class="sidebar-link">

                                <i class="bi bi-person-badge-fill"></i>
                                <span>Master User</span>

                            </a>
                        </li>

                    @endif

                    {{-- TRANSAKSI --}}
                    <li class="sidebar-title">
                        Transaksi
                    </li>

                    {{-- T2 - Verifikasi Pemesanan --}}
                    @if (Route::has('admin.verifikasi-pemesanan.index'))

                        <li class="sidebar-item {{ request()->routeIs('admin.verifikasi-pemesanan.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.verifikasi-pemesanan.index') }}"
                               class="sidebar-link d-flex justify-content-between align-items-center">

                                <span>
                                    <i class="bi bi-clipboard-check-fill"></i>
                                    <span>Verifikasi Pemesanan</span>
                                </span>

                                @if (($jumlahMenungguVerifikasi ?? 0) > 0)

                                    <span class="badge bg-light-warning text-warning-emphasis rounded-pill">
                                        {{ $jumlahMenungguVerifikasi }}
                                    </span>

                                @endif

                            </a>
                        </li>

                    @endif

                    {{-- T5 - Verifikasi Pembayaran --}}
                    @if (Route::has('admin.verifikasi-pembayaran.index'))

                        <li class="sidebar-item {{ request()->routeIs('admin.verifikasi-pembayaran.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.verifikasi-pembayaran.index') }}"
                               class="sidebar-link d-flex justify-content-between align-items-center">

                                <span>
                                    <i class="bi bi-wallet-fill"></i>
                                    <span>Verifikasi Pembayaran</span>
                                </span>

                                @if (($jumlahMenungguPembayaran ?? 0) > 0)

                                    <span class="badge bg-light-warning text-warning-emphasis rounded-pill">
                                        {{ $jumlahMenungguPembayaran }}
                                    </span>

                                @endif

                            </a>
                        </li>

                    @endif

                    {{-- Penugasan Petugas --}}
                    @if (Route::has('admin.penugasan.index'))
                        <li class="sidebar-item {{ request()->routeIs('admin.penugasan.*') ? 'active' : '' }}">
                            <a href="{{ route('admin.penugasan.index') }}" class="sidebar-link">
                                <i class="bi bi-person-check-fill"></i>
                                <span>Penugasan Petugas</span>
                            </a>
                        </li>
                    @endif

                    {{-- LAPORAN OPERASIONAL --}}
                    <li class="sidebar-title">
                        Laporan Operasional
                    </li>

                    {{-- R1 - Laporan Pendapatan --}}
                    @if (Route::has('laporan.pendapatan'))

                        <li class="sidebar-item {{ request()->routeIs('laporan.pendapatan') ? 'active' : '' }}">
                            <a href="{{ route('laporan.pendapatan') }}"
                               class="sidebar-link">

                                <i class="bi bi-cash-stack"></i>
                                <span>Laporan Pendapatan</span>

                            </a>
                        </li>

                    @endif

                    {{-- R2 - Layanan Terpopuler --}}
                    @if (Route::has('laporan.layanan'))

                        <li class="sidebar-item {{ request()->routeIs('laporan.layanan') ? 'active' : '' }}">
                            <a href="{{ route('laporan.layanan') }}"
                               class="sidebar-link">

                                <i class="bi bi-bar-chart-fill"></i>
                                <span>Layanan Terpopuler</span>

                            </a>
                        </li>

                    @endif

                    {{-- R3 - Produktivitas Petugas --}}
                    @if (Route::has('laporan.produktivitas'))

                        <li class="sidebar-item {{ request()->routeIs('laporan.produktivitas') ? 'active' : '' }}">
                            <a href="{{ route('laporan.produktivitas') }}"
                               class="sidebar-link">

                                <i class="bi bi-people-fill"></i>
                                <span>Produktivitas Petugas</span>

                            </a>
                        </li>

                    @endif

                    {{-- R4 - Rekapitulasi Pemesanan --}}
                    @if (Route::has('laporan.pemesanan'))

                        <li class="sidebar-item {{ request()->routeIs('laporan.pemesanan') ? 'active' : '' }}">
                            <a href="{{ route('laporan.pemesanan') }}"
                               class="sidebar-link">

                                <i class="bi bi-receipt"></i>
                                <span>Rekapitulasi Pemesanan</span>

                            </a>
                        </li>

                    @endif

                @endcan

            </ul>
        </div>

    </div>
</div>