<?php

namespace Database\Seeders;

use App\Models\JenisProperti;
use App\Models\KategoriLayanan;
use App\Models\Layanan;
use Illuminate\Database\Seeder;

class LayananJenisPropertiSeeder extends Seeder
{
    public function run(): void
    {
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

            $jenisIds = JenisProperti::whereIn('nama_jenis', $namaJenisList)
                ->pluck('id_jenis_properti')
                ->all();

            Layanan::where('id_kategori', $kategori->id_kategori)
                ->get()
                ->each(fn (Layanan $layanan) => $layanan->jenisProperti()->sync($jenisIds));
        }
    }
}
