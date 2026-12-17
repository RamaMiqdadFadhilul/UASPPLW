<?php

namespace App\Models;

use App\Models\Concerns\HasNamedPrimaryKey;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DokumentasiPekerjaan extends Model
{
    use HasNamedPrimaryKey;

    protected $table = 'dokumentasi_pekerjaan';
    protected $primaryKey = 'id_dokumentasi_pekerjaan';

    public const SEBELUM = 'sebelum';
    public const SESUDAH = 'sesudah';

    protected $fillable = ['pekerjaan_id', 'jenis_foto', 'path_foto', 'keterangan'];

    public function pekerjaan(): BelongsTo
    {
        return $this->belongsTo(Pekerjaan::class, 'pekerjaan_id', 'id_pekerjaan');
    }
}
