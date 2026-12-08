<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pemesanan extends Model
{
    protected $table = 'pemesanan';

    public const STATUS_MENUNGGU_VERIFIKASI = 'Menunggu Verifikasi';

    protected $fillable = [
        'nomor_pemesanan',
        'pelanggan_id',
        'jenis_properti_id',
        'area_layanan_id',
        'alamat_pengerjaan',
        'tanggal_jadwal',
        'jam_mulai',
        'estimasi_selesai',
        'catatan_pelanggan',
        'total_tagihan',
        'status_pemesanan',
    ];

    protected $casts = [
        'tanggal_jadwal' => 'date',
        'estimasi_selesai' => 'datetime',
        'total_tagihan' => 'decimal:2',
    ];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(
            Pelanggan::class,
            'pelanggan_id'
        );
    }

    public function jenisProperti(): BelongsTo
    {
        return $this->belongsTo(
            JenisProperti::class,
            'jenis_properti_id'
        );
    }

    public function areaLayanan(): BelongsTo
    {
        return $this->belongsTo(
            AreaLayanan::class,
            'area_layanan_id'
        );
    }

    public function detailPemesanan(): HasMany
    {
        return $this->hasMany(
            DetailPemesanan::class,
            'pemesanan_id'
        );
    }

    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(
            RiwayatStatusPemesanan::class,
            'pemesanan_id'
        );
    }
}