<?php

namespace Database\Seeders;

use App\Models\KategoriLayanan;
use Illuminate\Database\Seeder;

class KategoriLayananSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_kategori' => 'Kebersihan Rumah', 'deskripsi' => 'Pembersihan rumah, kamar, dan area dalam ruangan.'],
            ['nama_kategori' => 'Kebersihan Kos & Apartemen', 'deskripsi' => 'Pembersihan unit kos dan apartemen.'],
            ['nama_kategori' => 'Perawatan AC', 'deskripsi' => 'Cuci, servis, dan perawatan AC.'],
            ['nama_kategori' => 'Instalasi & Perawatan Air', 'deskripsi' => 'Perbaikan dan instalasi saluran air.'],
        ];

        foreach ($data as $item) {
            KategoriLayanan::updateOrCreate(
                ['nama_kategori' => $item['nama_kategori']],
                ['deskripsi' => $item['deskripsi'], 'is_active' => true]
            );
        }
    }
}