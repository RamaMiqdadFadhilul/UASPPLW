<?php

namespace App\Models;

use App\Models\Concerns\HasNamedPrimaryKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VerifikasiPemesanan extends Model
{
    use HasNamedPrimaryKey;

    protected $table = 'verifikasi_pemesanan';
    protected $primaryKey = 'id_verifikasi_pemesanan';

    protected $fillable = ['pemesanan_id', 'admin_id', 'status_verifikasi', 'catatan', 'waktu_verifikasi'];

    protected function casts(): array
    {
        return ['waktu_verifikasi' => 'datetime'];
    }

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(Pemesanan::class, 'pemesanan_id', 'id_pemesanan');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id', 'id_user');
    }
}
