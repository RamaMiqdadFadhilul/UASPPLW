<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatStatusPemesanan extends Model
{
    protected $table = 'riwayat_status_pemesanan';

    protected $fillable = [
        'pemesanan_id',
        'status_sebelumnya',
        'status_baru',
        'diubah_oleh',
        'keterangan',
    ];

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(
            Pemesanan::class,
            'pemesanan_id'
        );
    }

    public function pengubah(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'diubah_oleh'
        );
    }
}