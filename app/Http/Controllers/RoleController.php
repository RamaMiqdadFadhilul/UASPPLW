<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::orderBy('id')->paginate(10);

        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        return view('roles.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateRole($request);

        Role::create($validated);

        return redirect()->route('roles.index')
            ->with('success', 'Role berhasil ditambahkan.');
    }

    public function edit(Role $role)
    {
        return view('roles.edit', compact('role'));
    }

    public function update(Request $request, Role $role)
    {
        if ($role->isCore()) {
            $validated = $request->validate([
                'deskripsi' => 'nullable|string|max:1000',
            ]);
        } else {
            $validated = $this->validateRole($request, $role);
        }

        $role->update($validated);

        return redirect()->route('roles.index')
            ->with('success', 'Role berhasil diperbarui.');
    }

    public function destroy(Role $role)
    {
        if ($role->isCore()) {
            return back()->with(
                'error',
                'Role inti tidak dapat dihapus.'
            );
        }

        if ($role->users()->exists()) {
            return back()->with(
                'error',
                'Role masih digunakan oleh pengguna.'
            );
        }

        try {
            $role->delete();
        } catch (QueryException $e) {
            if ($e->getCode() === '23503') {
                return back()->with(
                    'error',
                    'Role masih terhubung dengan data lain.'
                );
            }

            throw $e;
        }

        return redirect()->route('roles.index')
            ->with('success', 'Role berhasil dihapus.');
    }

    private function validateRole(
        Request $request,
        ?Role $role = null
    ): array {
        $name = $request->input('nama_role');

        if (is_string($name)) {
            $request->merge([
                'nama_role' => Str::lower(trim($name)),
            ]);
        }

        $unique = Rule::unique('roles', 'nama_role');

        if ($role) {
            $unique->ignore($role->id);
        }

        return $request->validate([
            'nama_role' => [
                'required',
                'string',
                'max:255',
                $unique,
                Rule::notIn([
                    'admin',
                    'pelanggan',
                    'petugas',
                    'guest',
                ]),
            ],
            'deskripsi' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'nama_role.required' => 'Nama role wajib diisi.',
            'nama_role.unique' => 'Nama role sudah digunakan.',
            'nama_role.not_in' => 'Nama role tersebut dicadangkan oleh sistem.',
            'nama_role.max' => 'Nama role maksimal 255 karakter.',
            'deskripsi.max' => 'Deskripsi maksimal 1000 karakter.',
        ]);
    }
}