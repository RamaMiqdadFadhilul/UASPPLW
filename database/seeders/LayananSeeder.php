<?php

namespace Database\Seeders;

use App\Models\KategoriLayanan;
use App\Models\Layanan;
use Illuminate\Database\Seeder;

class LayananSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'Kebersihan Rumah' => [
                ['nama_layanan' => 'Pembersihan Rumah Reguler', 'deskripsi' => 'Menyapu, mengepel, dan membersihkan debu seluruh ruangan.', 'harga_satuan' => 50000, 'satuan_harga' => 'per jam', 'estimasi_durasi' => 120],
                ['nama_layanan' => 'Deep Cleaning Rumah', 'deskripsi' => 'Pembersihan menyeluruh termasuk sudut dan area sulit dijangkau.', 'harga_satuan' => 150000, 'satuan_harga' => 'per ruangan', 'estimasi_durasi' => 180],
                ['nama_layanan' => 'Cuci Sofa dan Kasur', 'deskripsi' => 'Pembersihan noda dan tungau pada sofa atau kasur.', 'harga_satuan' => 100000, 'satuan_harga' => 'per unit', 'estimasi_durasi' => 90],
            ],
            'Kebersihan Kos & Apartemen' => [
                ['nama_layanan' => 'Pembersihan Unit Kos', 'deskripsi' => 'Pembersihan kamar kos dan kamar mandi dalam.', 'harga_satuan' => 120000, 'satuan_harga' => 'per paket', 'estimasi_durasi' => 90],
                ['nama_layanan' => 'Pembersihan Apartemen Studio', 'deskripsi' => 'Pembersihan unit apartemen tipe studio.', 'harga_satuan' => 250000, 'satuan_harga' => 'per paket', 'estimasi_durasi' => 150],
            ],
            'Perawatan AC' => [
                ['nama_layanan' => 'Cuci AC', 'deskripsi' => 'Pencucian indoor dan outdoor unit AC.', 'harga_satuan' => 75000, 'satuan_harga' => 'per unit', 'estimasi_durasi' => 60],
                ['nama_layanan' => 'Servis AC', 'deskripsi' => 'Pemeriksaan dan perbaikan ringan unit AC.', 'harga_satuan' => 150000, 'satuan_harga' => 'per unit', 'estimasi_durasi' => 90],
                ['nama_layanan' => 'Isi Freon AC', 'deskripsi' => 'Pengisian ulang freon sesuai kebutuhan unit.', 'harga_satuan' => 250000, 'satuan_harga' => 'per unit', 'estimasi_durasi' => 60],
            ],
            'Instalasi & Perawatan Air' => [
                ['nama_layanan' => 'Perbaikan Keran dan Pipa Bocor', 'deskripsi' => 'Perbaikan kebocoran keran dan saluran pipa.', 'harga_satuan' => 125000, 'satuan_harga' => 'per paket', 'estimasi_durasi' => 60],
                ['nama_layanan' => 'Pembersihan Toren Air', 'deskripsi' => 'Pengurasan dan pembersihan toren air.', 'harga_satuan' => 200000, 'satuan_harga' => 'per unit', 'estimasi_durasi' => 120],
            ],
        ];

        foreach ($data as $namaKategori => $daftar) {
            $kategori = KategoriLayanan::where('nama_kategori', $namaKategori)->firstOrFail();

            foreach ($daftar as $item) {
                Layanan::updateOrCreate(
                    ['id_kategori' => $kategori->id_kategori, 'nama_layanan' => $item['nama_layanan']],
                    $item + ['is_active' => true]
                );
            }
        }
    }
}