<?php

namespace Database\Seeders;

use App\Models\JenisProperti;
use Illuminate\Database\Seeder;

class JenisPropertiSeeder extends Seeder
{
    public function run(): void
    {
        $jenisProperti = [
            'Rumah' => 'Rumah tinggal atau hunian keluarga.',
            'Kos' => 'Bangunan atau unit hunian kos.',
            'Apartemen' => 'Unit hunian apartemen.',
            'Ruko' => 'Rumah toko atau bangunan usaha.',
            'Kantor' => 'Bangunan atau ruang perkantoran.',
        ];

        foreach ($jenisProperti as $nama => $deskripsi) {
            JenisProperti::updateOrCreate(
                ['nama_jenis' => $nama],
                ['deskripsi' => $deskripsi, 'is_active' => true]
            );
        }
    }
}
