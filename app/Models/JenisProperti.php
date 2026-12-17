<?php

namespace App\Models;

use App\Models\Concerns\HasNamedPrimaryKey;
use Illuminate\Database\Eloquent\Model;

class JenisProperti extends Model
{
    use HasNamedPrimaryKey;

    protected $table = 'jenis_properti';
    protected $primaryKey = 'id_jenis_properti';

    protected $fillable = ['nama_jenis', 'deskripsi', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public function layanan()
    {
        return $this->belongsToMany(
            Layanan::class,
            'layanan_jenis_properti',
            'jenis_properti_id',
            'layanan_id',
            'id_jenis_properti',
            'id_layanan'
        )->withTimestamps();
    }
}
