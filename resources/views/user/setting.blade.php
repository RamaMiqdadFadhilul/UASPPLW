<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Akun — CleanCare</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-light text-dark">

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark" href="{{ url('/') }}">
                <span class="d-inline-flex align-items-center justify-content-center bg-primary text-white rounded-2" style="width: 32px; height: 32px;">
                    <i class="bi bi-house-check-fill"></i>
                </span>
                <span>CleanCare</span>
            </a>

            <div class="d-flex align-items-center gap-2">
                <a href="{{ url('/') }}" class="btn btn-sm btn-outline-secondary px-3">
                    <i class="bi bi-arrow-left me-1"></i>Beranda
                </a>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger px-3">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        <div class="mb-4">
            <h1 class="h4 fw-bold mb-1">Pengaturan Akun</h1>
            <p class="text-secondary small mb-0">
                Kelola informasi profil, nomor HP, alamat layanan tersimpan, dan pantau riwayat pemesanan Anda.
            </p>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4">
            {{-- Sidebar Menu Tab --}}
            <div class="col-lg-3">
                <div class="list-group shadow-sm" id="settingTabs" role="tablist">
                    <button id="btn-tab-profil" class="list-group-item list-group-item-action active d-flex align-items-center gap-2" data-bs-toggle="list" data-bs-target="#tab-profil" type="button" role="tab">
                        <i class="bi bi-person"></i> Profil Saya
                    </button>
                    <button id="btn-tab-alamat" class="list-group-item list-group-item-action d-flex align-items-center gap-2" data-bs-toggle="list" data-bs-target="#tab-alamat" type="button" role="tab">
                        <i class="bi bi-geo-alt"></i> Daftar Alamat
                    </button>
                    <button id="btn-tab-riwayat" class="list-group-item list-group-item-action d-flex align-items-center gap-2" data-bs-toggle="list" data-bs-target="#tab-riwayat" type="button" role="tab">
                        <i class="bi bi-clock-history"></i> Riwayat Pemesanan
                    </button>
                </div>
            </div>

            {{-- Konten Tab --}}
            <div class="col-lg-9">
                <div class="tab-content">

                    {{-- Tab 1: Profil & Ganti Password --}}
                    <div class="tab-pane fade show active" id="tab-profil" role="tabpanel">
                        <div class="card border rounded-3 shadow-sm mb-4">
                            <div class="card-body p-4">
                                <h2 class="h6 fw-bold mb-3">Informasi Akun</h2>

                                <form action="{{ route('user.setting.profile') }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="mb-3">
                                        <label for="name" class="form-label small text-secondary">Nama Lengkap</label>
                                        <input
                                            type="text"
                                            name="name"
                                            id="name"
                                            value="{{ old('name', $user->name) }}"
                                            class="form-control @error('name') is-invalid @enderror"
                                            required
                                        >
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label small text-secondary">Email</label>
                                        <input type="email" class="form-control bg-light" value="{{ $user->email }}" readonly>
                                    </div>

                                    <div class="mb-3">
                                        <label for="no_hp" class="form-label small text-secondary">Nomor HP / WhatsApp</label>
                                        <input
                                            type="text"
                                            name="no_hp"
                                            id="no_hp"
                                            value="{{ old('no_hp', $user->no_hp) }}"
                                            class="form-control @error('no_hp') is-invalid @enderror"
                                            placeholder="Contoh: 081234567890"
                                        >
                                        <div class="form-text small">Digunakan petugas untuk menghubungi Anda terkait jadwal dan lokasi layanan.</div>
                                        @error('no_hp')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <button type="submit" class="btn btn-sm btn-primary px-3">
                                        <i class="bi bi-check2 me-1"></i>Simpan Profil
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="card border rounded-3 shadow-sm">
                            <div class="card-body p-4">
                                <h2 class="h6 fw-bold mb-3">Ganti Password</h2>

                                <form action="{{ route('user.setting.password') }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="mb-3">
                                        <label for="current_password" class="form-label small text-secondary">Password Saat Ini</label>
                                        <input
                                            type="password"
                                            name="current_password"
                                            id="current_password"
                                            class="form-control @error('current_password') is-invalid @enderror"
                                            required
                                        >
                                        @error('current_password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="password" class="form-label small text-secondary">Password Baru</label>
                                        <input
                                            type="password"
                                            name="password"
                                            id="password"
                                            class="form-control @error('password') is-invalid @enderror"
                                            placeholder="Minimal 8 karakter"
                                            required
                                        >
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="password_confirmation" class="form-label small text-secondary">Konfirmasi Password Baru</label>
                                        <input
                                            type="password"
                                            name="password_confirmation"
                                            id="password_confirmation"
                                            class="form-control"
                                            required
                                        >
                                    </div>

                                    <button type="submit" class="btn btn-sm btn-outline-primary px-3">
                                        <i class="bi bi-key me-1"></i>Perbarui Password
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    {{-- Tab 2: Alamat --}}
                    <div class="tab-pane fade" id="tab-alamat" role="tabpanel">
                        <div class="card border rounded-3 shadow-sm mb-4">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h2 class="h6 fw-bold mb-0">Tambah Alamat Baru</h2>
                                </div>

                                <form action="{{ route('user.setting.alamat.store') }}" method="POST">
                                    @csrf

                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label for="jenis_properti_id" class="form-label small text-secondary">Jenis Properti (Label)</label>
                                            <select
                                                name="jenis_properti_id"
                                                id="jenis_properti_id"
                                                class="form-select form-select-sm @error('jenis_properti_id') is-invalid @enderror"
                                                required
                                            >
                                                <option value="">-- Pilih Jenis Properti --</option>
                                                @foreach ($jenisPropertiList as $jp)
                                                    <option
                                                        value="{{ $jp->id }}"
                                                        {{ (string) old('jenis_properti_id') === (string) $jp->id ? 'selected' : '' }}
                                                    >
                                                        {{ $jp->nama_jenis }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('jenis_properti_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-md-4">
                                            <label for="nama_penerima" class="form-label small text-secondary">Nama Penerima / Kontak</label>
                                            <input
                                                type="text"
                                                name="nama_penerima"
                                                id="nama_penerima"
                                                value="{{ old('nama_penerima', $user->name) }}"
                                                class="form-control form-control-sm"
                                            >
                                        </div>

                                        <div class="col-md-4">
                                            <label for="alamat_no_hp" class="form-label small text-secondary">No. HP di Lokasi</label>
                                            <input
                                                type="text"
                                                name="no_hp"
                                                id="alamat_no_hp"
                                                value="{{ old('no_hp', $user->no_hp) }}"
                                                class="form-control form-control-sm"
                                                placeholder="08xxxxxxxxxx"
                                            >
                                        </div>

                                        <div class="col-md-6">
                                            <label for="kecamatan" class="form-label small text-secondary">Kecamatan / Area</label>
                                            <input
                                                type="text"
                                                name="kecamatan"
                                                id="kecamatan"
                                                value="{{ old('kecamatan') }}"
                                                class="form-control form-control-sm"
                                                placeholder="Contoh: Gubeng, Surabaya"
                                            >
                                        </div>

                                        <div class="col-md-6">
                                            <label for="catatan" class="form-label small text-secondary">Catatan Patokan (Opsional)</label>
                                            <input
                                                type="text"
                                                name="catatan"
                                                id="catatan"
                                                value="{{ old('catatan') }}"
                                                class="form-control form-control-sm"
                                                placeholder="Contoh: Pagar hitam, dekat minimarket"
                                            >
                                        </div>

                                        <div class="col-12">
                                            <label for="alamat_lengkap" class="form-label small text-secondary">Alamat Lengkap</label>
                                            <textarea
                                                name="alamat_lengkap"
                                                id="alamat_lengkap"
                                                rows="2"
                                                class="form-control form-control-sm @error('alamat_lengkap') is-invalid @enderror"
                                                placeholder="Nama jalan, nomor rumah/blok, RT/RW, nomor unit"
                                                required
                                            >{{ old('alamat_lengkap') }}</textarea>
                                            @error('alamat_lengkap')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="col-12">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="is_default" value="1" id="is_default" {{ old('is_default') ? 'checked' : '' }}>
                                                <label class="form-check-label small" for="is_default">
                                                    Jadikan sebagai alamat utama saat pemesanan
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-12">
                                            <button type="submit" class="btn btn-sm btn-primary px-3">
                                                <i class="bi bi-plus-lg me-1"></i>Simpan Alamat
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="card border rounded-3 shadow-sm">
                            <div class="card-body p-4">
                                <h2 class="h6 fw-bold mb-3">Alamat Layanan Tersimpan</h2>

                                @if ($alamatList->isEmpty())
                                    <div class="text-center text-secondary small py-4 border rounded-3 bg-light">
                                        Belum ada alamat tersimpan. Tambahkan alamat di atas agar lebih cepat saat memesan layanan.
                                    </div>
                                @else
                                    <div class="d-flex flex-column gap-3">
                                        @foreach ($alamatList as $alamat)
                                            <div class="border rounded-3 p-3 bg-white">
                                                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-1">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="fw-semibold">{{ $alamat->label_alamat }}</span>
                                                        @if (!empty($alamat->is_default))
                                                            <span class="badge bg-primary-subtle text-primary">Utama</span>
                                                        @endif
                                                    </div>

                                                    <div class="d-flex align-items-center gap-1">
                                                        @if (empty($alamat->is_default))
                                                            <form action="{{ route('user.setting.alamat.default', $alamat->id) }}" method="POST" class="d-inline">
                                                                @csrf
                                                                @method('PATCH')
                                                                <button type="submit" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.78rem;">
                                                                    Jadikan Utama
                                                                </button>
                                                            </form>
                                                        @endif

                                                        <form action="{{ route('user.setting.alamat.destroy', $alamat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus alamat ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" style="font-size: 0.78rem;">
                                                                Hapus
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>

                                                <div class="small text-secondary mb-1">{{ $alamat->alamat_lengkap }}</div>

                                                <div class="small text-muted">
                                                    @if (!empty($alamat->nama_penerima))
                                                        <span><i class="bi bi-person me-1"></i>{{ $alamat->nama_penerima }}</span>
                                                    @endif
                                                    @if (!empty($alamat->no_hp))
                                                        <span class="ms-2"><i class="bi bi-telephone me-1"></i>{{ $alamat->no_hp }}</span>
                                                    @endif
                                                    @if (!empty($alamat->kecamatan))
                                                        <span class="ms-2"><i class="bi bi-geo me-1"></i>{{ $alamat->kecamatan }}</span>
                                                    @endif
                                                </div>

                                                @if (!empty($alamat->catatan))
                                                    <div class="small text-secondary mt-1 fst-italic">
                                                        Catatan: {{ $alamat->catatan }}
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Tab 3: Riwayat Pemesanan --}}
                    <div class="tab-pane fade" id="tab-riwayat" role="tabpanel">
                        <div class="card border rounded-3 shadow-sm">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h2 class="h6 fw-bold mb-0">Riwayat Pemesanan</h2>
                                    @if (Route::has('pemesanan.index'))
                                        <a href="{{ route('pemesanan.index') }}" class="btn btn-sm btn-outline-primary">
                                            Lihat Semua Pesanan
                                        </a>
                                    @endif
                                </div>

                                @if ($riwayatPemesanan->isEmpty())
                                    <div class="text-center text-secondary small py-4 border rounded-3 bg-light">
                                        Belum ada riwayat pemesanan.
                                    </div>
                                @else
                                    <div class="table-responsive">
                                        <table class="table table-sm align-middle mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Tanggal Jadwal</th>
                                                    <th>Status</th>
                                                    <th class="text-end">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($riwayatPemesanan as $pesanan)
                                                    <tr>
                                                        <td class="fw-semibold">#{{ $pesanan->id }}</td>
                                                        <td>{{ $pesanan->tanggal_jadwal ?? '-' }}</td>
                                                        <td>
                                                            <span class="badge bg-primary-subtle text-primary">
                                                                {{ $pesanan->status_pemesanan ?? '-' }}
                                                            </span>
                                                        </td>
                                                        <td class="text-end">
                                                            @if (Route::has('pemesanan.show'))
                                                                <a href="{{ route('pemesanan.show', $pesanan->id) }}" class="btn btn-sm btn-outline-secondary">
                                                                    Detail
                                                                </a>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const urlParams = new URLSearchParams(window.location.search);
            const activeTab = urlParams.get('tab');
            const hasAlamatError = {{ $errors->has('label_alamat') || $errors->has('alamat_lengkap') ? 'true' : 'false' }};

            if (activeTab === 'alamat' || hasAlamatError) {
                const alamatBtn = document.getElementById('btn-tab-alamat');
                if (alamatBtn) {
                    bootstrap.Tab.getOrCreateInstance(alamatBtn).show();
                }
            } else if (activeTab === 'riwayat') {
                const riwayatBtn = document.getElementById('btn-tab-riwayat');
                if (riwayatBtn) {
                    bootstrap.Tab.getOrCreateInstance(riwayatBtn).show();
                }
            }
        });
    </script>
</body>
</html>