<?php

namespace Database\\Seeders;

use App\\Models\\Role;
use App\\Models\\User;
use Illuminate\\Database\\Seeder;
use Illuminate\\Support\\Facades\\DB;
use Illuminate\\Support\\Facades\\Hash;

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
            $role = Role::where('nama_role', $data['role'])->firstOrFail();

            $user = User::firstOrNew([
                'email' => $data['email'],
            ]);

            if (!$user->exists) {
                $user->forceFill([
                    'name' => $data['name'],
                    'password' => Hash::make('CleanCare123!'),
                    'role_id' => $role->id_role,
                    'is_active' => true,
                ])->save();
            }

            // Profil petugas harus dibuat setelah akun user tersedia.
            // Migration berjalan sebelum seeder, sehingga backfill di migration
            // tidak dapat melihat akun demo yang baru dibuat oleh UserSeeder.
            if ($data['role'] === 'petugas') {
                DB::table('petugas')->updateOrInsert(
                    ['user_id' => $user->getKey()],
                    [
                        'nama_lengkap' => $user->name,
                        'is_active' => (bool) $user->is_active,
                        'updated_at' => now(),
                        'created_at' => $user->created_at ?? now(),
                    ]
                );
            }
        }
    }
}
