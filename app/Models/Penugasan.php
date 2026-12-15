<?php

namespace App\Models;

use App\Models\Concerns\HasNamedPrimaryKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Penugasan extends Model
{
    use HasNamedPrimaryKey;

    protected $table = 'penugasan';
    protected $primaryKey = 'id_penugasan';

    protected $fillable = [
        'pemesanan_id', 'petugas_id', 'admin_id', 'status_penugasan',
        'alasan_penolakan', 'waktu_penugasan', 'waktu_respons',
    ];

    protected $casts = [
        'waktu_penugasan' => 'datetime',
        'waktu_respons' => 'datetime',
    ];

    public function pekerjaan(): HasOne
    {
        return $this->hasOne(Pekerjaan::class, 'penugasan_id', 'id_penugasan');
    }

    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(Pemesanan::class, 'pemesanan_id', 'id_pemesanan');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(Petugas::class, 'petugas_id', 'id_petugas');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id', 'id_user');
    }
}
