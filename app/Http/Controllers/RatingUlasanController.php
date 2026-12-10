<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\RatingUlasan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RatingUlasanController extends Controller
{
    private const STATUS_SELESAI = 'Selesai';

    private function cekPemesanan(
        Request $request,
        Pemesanan $pemesanan
    ): void {
        abort_unless(
            (int) $pemesanan->pelanggan_id ===
            (int) $request->user()->id,
            403
        );

        abort_unless(
            $pemesanan->status_pemesanan === self::STATUS_SELESAI,
            403,
            'Pemesanan belum selesai.'
        );
    }

    public function create(Request $request, Pemesanan $pemesanan)
    {
        $this->cekPemesanan($request, $pemesanan);

        abort_if(
            RatingUlasan::where('pemesanan_id', $pemesanan->id)->exists(),
            409,
            'Pemesanan sudah diberikan ulasan.'
        );

        return view('pelanggan.rating-ulasan.create', compact('pemesanan'));
    }

    public function store(Request $request, Pemesanan $pemesanan)
    {
        $this->cekPemesanan($request, $pemesanan);

        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'ulasan' => 'nullable|string|max:1000',
        ]);

        DB::transaction(function () use ($request, $pemesanan, $data) {
            $pesanan = Pemesanan::lockForUpdate()
                ->findOrFail($pemesanan->id);

            $this->cekPemesanan($request, $pesanan);

            abort_if(
                RatingUlasan::where('pemesanan_id', $pesanan->id)->exists(),
                409,
                'Pemesanan sudah diberikan ulasan.'
            );

            RatingUlasan::create([
                'pemesanan_id' => $pesanan->id,
                'rating' => $data['rating'],
                'ulasan' => $data['ulasan'] ?? null,
            ]);
        });

        return redirect()
            ->route('pemesanan.show', $pemesanan->id)
            ->with('success', 'Rating dan ulasan berhasil disimpan.');
    }
}