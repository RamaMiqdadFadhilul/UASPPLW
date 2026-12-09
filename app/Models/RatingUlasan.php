<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RatingUlasan extends Model
{
    protected $table = 'rating_ulasan';

    protected $fillable = [
        'pemesanan_id',
        'rating',
        'ulasan',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    public function pemesanan()
    {
        return $this->belongsTo(
            Pemesanan::class,
            'pemesanan_id'
        );
    }
}