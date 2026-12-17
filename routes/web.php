<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RatingUlasanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\KategoriLayananController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\JenisPropertiController;
use App\Http\Controllers\Admin\LayananController;
use App\Http\Controllers\Admin\VerifikasiPemesananController;
use App\Http\Controllers\Admin\VerifikasiPembayaranController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PenugasanController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Petugas\PelaksanaanPekerjaanController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\UserSettingController;

// Halaman Publik
Route::get('/', function () {
    $user = auth()->user();

    if ($user) {
        if ($user->can('perform-service')) {
            return redirect()->route('petugas.dashboard');
        }

        if ($user->can('manage-master-data')) {
            return redirect()->route('dashboard');
        }
    }

    $kategoriLayanan = DB::table('kategori_layanan')
        ->where('is_active', true)
        ->orderBy('nama_kategori')
        ->get();

    $layanan = DB::table('layanan')
        ->join('kategori_layanan', 'layanan.id_kategori', '=', 'kategori_layanan.id_kategori')
        ->where('layanan.is_active', true)
        ->where('kategori_layanan.is_active', true)
        ->select(
            'layanan.id_layanan',
            'layanan.id_kategori',
            'layanan.nama_layanan',
            'layanan.deskripsi',
            'layanan.harga_satuan',
            'layanan.satuan_harga',
            'layanan.estimasi_durasi',
            'layanan.gambar',
            'kategori_layanan.nama_kategori'
        )
        ->orderBy('layanan.id_layanan')
        ->get();

    return view('landing', compact('kategoriLayanan', 'layanan'));
})->name('landing');

// Dashboard berdasarkan Role & Akun User
Route::middleware('auth')->group(function () {

    Route::get('/home', [
        AuthController::class,
        'home'
    ])->name('dashboard.home');

    Route::get('/dashboard', [
        AuthController::class,
        'dashboard'
    ])->middleware('role:admin')
        ->name('dashboard');

    Route::get('/pelanggan/dashboard', [
        AuthController::class,
        'pelangganDashboard'
    ])->middleware(['role:pelanggan', 'can:make-booking'])
        ->name('pelanggan.dashboard');

    Route::get('/petugas/dashboard', [
        AuthController::class,
        'petugasDashboard'
    ])->middleware(['role:petugas', 'can:perform-service'])
        ->name('petugas.dashboard');

    Route::get('/user/setting', [
        UserSettingController::class,
        'index'
    ])->name('user.setting');

    Route::put('/user/setting/profile', [
        UserSettingController::class,
        'updateProfile'
    ])->name('user.setting.profile');

    Route::put('/user/setting/password', [
        UserSettingController::class,
        'updatePassword'
    ])->name('user.setting.password');

    Route::post('/user/setting/alamat', [
        UserSettingController::class,
        'storeAlamat'
    ])->name('user.setting.alamat.store');

    Route::patch('/user/setting/alamat/{alamat}/default', [
        UserSettingController::class,
        'setDefaultAlamat'
    ])->whereNumber('alamat')
        ->name('user.setting.alamat.default');

    Route::delete('/user/setting/alamat/{alamat}', [
        UserSettingController::class,
        'destroyAlamat'
    ])->whereNumber('alamat')
        ->name('user.setting.alamat.destroy');

});

// Authentication
Route::middleware('guest')->group(function () {

    Route::get('/login', [
        AuthController::class,
        'showLogin'
    ])->name('login');

    Route::post('/login', [
        AuthController::class,
        'login'
    ])->middleware('throttle:5,1')
        ->name('login.store');

    Route::get('/register', [
        AuthController::class,
        'showRegister'
    ])->name('register');

    Route::post('/register', [
        AuthController::class,
        'register'
    ])->middleware('throttle:10,1')
        ->name('register.store');

});

// Logout
Route::post('/logout', [
    AuthController::class,
    'logout'
])->middleware('auth')
    ->name('logout');

// Master Role
Route::middleware([
    'auth',
    'role:admin',
    'can:manage-roles'
])->group(function () {

    Route::resource('roles', RoleController::class)
        ->except(['show']);

});

// Master Data
Route::middleware([
    'auth',
    'role:admin',
    'can:manage-master-data'
])->group(function () {

    Route::resource(
        'kategori-layanan',
        KategoriLayananController::class
    )->except(['show']);

    Route::resource(
        'layanan',
        LayananController::class
    )->except(['show']);

    Route::resource(
        'jenis-properti',
        JenisPropertiController::class
    )
        ->parameters(['jenis-properti' => 'jenis_properti'])
        ->except(['show']);

});

// Master User
Route::middleware([
    'auth',
    'role:admin',
    'can:manage-master-data',
])->group(function () {

    Route::resource('users', UserController::class)
        ->parameters(['users' => 'user'])
        ->except(['show']);

});

// T1 - Transaksi Pemesanan Pelanggan
Route::middleware([
    'auth',
    'role:pelanggan',
    'can:make-booking',
])->prefix('pemesanan')
    ->name('pemesanan.')
    ->group(function () {

        Route::get('/', [
            PemesananController::class,
            'index'
        ])->name('index');

        Route::get('/create', [
            PemesananController::class,
            'create'
        ])->name('create');

        Route::post('/', [
            PemesananController::class,
            'store'
        ])->name('store');

        Route::get('/{pemesanan}/dokumentasi/{foto}', [
            PemesananController::class,
            'photo'
        ])->whereNumber(['pemesanan', 'foto'])
            ->name('photo');

        Route::get('/{pemesanan}', [
            PemesananController::class,
            'show'
        ])->whereNumber('pemesanan')
            ->name('show');

    });

// T2 - Verifikasi Pemesanan
Route::middleware([
    'auth',
    'role:admin',
    'can:manage-master-data',
])->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/verifikasi-pemesanan', [
            VerifikasiPemesananController::class,
            'index'
        ])->name('verifikasi-pemesanan.index');

        Route::get('/verifikasi-pemesanan/{pemesanan}', [
            VerifikasiPemesananController::class,
            'show'
        ])->whereNumber('pemesanan')
            ->name('verifikasi-pemesanan.show');

        Route::post('/verifikasi-pemesanan/{pemesanan}', [
            VerifikasiPemesananController::class,
            'store'
        ])->whereNumber('pemesanan')
            ->name('verifikasi-pemesanan.store');

    });

// T3 - Penugasan Petugas
Route::middleware([
    'auth',
    'role:admin',
    'can:manage-master-data',
])->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get(
            '/penugasan',
            [PenugasanController::class, 'index']
        )->name('penugasan.index');

        Route::post(
            '/penugasan/{pemesanan}',
            [PenugasanController::class, 'store']
        )->whereNumber('pemesanan')
            ->name('penugasan.store');

    });

// T4 - Pelaksanaan Pekerjaan Petugas
Route::middleware([
    'auth',
    'role:petugas',
    'can:perform-service',
])->prefix('petugas/pekerjaan')
    ->name('petugas.pekerjaan.')
    ->group(function () {

        Route::get('/', [
            PelaksanaanPekerjaanController::class,
            'index'
        ])->name('index');

        Route::get('/{penugasan}', [
            PelaksanaanPekerjaanController::class,
            'show'
        ])->whereNumber('penugasan')
            ->name('show');

        Route::post('/{penugasan}/respond', [
            PelaksanaanPekerjaanController::class,
            'respond'
        ])->whereNumber('penugasan')
            ->name('respond');

        Route::post('/{penugasan}/depart', [
            PelaksanaanPekerjaanController::class,
            'depart'
        ])->whereNumber('penugasan')
            ->name('depart');

        Route::post('/{penugasan}/start', [
            PelaksanaanPekerjaanController::class,
            'start'
        ])->whereNumber('penugasan')
            ->name('start');

        Route::post('/{penugasan}/finish', [
            PelaksanaanPekerjaanController::class,
            'finish'
        ])->whereNumber('penugasan')
            ->name('finish');

        Route::get('/{penugasan}/foto/{foto}', [
            PelaksanaanPekerjaanController::class,
            'photo'
        ])->whereNumber(['penugasan', 'foto'])
            ->name('photo');

    });

// T5 - Upload Pembayaran Pelanggan
Route::middleware([
    'auth',
    'role:pelanggan',
    'can:make-booking',
])->group(function () {

    Route::post('/pemesanan/{pemesanan}/pembayaran', [
        PembayaranController::class,
        'store'
    ])->whereNumber('pemesanan')
        ->name('pembayaran.store');

});

// T5 - Verifikasi Pembayaran Admin
Route::middleware([
    'auth',
    'role:admin',
    'can:manage-master-data',
])->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/verifikasi-pembayaran', [
            VerifikasiPembayaranController::class,
            'index'
        ])->name('verifikasi-pembayaran.index');

        Route::get('/verifikasi-pembayaran/{pembayaran}', [
            VerifikasiPembayaranController::class,
            'show'
        ])->whereNumber('pembayaran')
            ->name('verifikasi-pembayaran.show');

        Route::post('/verifikasi-pembayaran/{pembayaran}/verifikasi', [
            VerifikasiPembayaranController::class,
            'store'
        ])->whereNumber('pembayaran')
            ->name('verifikasi-pembayaran.store');

    });

// T7 - Rating dan Ulasan
Route::middleware([
    'auth',
    'role:pelanggan',
    'can:give-review',
])->group(function () {

    Route::get(
        '/pemesanan/{pemesanan}/rating-ulasan',
        [RatingUlasanController::class, 'create']
    )->name('rating-ulasan.create');

    Route::post(
        '/pemesanan/{pemesanan}/rating-ulasan',
        [RatingUlasanController::class, 'store']
    )->name('rating-ulasan.store');

});

// R1-R4 - Laporan Operasional Admin
Route::middleware([
    'auth',
    'role:admin',
    'can:manage-master-data',
])->prefix('laporan')
    ->name('laporan.')
    ->group(function () {

        // R1 - Laporan Pendapatan
        Route::get(
            '/pendapatan',
            [LaporanController::class, 'pendapatan']
        )->name('pendapatan');

        // R2 - Laporan Layanan Terpopuler
        Route::get(
            '/layanan',
            [LaporanController::class, 'layanan']
        )->name('layanan');

        // R3 - Laporan Produktivitas Petugas
        Route::get(
            '/produktivitas',
            [LaporanController::class, 'produktivitas']
        )->name('produktivitas');

        // R4 - Rekapitulasi Pemesanan
        Route::get(
            '/pemesanan',
            [LaporanController::class, 'pemesanan']
        )->name('pemesanan');

    });