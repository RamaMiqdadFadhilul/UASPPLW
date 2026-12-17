<?php

namespace App\Models;

use App\Models\Concerns\HasNamedPrimaryKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pekerjaan extends Model
{
    use HasNamedPrimaryKey;

    protected $table = 'pekerjaan';
    protected $primaryKey = 'id_pekerjaan';

    protected $fillable = [
        'penugasan_id', 'status_pekerjaan', 'waktu_mulai',
        'waktu_selesai', 'catatan_petugas',
    ];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];

    public function penugasan(): BelongsTo
    {
        return $this->belongsTo(Penugasan::class, 'penugasan_id', 'id_penugasan');
    }

    public function dokumentasi(): HasMany
    {
        return $this->hasMany(DokumentasiPekerjaan::class, 'pekerjaan_id', 'id_pekerjaan');
    }
}
