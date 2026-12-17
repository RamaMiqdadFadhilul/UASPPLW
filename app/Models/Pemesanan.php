<?php

namespace App\Models;

use App\Models\Concerns\HasNamedPrimaryKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pemesanan extends Model
{
    use HasNamedPrimaryKey;

    protected $table = 'pemesanan';
    protected $primaryKey = 'id_pemesanan';

    public const STATUS_MENUNGGU_VERIFIKASI = 'Menunggu Verifikasi';
    public const STATUS_MENUNGGU_PEMBAYARAN = 'Menunggu Pembayaran';
    public const STATUS_SIAP_DIKERJAKAN = 'Siap Dikerjakan';
    public const STATUS_DALAM_PENGERJAAN = 'Dalam Pengerjaan';
    public const STATUS_SELESAI = 'Selesai';
    public const STATUS_DITOLAK = 'Ditolak';
    public const STATUS_DIBATALKAN = 'Dibatalkan';

    protected $fillable = [
        'nomor_pemesanan', 'pelanggan_id', 'jenis_properti_id',
        'alamat_pelanggan_id', 'alamat_pengerjaan', 'tanggal_jadwal',
        'jam_mulai', 'estimasi_selesai', 'catatan_pelanggan',
        'total_tagihan', 'status_pemesanan',
    ];

    protected $casts = [
        'tanggal_jadwal' => 'date',
        'estimasi_selesai' => 'datetime',
        'total_tagihan' => 'decimal:2',
    ];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pelanggan_id', 'id_user');
    }

    public function jenisProperti(): BelongsTo
    {
        return $this->belongsTo(JenisProperti::class, 'jenis_properti_id', 'id_jenis_properti');
    }

    public function detailPemesanan(): HasMany
    {
        return $this->hasMany(DetailPemesanan::class, 'pemesanan_id', 'id_pemesanan');
    }

    public function verifikasi(): HasMany
    {
        return $this->hasMany(VerifikasiPemesanan::class, 'pemesanan_id', 'id_pemesanan');
    }

    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(RiwayatStatusPemesanan::class, 'pemesanan_id', 'id_pemesanan');
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 'pemesanan_id', 'id_pemesanan');
    }

    public function ratingUlasan(): HasOne
    {
        return $this->hasOne(RatingUlasan::class, 'pemesanan_id', 'id_pemesanan');
    }
}
