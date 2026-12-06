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

        return match ($roleName) {
            'admin' => redirect()->route('dashboard')
                ->with('success', 'Login berhasil.'),

            'pelanggan', 'petugas' => redirect('/')
                ->with('success', 'Login berhasil.'),
        };
    }

    public function dashboard(Request $request)
    {
        $user = $request->user();

        abort_unless($user->is_active, 403);

        $roleName = $this->getRoleName($user);

        return match ($roleName) {
            'admin' => view('dashboard'),
            'pelanggan', 'petugas' => redirect('/'),
            default => abort(403),
        };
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
}