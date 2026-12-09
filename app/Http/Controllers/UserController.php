<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class UserController extends Controller
{
    private function getPetugasRoleId(): int
    {
        $roleId = Role::query()
            ->whereRaw('LOWER(nama_role) = ?', ['petugas'])
            ->value('id');

        if (! $roleId) {
            abort(500, 'Role "petugas" belum ditemukan di tabel roles.');
        }

        return (int) $roleId;
    }

    public function index(Request $request): View
    {
        $search = $request->string('search')->trim();
        $petugasRoleId = $this->getPetugasRoleId();

        $users = User::query()
            ->with('role')
            ->where('role_id', $petugasRoleId)
            ->when($search->isNotEmpty(), function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'ilike', "%{$search}%")
                        ->orWhere('email', 'ilike', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('users.index', compact('users', 'search'));
    }

    public function create(): View
    {
        return view('users.create');
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $petugasRoleId = $this->getPetugasRoleId();
        $isActive = (bool) ($data['is_active'] ?? true);

        DB::transaction(function () use ($data, $petugasRoleId, $isActive) {
            User::create([
                'role_id' => $petugasRoleId,
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'is_active' => $isActive,
            ]);
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun petugas berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        $this->ensurePetugasUser($user);

        return view('users.edit', compact('user'));
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $this->ensurePetugasUser($user);

        $data = $request->validated();
        $isActive = (bool) ($data['is_active'] ?? false);

        DB::transaction(function () use ($user, $data, $isActive) {
            $payload = [
                'name' => $data['name'],
                'email' => $data['email'],
                'is_active' => $isActive,
            ];

            if (! empty($data['password'])) {
                $payload['password'] = $data['password'];
            }

            $user->update($payload);
        });

        return redirect()
            ->route('users.index')
            ->with('success', 'Data akun petugas berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $this->ensurePetugasUser($user);

        $user->update(['is_active' => false]);

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun petugas berhasil dinonaktifkan.');
    }

    private function ensurePetugasUser(User $user): void
    {
        if ((int) $user->role_id !== $this->getPetugasRoleId()) {
            abort(404);
        }
    }
}