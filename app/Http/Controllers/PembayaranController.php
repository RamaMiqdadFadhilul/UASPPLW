<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StorePembayaranRequest;

class PembayaranController extends Controller
{
    // Pelanggan mengirim pembayaran penuh.
    public function store(StorePembayaranRequest $request, Pemesanan $pemesanan)
    {
        abort_unless(
            $pemesanan->pelanggan_id === $request->user()->id,
            403
        );

        if ($pemesanan->status_pemesanan !== Pemesanan::STATUS_MENUNGGU_PEMBAYARAN) {
            return back()->with('error', 'Pesanan belum bisa dibayar.');
        }

        $data = $request->validated();

        $path = $request->file('bukti_pembayaran')
            ->store('bukti-pembayaran', 'public');

        DB::transaction(function () use ($pemesanan, $data, $path) {
            Pembayaran::create([
                'pemesanan_id' => $pemesanan->id,
                'nominal' => $pemesanan->total_tagihan,
                'metode_pembayaran' => $data['metode_pembayaran'],
                'bukti_pembayaran' => $path,
                'status_pembayaran' => 'Menunggu Verifikasi',
                'waktu_pembayaran' => now(),
            ]);
        });

        return back()->with(
            'success',
            'Bukti pembayaran berhasil dikirim. Menunggu verifikasi admin.'
        );
    }

}
