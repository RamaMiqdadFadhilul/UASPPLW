<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $fillable = [
        'pemesanan_id',
        'nominal',
        'metode_pembayaran',
        'bukti_pembayaran',
        'status_pembayaran',
        'catatan_admin',
        'verified_by',
        'waktu_pembayaran',
        'waktu_verifikasi',
    ];

    protected $casts = [
        'nominal' => 'decimal:2',
        'waktu_pembayaran' => 'datetime',
        'waktu_verifikasi' => 'datetime',
    ];

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(
            Pemesanan::class,
            'pemesanan_id'
        );
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'verified_by'
        );
    }

    
}
