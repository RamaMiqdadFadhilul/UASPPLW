<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AuthController extends Controller
{
    // Menampilkan halaman login.
    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses login.
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $credentials = [
            'email' => $validated['email'],
            'password' => $validated['password'],
            'is_active' => true,
        ];

        if (!Auth::attempt($credentials)) {
            return back()->withErrors([
                'email' => 'Email atau password salah, atau akun tidak aktif.',
            ])->onlyInput('email');
        }

        $user = Auth::user();
        $roleName = $this->getRoleName($user);

        if (!in_array($roleName, [
            'admin',
            'pelanggan',
            'petugas',
        ], true)) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Akun tidak memiliki hak akses yang valid.',
                ]);
        }

        $request->session()->regenerate();

        return redirect()
            ->route($this->getDashboardRoute($user))
            ->with('success', 'Login berhasil.');
    }

    // Redirect berdasarkan role.
    public function home(Request $request)
    {
        $user = $request->user();

        abort_unless($user->is_active, 403);

        return redirect()->route(
            $this->getDashboardRoute($user)
        );
    }

    // Dashboard Admin.
    public function dashboard(Request $request)
    {
        $user = $request->user();

        abort_unless($user->is_active, 403);

        abort_unless(
            $this->getRoleName($user) === 'admin',
            403
        );

        return view('dashboard');
    }

    // Dashboard Pelanggan.
    public function pelangganDashboard(Request $request)
    {
        $user = $request->user();

        abort_unless($user->is_active, 403);
        abort_unless($this->getRoleName($user) === 'pelanggan', 403);

        $stats = [
            'total' => null,
            'verifikasi' => null,
            'pembayaran' => null,
            'pengerjaan' => null,
            'selesai' => null,
        ];

        if (Schema::hasTable('pemesanan')) {
            $query = DB::table('pemesanan')
                ->where('pelanggan_id', $user->id);

            $stats = [
                'total' => (clone $query)->count(),

                'verifikasi' => (clone $query)
                    ->where('status_pemesanan', 'Menunggu Verifikasi')
                    ->count(),

                'pembayaran' => (clone $query)
                    ->whereIn('status_pemesanan', [
                        'Menunggu Pembayaran',
                        'Menunggu DP',
                        'Menunggu Pelunasan',
                    ])
                    ->count(),

                'pengerjaan' => (clone $query)
                    ->where('status_pemesanan', 'Dalam Pengerjaan')
                    ->count(),

                'selesai' => (clone $query)
                    ->where('status_pemesanan', 'Selesai')
                    ->count(),
            ];
        }

        return view('dashboard.pelanggan', compact('stats'));
    }

    // Dashboard Petugas.
    public function petugasDashboard(Request $request)
    {
        $user = $request->user();

        abort_unless($user->is_active, 403);
        abort_unless($this->getRoleName($user) === 'petugas', 403);

        $stats = [
            'total' => null,
            'menunggu' => null,
            'jadwal' => null,
            'berlangsung' => null,
            'selesai' => null,
        ];

        if (
            Schema::hasTable('petugas') &&
            Schema::hasTable('penugasan') &&
            Schema::hasTable('pemesanan') &&
            Schema::hasTable('pekerjaan')
        ) {
            $petugasId = DB::table('petugas')
                ->where('user_id', $user->id)
                ->where('is_active', true)
                ->value('id');

            $query = DB::table('penugasan as t')
                ->join('pemesanan as p', 'p.id', '=', 't.pemesanan_id')
                ->leftJoin('pekerjaan as j', 'j.penugasan_id', '=', 't.id')
                ->where('t.petugas_id', $petugasId);

            $stats = [
                'total' => (clone $query)->count(),

                'menunggu' => (clone $query)
                    ->where('t.status_penugasan', 'Menunggu Konfirmasi')
                    ->count(),

                'jadwal' => (clone $query)
                    ->whereDate(
                        'p.tanggal_jadwal',
                        '>=',
                        now()->toDateString()
                    )
                    ->whereIn('t.status_penugasan', [
                        'Menunggu Konfirmasi',
                        'Diterima',
                        'Dalam Pengerjaan',
                    ])
                    ->whereIn('p.status_pemesanan', [
                        'Siap Dikerjakan',
                        'Dalam Pengerjaan',
                    ])
                    ->count(),

                'berlangsung' => (clone $query)
                    ->whereIn('j.status_pekerjaan', [
                        'Menuju Lokasi',
                        'Dalam Pengerjaan',
                    ])
                    ->count(),

                'selesai' => (clone $query)
                    ->where('j.status_pekerjaan', 'Selesai')
                    ->count(),
            ];
        }

        return view('dashboard.petugas', compact('stats'));
    }

    // Proses logout.
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Kamu berhasil logout.');
    }

    // Mendapatkan nama role pengguna.
    private function getRoleName(User $user): string
    {
        $roleName = Role::whereKey($user->role_id)
            ->value('nama_role');

        return strtolower((string) $roleName);
    }

    // Menentukan dashboard berdasarkan role.
    private function getDashboardRoute(User $user): string
    {
        return match ($this->getRoleName($user)) {
            'admin' => 'dashboard',
            'pelanggan' => 'pelanggan.dashboard',
            'petugas' => 'petugas.dashboard',
            default => abort(403),
        };
    }
}