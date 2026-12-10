<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CleanCare — Kebersihan Rumah & Perawatan Properti</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light text-dark">

    @php
        $loginUrl = Route::has('login') ? route('login') : url('/login');
        $registerUrl = Route::has('register') ? route('register') : url('/register');
        $dashboardHomeUrl = Route::has('dashboard.home') ? route('dashboard.home') : url('/home');
        $settingUrl = Route::has('user.setting') ? route('user.setting') : url('/user/setting');
        $logoutUrl = Route::has('logout') ? route('logout') : url('/logout');
        $bookingUrl = Route::has('pemesanan.create') ? route('pemesanan.create') : $dashboardHomeUrl;

        $fallbackImages = [
            'https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1527515637462-cff94eecc1ac?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1585704032915-c3400ca199e7?auto=format&fit=crop&w=800&q=80',
            'https://images.unsplash.com/photo-1504148455328-c376907d081c?auto=format&fit=crop&w=800&q=80',
        ];
    @endphp

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark" href="{{ url('/') }}">
                <span class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-2" style="width: 32px; height: 32px;">
                    <i class="bi bi-house-check-fill"></i>
                </span>
                <span>CleanCare</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCleanCare" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarCleanCare">
                <ul class="navbar-nav mx-auto gap-lg-3 my-2 my-lg-0">
                    <li class="nav-item">
                        <a class="nav-link text-secondary fw-medium" href="#katalog-layanan">Katalog Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-secondary fw-medium" href="#alur-pemesanan">Alur Pemesanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-secondary fw-medium" href="#mengapa-cleancare">Tentang CleanCare</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-secondary fw-medium" href="#faq">FAQ</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @guest
                        <a href="{{ $loginUrl }}" class="btn btn-sm btn-outline-primary px-3">Masuk</a>
                        <a href="{{ $registerUrl }}" class="btn btn-sm btn-primary px-3">Daftar</a>
                    @endguest

                    @auth
                        <div class="dropdown">
                            <button
                                class="btn btn-sm btn-outline-primary dropdown-toggle d-flex align-items-center gap-2 px-3"
                                type="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                            >
                                <i class="bi bi-person-circle"></i>
                                <span>{{ Auth::user()->name }}</span>
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                <li>
                                    <a class="dropdown-item" href="{{ $settingUrl }}">
                                        <i class="bi bi-gear me-2 text-primary"></i>Setting
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item" href="{{ $dashboardHomeUrl }}">
                                        <i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ $logoutUrl }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <section class="bg-white border-bottom py-5">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <span class="badge rounded-pill bg-primary-subtle text-primary fw-semibold px-3 py-2 mb-3">
                        <i class="bi bi-geo-alt-fill me-1"></i>
                        Layanan Aktif: Kota Surabaya &amp; Sekitarnya
                    </span>

                    <h1 class="display-6 fw-bold lh-sm mb-3">
                        Kebersihan rumah &amp; perawatan properti dalam satu layanan terpadu
                    </h1>

                    <p class="text-secondary mb-4">
                        Pesan jasa General Cleaning, Cuci Sofa, hingga servis AC dan instalasi air dengan harga transparan, estimasi durasi jelas, dan petugas terverifikasi.
                    </p>

                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <a href="#katalog-layanan" class="btn btn-primary px-4 py-2 fw-medium">
                            <i class="bi bi-grid me-1"></i> Jelajahi Katalog Layanan
                        </a>
                        <a href="#alur-pemesanan" class="btn btn-outline-primary px-4 py-2 fw-medium">
                            Cara Pemesanan
                        </a>
                    </div>

                    <div class="row g-3 pt-3 border-top">
                        <div class="col-4">
                            <div class="fw-bold fs-5 text-primary">11+</div>
                            <div class="small text-secondary">Jenis Layanan</div>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold fs-5 text-primary">100%</div>
                            <div class="small text-secondary">1x Bayar Setelah Acc</div>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold fs-5 text-primary">4.9 / 5</div>
                            <div class="small text-secondary">Rating Pelanggan</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card border rounded-4 shadow-sm overflow-hidden">
                        <img
                            src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1000&q=80"
                            alt="Petugas CleanCare membersihkan ruang tamu"
                            class="card-img-top object-fit-cover"
                            style="height: 320px;"
                        >
                        <div class="card-body bg-white border-top d-flex flex-wrap justify-content-between align-items-center gap-2 p-3">
                            <div class="d-flex align-items-center gap-2">
                                <span class="text-primary fs-5"><i class="bi bi-shield-check-fill"></i></span>
                                <div>
                                    <div class="fw-semibold small text-dark">Dokumentasi Sebelum &amp; Sesudah</div>
                                    <div class="small text-secondary">Setiap pekerjaan dilengkapi foto progres lapangan</div>
                                </div>
                            </div>
                            <span class="badge rounded-pill bg-primary-subtle text-primary fw-semibold px-3 py-2">
                                Tanpa Biaya Tersembunyi
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Alur Pemesanan Transparan --}}
    <section id="alur-pemesanan" class="py-5">
        <div class="container">
            <div class="mb-4">
                <h2 class="h4 fw-bold mb-1">Alur Pemesanan Transparan</h2>
                <p class="text-secondary small mb-0">
                    Mulai dari memilih layanan hingga pekerjaan selesai dan terverifikasi dalam satu akun pelanggan.
                </p>
            </div>

            <div class="row g-3">
                <div class="col-md-6 col-lg-3">
                    <div class="card border rounded-3 shadow-sm h-100 p-4">
                        <div class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary rounded-3 mb-3" style="width: 38px; height: 38px;">
                            <i class="bi bi-calendar2-check"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">1. Pilih Layanan &amp; Jadwal</h3>
                        <p class="text-secondary small mb-0">
                            Gabungkan beberapa layanan dalam satu pemesanan, pilih jenis properti, alamat, dan jam mulai.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card border rounded-3 shadow-sm h-100 p-4">
                        <div class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary rounded-3 mb-3" style="width: 38px; height: 38px;">
                            <i class="bi bi-patch-check"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">2. Verifikasi Admin</h3>
                        <p class="text-secondary small mb-0">
                            Admin memeriksa cakupan area dan jadwal sebelum menerbitkan tagihan tetap.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card border rounded-3 shadow-sm h-100 p-4">
                        <div class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary rounded-3 mb-3" style="width: 38px; height: 38px;">
                            <i class="bi bi-wallet2"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">3. Pembayaran Penuh 1x</h3>
                        <p class="text-secondary small mb-0">
                            Transfer penuh 100% sesuai total tagihan dan unggah bukti bayar langsung di detail pesanan.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="card border rounded-3 shadow-sm h-100 p-4">
                        <div class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary rounded-3 mb-3" style="width: 38px; height: 38px;">
                            <i class="bi bi-star"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">4. Pengerjaan &amp; Ulasan</h3>
                        <p class="text-secondary small mb-0">
                            Pantau status petugas hingga selesai dengan foto sebelum-sesudah, lalu beri rating.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Katalog Layanan --}}
    <section id="katalog-layanan" class="py-5">
        <div class="container">
            <div class="row align-items-end justify-content-between g-3 mb-3">
                <div class="col-lg-7">
                    <h2 class="h4 fw-bold mb-1">Katalog Layanan CleanCare</h2>
                    <p class="text-secondary small mb-0">
                        Harga satuan dan estimasi durasi ditampilkan jelas sebelum Anda melakukan pemesanan.
                    </p>
                </div>

                <div class="col-lg-4 col-xl-3">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-white text-primary border-end-0">
                            <i class="bi bi-search"></i>
                        </span>
                        <input
                            type="text"
                            id="searchLayanan"
                            class="form-control border-start-0"
                            placeholder="Cari layanan..."
                        >
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2 mb-4 pb-2 border-bottom">
                <button type="button" class="btn btn-sm btn-primary rounded-pill px-3 filter-pill active" data-filter="all">
                    Semua
                </button>

                @foreach ($kategoriLayanan as $kategori)
                    <button
                        type="button"
                        class="btn btn-sm btn-outline-primary rounded-pill px-3 filter-pill"
                        data-filter="cat-{{ $kategori->id_kategori }}"
                    >
                        {{ $kategori->nama_kategori }}
                    </button>
                @endforeach
            </div>

            @if ($layanan->isEmpty())
                <div class="alert alert-light border text-center py-4">
                    Belum ada layanan aktif yang tersedia saat ini.
                </div>
            @else
                <div class="row g-4" id="catalogGrid">
                    @foreach ($layanan as $index => $item)
                        @php
                            $rawGambar = trim((string) ($item->gambar ?? ''));

                            if ($rawGambar !== '') {
                                $fotoUrl = str_starts_with($rawGambar, 'http://') || str_starts_with($rawGambar, 'https://')
                                    ? $rawGambar
                                    : asset('storage/' . ltrim($rawGambar, '/'));
                            } else {
                                $fotoUrl = $fallbackImages[$index % count($fallbackImages)];
                            }

                            $ctaUrl = auth()->check() ? $bookingUrl : $loginUrl;
                            $ctaTitle = auth()->check()
                                ? 'Buat pemesanan layanan ini'
                                : 'Masuk terlebih dahulu untuk memesan layanan';
                        @endphp
                        <div
                            class="col-md-6 col-lg-4 catalog-item"
                            data-category="cat-{{ $item->id_kategori }}"
                            data-title="{{ strtolower($item->nama_layanan . ' ' . $item->deskripsi . ' ' . $item->nama_kategori) }}"
                        >
                            <div class="card border rounded-3 shadow-sm h-100 overflow-hidden">
                                <img
                                    src="{{ $fotoUrl }}"
                                    alt="{{ $item->nama_layanan }}"
                                    class="card-img-top object-fit-cover"
                                    style="height: 155px;"
                                >

                                <div class="card-body d-flex flex-column p-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="small fw-semibold text-primary">
                                            {{ $item->nama_kategori }}
                                        </span>
                                        <span class="small text-secondary">
                                            <i class="bi bi-clock me-1"></i>{{ $item->estimasi_durasi }} menit
                                        </span>
                                    </div>

                                    <h3 class="h6 fw-bold mb-2">{{ $item->nama_layanan }}</h3>

                                    <p class="text-secondary small mb-3">
                                        {{ $item->deskripsi }}
                                    </p>

                                    <div class="pt-3 border-top mt-auto d-flex justify-content-between align-items-end">
                                        <div>
                                            <div class="small text-secondary">Tarif layanan</div>
                                            <div class="fw-bold text-dark">
                                                Rp{{ number_format((float) $item->harga_satuan, 0, ',', '.') }}
                                                <span class="fw-normal text-secondary small">/ {{ $item->satuan_harga }}</span>
                                            </div>
                                        </div>

                                        <a
                                            href="{{ $ctaUrl }}"
                                            class="btn btn-sm btn-primary px-3 py-2"
                                            title="{{ $ctaTitle }}"
                                        >
                                            Pesan Layanan
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div id="emptyCatalogState" class="alert alert-light border text-center py-4 mt-4 d-none">
                    Layanan yang Anda cari tidak ditemukan. Coba kata kunci atau kategori lain.
                </div>
            @endif
        </div>
    </section>

    {{-- Mengapa CleanCare --}}
    <section id="mengapa-cleancare" class="py-5">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <span class="badge rounded-pill bg-primary-subtle text-primary fw-semibold px-3 py-2 mb-2">
                        Mengapa CleanCare?
                    </span>
                    <h2 class="h4 fw-bold mb-2">Standar Kerja Jelas, Petugas Terverifikasi</h2>
                    <p class="text-secondary small mb-4">
                        Dirancang agar pelanggan merasa aman sejak memilih jadwal hingga pekerjaan selesai.
                    </p>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="card border rounded-3 shadow-sm h-100 p-3">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <span class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary rounded-2" style="width: 34px; height: 34px;">
                                        <i class="bi bi-person-check"></i>
                                    </span>
                                    <h3 class="h6 fw-bold mb-0">Petugas Terverifikasi</h3>
                                </div>
                                <p class="text-secondary small mb-0">
                                    Ditangani tim internal dan petugas terdaftar sesuai jenis layanan.
                                </p>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="card border rounded-3 shadow-sm h-100 p-3">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <span class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary rounded-2" style="width: 34px; height: 34px;">
                                        <i class="bi bi-receipt"></i>
                                    </span>
                                    <h3 class="h6 fw-bold mb-0">Harga Transparan</h3>
                                </div>
                                <p class="text-secondary small mb-0">
                                    Rincian tarif dan estimasi durasi tampil jelas sebelum bayar.
                                </p>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="card border rounded-3 shadow-sm h-100 p-3">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <span class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary rounded-2" style="width: 34px; height: 34px;">
                                        <i class="bi bi-images"></i>
                                    </span>
                                    <h3 class="h6 fw-bold mb-0">Foto Before &amp; After</h3>
                                </div>
                                <p class="text-secondary small mb-0">
                                    Bukti pengerjaan tercatat rapi untuk transparansi hasil.
                                </p>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="card border rounded-3 shadow-sm h-100 p-3">
                                <div class="d-flex align-items-center gap-2 mb-2">
                                    <span class="d-inline-flex align-items-center justify-content-center bg-primary-subtle text-primary rounded-2" style="width: 34px; height: 34px;">
                                        <i class="bi bi-clock-history"></i>
                                    </span>
                                    <h3 class="h6 fw-bold mb-0">Jadwal Terjadwal Rapi</h3>
                                </div>
                                <p class="text-secondary small mb-0">
                                    Slot waktu terstruktur agar kedatangan petugas lebih tepat.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card bg-primary-subtle border-primary-subtle rounded-4 p-4">
                        <h3 class="h5 fw-bold mb-2">Layanan Terpercaya untuk Hunian &amp; Usaha</h3>
                        <p class="text-secondary small mb-4">
                            Mulai dari rumah tinggal, kos, apartemen, hingga ruko dengan alur verifikasi admin yang terukur.
                        </p>

                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <div class="card border-0 rounded-3 shadow-sm p-3">
                                    <div class="fw-bold fs-4 text-primary">2+</div>
                                    <div class="small text-secondary">Kategori Utama Layanan</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="card border-0 rounded-3 shadow-sm p-3">
                                    <div class="fw-bold fs-4 text-primary">11+</div>
                                    <div class="small text-secondary">Pilihan Layanan Tersedia</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="card border-0 rounded-3 shadow-sm p-3">
                                    <div class="fw-bold fs-4 text-primary">4</div>
                                    <div class="small text-secondary">Tipe Properti Didukung</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="card border-0 rounded-3 shadow-sm p-3">
                                    <div class="fw-bold fs-4 text-primary">4.9/5</div>
                                    <div class="small text-secondary">Rata-rata Kepuasan</div>
                                </div>
                            </div>
                        </div>

                        @guest
                            <a
                                href="{{ $loginUrl }}"
                                class="btn btn-primary w-100 py-2 fw-medium"
                            >
                                Masuk untuk Membuat Pemesanan
                            </a>
                        @endguest

                        @auth
                            <a
                                href="{{ $bookingUrl }}"
                                class="btn btn-primary w-100 py-2 fw-medium"
                            >
                                Buat Pemesanan Sekarang
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- FAQ Section --}}
    <section id="faq" class="py-4">
        <div class="container">
            <div class="mb-4">
                <h2 class="h4 fw-bold mb-1">Pertanyaan yang Sering Diajukan</h2>
                <p class="text-secondary small mb-0">
                    Informasi singkat seputar pemesanan, pembayaran, dan pelaksanaan layanan.
                </p>
            </div>

            <div class="accordion" id="faqAccordion">
                <div class="accordion-item border rounded-3 mb-2 overflow-hidden">
                    <h3 class="accordion-header">
                        <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                            Apakah bisa memesan lebih dari satu layanan dalam sekali transaksi?
                        </button>
                    </h3>
                    <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-secondary small">
                            Bisa. Setelah masuk ke akun Anda, Anda dapat memilih beberapa layanan sekaligus pada satu form pemesanan, lalu sistem akan menghitung estimasi total durasi dan tagihan.
                        </div>
                    </div>
                </div>

                <div class="accordion-item border rounded-3 mb-2 overflow-hidden">
                    <h3 class="accordion-header">
                        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                            Kapan pembayaran dilakukan?
                        </button>
                    </h3>
                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-secondary small">
                            Pembayaran dilakukan setelah pesanan diverifikasi oleh admin, kemudian Anda dapat mengunggah bukti pembayaran langsung pada detail pesanan.
                        </div>
                    </div>
                </div>

                <div class="accordion-item border rounded-3 mb-2 overflow-hidden">
                    <h3 class="accordion-header">
                        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                            Bagaimana cara memantau progres pengerjaan petugas?
                        </button>
                    </h3>
                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                        <div class="accordion-body text-secondary small">
                            Status pemesanan diperbarui sesuai tahapan hingga pekerjaan selesai dan dilengkapi dokumentasi foto sebelum-sesudah.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-white border-top py-4 mt-5">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small text-secondary">
            <div class="d-flex align-items-center gap-2">
                <span class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-2" style="width: 24px; height: 24px;">
                    <i class="bi bi-house-check-fill"></i>
                </span>
                <strong class="text-dark">CleanCare</strong>
                <span>Cleaning Service &amp; Property Maintenance</span>
            </div>
            <div>
                &copy; {{ date('Y') }} CleanCare. Seluruh hak cipta dilindungi.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const pills = document.querySelectorAll('.filter-pill');
            const items = document.querySelectorAll('.catalog-item');
            const searchInput = document.getElementById('searchLayanan');
            const emptyState = document.getElementById('emptyCatalogState');

            let activeFilter = 'all';

            function applyFilter() {
                const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
                let visibleCount = 0;

                items.forEach(function (item) {
                    const category = item.dataset.category;
                    const title = item.dataset.title || '';

                    const matchCategory = activeFilter === 'all' || category === activeFilter;
                    const matchSearch = keyword === '' || title.includes(keyword);

                    if (matchCategory && matchSearch) {
                        item.classList.remove('d-none');
                        visibleCount++;
                    } else {
                        item.classList.add('d-none');
                    }
                });

                if (emptyState) {
                    emptyState.classList.toggle('d-none', visibleCount > 0);
                }
            }

            pills.forEach(function (pill) {
                pill.addEventListener('click', function () {
                    pills.forEach(function (p) {
                        p.classList.remove('active', 'btn-primary');
                        p.classList.add('btn-outline-primary');
                    });

                    this.classList.add('active', 'btn-primary');
                    this.classList.remove('btn-outline-primary');

                    activeFilter = this.dataset.filter;
                    applyFilter();
                });
            });

            if (searchInput) {
                searchInput.addEventListener('input', applyFilter);
            }
        });
    </script>
</body>
</html>