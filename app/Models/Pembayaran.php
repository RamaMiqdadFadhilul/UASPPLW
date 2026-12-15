<?php

namespace App\Models;

use App\Models\Concerns\HasNamedPrimaryKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    use HasNamedPrimaryKey;

    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'pemesanan_id', 'nominal', 'metode_pembayaran', 'bukti_pembayaran',
        'status_pembayaran', 'catatan_admin', 'verified_by',
        'waktu_pembayaran', 'waktu_verifikasi',
    ];

    protected $casts = [
        'nominal' => 'decimal:2',
        'waktu_pembayaran' => 'datetime',
        'waktu_verifikasi' => 'datetime',
    ];

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(Pemesanan::class, 'pemesanan_id', 'id_pemesanan');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by', 'id_user');
    }
}
