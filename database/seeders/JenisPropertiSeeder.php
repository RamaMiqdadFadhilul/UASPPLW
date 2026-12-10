<?php

namespace Database\Seeders;

use App\Models\JenisProperti;
use App\Models\KategoriLayanan;
use App\Models\Layanan;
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

        $ids = [];
        foreach ($jenisProperti as $nama => $deskripsi) {
            $item = JenisProperti::updateOrCreate(
                ['nama_jenis' => $nama],
                ['deskripsi' => $deskripsi, 'is_active' => true]
            );
            $ids[$nama] = $item->id;
        }

        $mappingKategori = [
            'Kebersihan Rumah' => ['Rumah', 'Ruko', 'Kantor'],
            'Kebersihan Kos & Apartemen' => ['Kos', 'Apartemen'],
            'Perawatan AC' => ['Rumah', 'Kos', 'Apartemen', 'Ruko', 'Kantor'],
            'Instalasi & Perawatan Air' => ['Rumah', 'Kos', 'Apartemen', 'Ruko'],
        ];

        foreach ($mappingKategori as $namaKategori => $namaJenisList) {
            $kategori = KategoriLayanan::where('nama_kategori', $namaKategori)->first();

            if (!$kategori) {
                continue;
            }

            $jenisIds = array_map(
                fn (string $nama): int => $ids[$nama],
                $namaJenisList
            );

            Layanan::where('id_kategori', $kategori->id_kategori)
                ->get()
                ->each(fn (Layanan $layanan) => $layanan->jenisProperti()->sync($jenisIds));
        }
    }
}
