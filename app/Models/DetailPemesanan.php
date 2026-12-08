<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPemesanan extends Model
{
    protected $table = 'detail_pemesanan';

    protected $fillable = [
        'pemesanan_id',
        'layanan_id',
        'harga_satuan',
        'kuantitas',
        'estimasi_durasi_menit',
        'subtotal',
    ];

    protected $casts = [
        'harga_satuan' => 'decimal:2',
        'kuantitas' => 'integer',
        'estimasi_durasi_menit' => 'integer',
        'subtotal' => 'decimal:2',
    ];

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(
            Pemesanan::class,
            'pemesanan_id'
        );
    }

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(
            Layanan::class,
            'layanan_id',
            'id_layanan'
        );
    }
}