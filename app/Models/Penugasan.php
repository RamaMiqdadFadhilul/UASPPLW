<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Penugasan extends Model
{
    protected $table = 'penugasan';

    protected $fillable = [
        'pemesanan_id',
        'petugas_id',
        'admin_id',
        'status_penugasan',
        'alasan_penolakan',
        'waktu_penugasan',
        'waktu_respons',
    ];

    protected $casts = [
        'waktu_penugasan' => 'datetime',
        'waktu_respons' => 'datetime',
    ];

    public function pekerjaan(): HasOne
    {
        return $this->hasOne(Pekerjaan::class, 'penugasan_id');
    }

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(Pemesanan::class, 'pemesanan_id');
    }
}
