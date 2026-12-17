<?php

namespace App\Models;

use App\Models\Concerns\HasNamedPrimaryKey;
use Illuminate\Database\Eloquent\Model;

class RatingUlasan extends Model
{
    use HasNamedPrimaryKey;

    protected $table = 'rating_ulasan';
    protected $primaryKey = 'id_rating_ulasan';

    protected $fillable = ['pemesanan_id', 'rating', 'ulasan'];
    protected $casts = ['rating' => 'integer'];

    public function pemesanan()
    {
        return $this->belongsTo(Pemesanan::class, 'pemesanan_id', 'id_pemesanan');
    }
}
