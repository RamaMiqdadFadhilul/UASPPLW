<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pemesanan extends Model
{
    protected $table = 'pemesanan';

    public const STATUS_MENUNGGU_VERIFIKASI = 'Menunggu Verifikasi';
    public const STATUS_MENUNGGU_PEMBAYARAN = 'Menunggu Pembayaran';
    public const STATUS_SIAP_DIKERJAKAN = 'Siap Dikerjakan';
    public const STATUS_DALAM_PENGERJAAN = 'Dalam Pengerjaan';
    public const STATUS_SELESAI = 'Selesai';
    public const STATUS_DITOLAK = 'Ditolak';
    public const STATUS_DIBATALKAN = 'Dibatalkan';

    protected $fillable = [
        'nomor_pemesanan',
        'pelanggan_id',
        'jenis_properti_id',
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

    // Relasi pelanggan
    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'pelanggan_id'
        );
    }

    // Relasi jenis properti
    public function jenisProperti(): BelongsTo
    {
        return $this->belongsTo(
            JenisProperti::class,
            'jenis_properti_id'
        );
    }

    // Relasi detail pemesanan
    public function detailPemesanan(): HasMany
    {
        return $this->hasMany(
            DetailPemesanan::class,
            'pemesanan_id'
        );
    }

    // Relasi verifikasi pemesanan
    public function verifikasi(): HasMany
    {
        return $this->hasMany(
            VerifikasiPemesanan::class,
            'pemesanan_id'
        );
    }

    // Relasi riwayat status
    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(
            RiwayatStatusPemesanan::class,
            'pemesanan_id'
        );
    }

    // Relasi pembayaran
    public function pembayaran(): HasMany
    {
        return $this->hasMany(
            Pembayaran::class,
            'pemesanan_id'
        );
    }

    // Relasi rating dan ulasan
    public function ratingUlasan(): HasOne
    {
        return $this->hasOne(
            RatingUlasan::class,
            'pemesanan_id'
        );
    }

    public function ratingUlasan(): HasOne
    {
        return $this->hasOne(
            RatingUlasan::class,
            'pemesanan_id'
        );
    }
}