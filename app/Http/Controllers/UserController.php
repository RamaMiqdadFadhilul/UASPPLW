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
            ->whereRaw(
                'LOWER(nama_role) = ?',
                ['petugas']
            )
            ->value('id');

        abort_unless(
            $roleId,
            500,
            'Role petugas belum ditemukan.'
        );

        return (int) $roleId;
    }

    public function index(Request $request): View
    {
        $search = $request->string('search')->trim();

        $petugasRoleId = $this->getPetugasRoleId();

        $users = User::query()
            ->with('role')
            ->where('role_id', $petugasRoleId)
            ->when(
                $search->isNotEmpty(),
                function ($query) use ($search) {

                    $keyword = '%' . mb_strtolower(
                        (string) $search
                    ) . '%';

                    $query->where(
                        function ($sub) use ($keyword) {

                            $sub->whereRaw(
                                'LOWER(name) LIKE ?',
                                [$keyword]
                            )->orWhereRaw(
                                'LOWER(email) LIKE ?',
                                [$keyword]
                            );
                        }
                    );
                }
            )
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.master.users.index',
            compact('admin.master.users', 'search')
        );
    }

    public function create(): View
    {
        return view('admin.master.users.create');
    }

    public function store(
        UserRequest $request
    ): RedirectResponse {

        $data = $request->validated();

        $petugasRoleId = $this->getPetugasRoleId();

        $isActive = (bool) ($data['is_active'] ?? true);

        DB::transaction(function () use (
            $data,
            $petugasRoleId,
            $isActive
        ) {

            $user = User::create([
                'role_id' => $petugasRoleId,
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'is_active' => $isActive,
            ]);

            $this->syncPetugas($user);
        });

        return redirect()
            ->route('admin.master.users.index')
            ->with(
                'success',
                'Akun dan profil petugas berhasil ditambahkan.'
            );
    }

    public function edit(User $user): View
    {
        $this->ensurePetugasUser($user);

        return view(
            'admin.master.users.edit',
            compact('user')
        );
    }

    public function update(
        UserRequest $request,
        User $user
    ): RedirectResponse {

        $this->ensurePetugasUser($user);

        $data = $request->validated();

        $isActive = (bool) ($data['is_active'] ?? false);

        DB::transaction(function () use (
            $user,
            $data,
            $isActive
        ) {

            $payload = [
                'name' => $data['name'],
                'email' => $data['email'],
                'is_active' => $isActive,
            ];

            if (!empty($data['password'])) {
                $payload['password'] = $data['password'];
            }

            $user->update($payload);

            $this->syncPetugas($user);
        });

        return redirect()
            ->route('admin.master.users.index')
            ->with(
                'success',
                'Data akun petugas berhasil diperbarui.'
            );
    }

    public function destroy(
        User $user
    ): RedirectResponse {

        $this->ensurePetugasUser($user);

        DB::transaction(function () use ($user) {

            $user->update([
                'is_active' => false,
            ]);

            $this->syncPetugas($user);
        });

        return redirect()
            ->route('admin.master.users.index')
            ->with(
                'success',
                'Akun petugas berhasil dinonaktifkan.'
            );
    }

    private function ensurePetugasUser(
        User $user
    ): void {

        abort_unless(
            (int) $user->role_id ===
                $this->getPetugasRoleId(),
            404
        );
    }

    private function syncPetugas(
        User $user
    ): void {

        DB::table('petugas')->upsert(
            [
                [
                    'user_id' => $user->id,
                    'nama_lengkap' => $user->name,
                    'is_active' => $user->is_active,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ],
            ['user_id'],
            [
                'nama_lengkap',
                'is_active',
                'updated_at',
            ]
        );
    }
}