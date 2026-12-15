<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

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

        if (!Auth::attempt([
            'email' => $validated['email'],
            'password' => $validated['password'],
            'is_active' => true,
        ])) {
            return back()->withErrors([
                'email' => 'Email atau password salah, atau akun tidak aktif.',
            ])->onlyInput('email');
        }

        $user = Auth::user();

        if (!in_array($this->getRoleName($user), [
            'admin',
            'pelanggan',
            'petugas',
        ], true)) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Akun tidak memiliki hak akses yang valid.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()
            ->route($this->getDashboardRoute($user))
            ->with('success', 'Login berhasil.');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $pelangganRoleId = Role::query()
            ->whereRaw('LOWER(nama_role) = ?', ['pelanggan'])
            ->value('id_role');

        if (! $pelangganRoleId) {
            return back()
                ->withInput($request->only('name', 'email'))
                ->withErrors([
                    'email' => 'Role pelanggan belum tersedia di sistem.',
                ]);
        }

        $user = DB::transaction(function () use ($validated, $pelangganRoleId) {
            $attributes = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role_id' => $pelangganRoleId,
            ];

            if (Schema::hasColumn('users', 'is_active')) {
                $attributes['is_active'] = true;
            }

            return User::create($attributes);
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route($this->getDashboardRoute($user))
            ->with('success', 'Registrasi berhasil. Selamat datang!');
    }

    public function home(Request $request)
    {
        $user = $request->user();

        abort_unless($user->is_active, 403);

        return redirect()->route(
            $this->getDashboardRoute($user)
        );
    }

    // Dashboard Admin
    public function dashboard(Request $request)
    {
            $user = $request->user();

            abort_unless($user->is_active, 403);
            abort_unless(
                $this->getRoleName($user) === 'admin',
                403
            );

        $stats = [
            'pelanggan' => DB::table('users as u')
                ->join('roles as r', 'r.id_role', '=', 'u.role_id')
                ->whereRaw('LOWER(r.nama_role) = ?', ['pelanggan'])
                ->count(),

            'petugas' => DB::table('petugas')
                ->where('is_active', true)
                ->count(),

            'layanan' => DB::table('layanan')
                ->where('is_active', true)
                ->count(),

            'pesananMenunggu' => DB::table('pemesanan')
                ->where('status_pemesanan', 'Menunggu Verifikasi')
                ->count(),

            'pembayaranMenunggu' => DB::table('pembayaran')
                ->where('status_pembayaran', 'Menunggu Verifikasi')
                ->count(),

            'berlangsung' => DB::table('pekerjaan')
                ->whereIn('status_pekerjaan', ['Menuju Lokasi', 'Dalam Pengerjaan'])
                ->count(),

            'pendapatan' => (float) DB::table('pembayaran')
                ->where('status_pembayaran', 'Lunas')
                ->sum('nominal'),
        ];

        $pesananTerbaru = DB::table('pemesanan as p')
            ->join('users as u', 'u.id_user', '=', 'p.pelanggan_id')
            ->select(
                'p.id_pemesanan',
                'p.id_pemesanan as id',
                'p.nomor_pemesanan',
                'p.status_pemesanan',
                'p.total_tagihan',
                'u.name as pelanggan'
            )
            ->orderByDesc('p.id_pemesanan')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'pesananTerbaru'));
    }

    // Dashboard Pelanggan diarahkan ke halaman daftar pesanan.
    public function pelangganDashboard(Request $request)
    {
        $user = $request->user();

        abort_unless($user->is_active, 403);
        abort_unless(
            $this->getRoleName($user) === 'pelanggan',
            403
        );

        return redirect()->route('pemesanan.index');
    }

    // Dashboard Petugas
    public function petugasDashboard(Request $request)
    {
        $user = $request->user();

        abort_unless($user->is_active, 403);
        abort_unless(
            $this->getRoleName($user) === 'petugas',
            403
        );

        $stats = [
            'total' => 0,
            'menunggu' => 0,
            'jadwal' => 0,
            'berlangsung' => 0,
            'selesai' => 0,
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
                ->value('id_petugas');

            if ($petugasId) {

                $query = DB::table('penugasan as t')
                    ->join(
                        'pemesanan as p',
                        'p.id_pemesanan',
                        '=',
                        't.pemesanan_id'
                    )
                    ->leftJoin(
                        'pekerjaan as j',
                        'j.penugasan_id',
                        '=',
                        't.id_penugasan'
                    )
                    ->where('t.petugas_id', $petugasId);

                $stats = [
                    'total' => (clone $query)
                        ->count('t.id_penugasan'),

                    'menunggu' => (clone $query)
                        ->where(
                            't.status_penugasan',
                            'Menunggu Konfirmasi'
                        )->count(),

                    'jadwal' => (clone $query)
                        ->whereDate(
                            'p.tanggal_jadwal',
                            '>=',
                            today()
                        )
                        ->whereIn('t.status_penugasan', [
                            'Menunggu Konfirmasi',
                            'Diterima',
                            'Dalam Pengerjaan',
                        ])->count(),

                    'berlangsung' => (clone $query)
                        ->whereIn('j.status_pekerjaan', [
                            'Menuju Lokasi',
                            'Dalam Pengerjaan',
                        ])->count(),

                    'selesai' => (clone $query)
                        ->where(
                            'j.status_pekerjaan',
                            'Selesai'
                        )->count(),
                ];
            }
        }

        return view(
            'petugas.dashboard',
            compact('stats')
        );
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Kamu berhasil logout.');
    }

    private function getRoleName(User $user): string
    {
        return strtolower((string) Role::whereKey(
            $user->role_id
        )->value('nama_role'));
    }

    private function getDashboardRoute(User $user): string
    {
        return match ($this->getRoleName($user)) {
            'admin' => 'dashboard',
            'pelanggan' => 'pemesanan.index',
            'petugas' => 'petugas.dashboard',
            default => abort(403),
        };
    }
}