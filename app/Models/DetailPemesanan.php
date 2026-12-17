<?php

namespace App\Models;

use App\Models\Concerns\HasNamedPrimaryKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailPemesanan extends Model
{
    use HasNamedPrimaryKey;

    protected $table = 'detail_pemesanan';
    protected $primaryKey = 'id_detail_pemesanan';

    protected $fillable = [
        'pemesanan_id', 'layanan_id', 'harga_satuan',
        'kuantitas', 'estimasi_durasi_menit', 'subtotal',
    ];

    protected $casts = [
        'harga_satuan' => 'decimal:2',
        'kuantitas' => 'integer',
        'estimasi_durasi_menit' => 'integer',
        'subtotal' => 'decimal:2',
    ];

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(Pemesanan::class, 'pemesanan_id', 'id_pemesanan');
    }

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class, 'layanan_id', 'id_layanan');
    }
}
