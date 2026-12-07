<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate(
            ['nama_role' => 'admin'],
            ['deskripsi' => 'Pengelola sistem']
        );

        Role::firstOrCreate(
            ['nama_role' => 'pelanggan'],
            ['deskripsi' => 'Pengguna layanan']
        );

        Role::firstOrCreate(
            ['nama_role' => 'petugas'],
            ['deskripsi' => 'Pelaksana layanan']
        );
    }
}