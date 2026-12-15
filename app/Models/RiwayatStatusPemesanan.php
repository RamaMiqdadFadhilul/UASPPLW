<?php

namespace App\Models;

use App\Models\Concerns\HasNamedPrimaryKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatStatusPemesanan extends Model
{
    use HasNamedPrimaryKey;

    protected $table = 'riwayat_status_pemesanan';
    protected $primaryKey = 'id_riwayat_status_pemesanan';

    protected $fillable = [
        'pemesanan_id', 'status_sebelumnya', 'status_baru',
        'diubah_oleh', 'keterangan',
    ];

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(Pemesanan::class, 'pemesanan_id', 'id_pemesanan');
    }

    public function pengubah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diubah_oleh', 'id_user');
    }
}
