<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisProperti extends Model
{
    protected $table = 'jenis_properti';

    protected $fillable = [
        'nama_jenis',
        'deskripsi',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function layanan()
    {
        return $this->belongsToMany(
            Layanan::class,
            'layanan_jenis_properti',
            'jenis_properti_id',
            'layanan_id',
            'id',
            'id_layanan'
        )->withTimestamps();
    }
}
