<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

    // Mengarahkan pengguna ke dashboard sesuai role.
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

        abort_unless(
            $this->getRoleName($user) === 'pelanggan',
            403
        );

        return view('dashboard.pelanggan');
    }

    // Dashboard Petugas.
    public function petugasDashboard(Request $request)
    {
        $user = $request->user();

        abort_unless($user->is_active, 403);

        abort_unless(
            $this->getRoleName($user) === 'petugas',
            403
        );

        return view('dashboard.petugas');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Kamu berhasil logout.');
    }

    private function getRoleName(User $user): string
    {
        $roleName = Role::whereKey($user->role_id)
            ->value('nama_role');

        return strtolower((string) $roleName);
    }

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