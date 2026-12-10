<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    use HasFactory;

    const SATUAN_HARGA = ['per jam', 'per unit', 'per ruangan', 'per paket'];

    protected $table = 'layanan';
    protected $primaryKey = 'id_layanan';

    protected $fillable = [
        'id_kategori',
        'nama_layanan',
        'deskripsi',
        'harga_satuan',
        'satuan_harga',
        'estimasi_durasi',
        'gambar',
        'is_active',
    ];

    protected $casts = [
        'harga_satuan'    => 'decimal:2',
        'estimasi_durasi' => 'integer',
        'is_active'       => 'boolean',
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriLayanan::class, 'id_kategori', 'id_kategori');
    }

    public function jenisProperti()
    {
        return $this->belongsToMany(
            JenisProperti::class,
            'layanan_jenis_properti',
            'layanan_id',
            'jenis_properti_id',
            'id_layanan',
            'id'
        )->withTimestamps();
    }
}