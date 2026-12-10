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

        $statusBaru = 'Menunggu Verifikasi Pembayaran';

        DB::transaction(function () use ($pemesanan, $data, $path, $request, $statusBaru) {
            $statusSebelumnya = $pemesanan->status_pemesanan;

            Pembayaran::create([
                'pemesanan_id' => $pemesanan->id,
                'nominal' => $pemesanan->total_tagihan,
                'metode_pembayaran' => $data['metode_pembayaran'],
                'bukti_pembayaran' => $path,
                'status_pembayaran' => 'Menunggu Verifikasi',
                'waktu_pembayaran' => now(),
            ]);

            $pemesanan->update([
                'status_pemesanan' => $statusBaru,
            ]);

            if (DB::getSchemaBuilder()->hasTable('riwayat_status_pemesanan')) {
                DB::table('riwayat_status_pemesanan')->insert([
                    'pemesanan_id' => $pemesanan->id,
                    'status_sebelumnya' => $statusSebelumnya,
                    'status_baru' => $statusBaru,
                    'diubah_oleh' => $request->user()->id,
                    'keterangan' => 'Bukti pembayaran dikirim oleh pelanggan.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return back()->with(
            'success',
            'Bukti pembayaran berhasil dikirim. Menunggu verifikasi admin.'
        );
    }

}
