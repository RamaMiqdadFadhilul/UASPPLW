<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (!app()->environment(['local', 'testing'])) {
            return;
        }

        $akun = [
            [
                'name' => 'Admin CleanCare',
                'email' => 'admin@cleancare.test',
                'role' => 'admin',
            ],
            [
                'name' => 'Pelanggan CleanCare',
                'email' => 'pelanggan@cleancare.test',
                'role' => 'pelanggan',
            ],
            [
                'name' => 'Petugas CleanCare',
                'email' => 'petugas@cleancare.test',
                'role' => 'petugas',
            ],
        ];

        foreach ($akun as $data) {
            $role = Role::where(
                'nama_role', $data['role']
            )->firstOrFail();

            $user = User::firstOrNew([
                'email' => $data['email'],
            ]);

            if (!$user->exists) {
                $user->forceFill([
                    'name' => $data['name'],
                    'password' => Hash::make('CleanCare123!'),
                    'role_id' => $role->id,
                    'is_active' => true,
                ])->save();
            }
        }
    }
}