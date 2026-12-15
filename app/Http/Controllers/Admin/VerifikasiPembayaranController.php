<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Pembayaran;
use App\Models\Pemesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\VerifikasiPembayaranRequest;

class VerifikasiPembayaranController extends Controller
{
    // Menampilkan daftar pembayaran untuk diverifikasi admin.
    public function index(Request $request)
    {
        $search = $request->input('search');

        $pembayaran = Pembayaran::with([
            'pemesanan.pelanggan',
            'pemesanan.jenisProperti',
        ])
            ->where('status_pembayaran', 'Menunggu Verifikasi')
            ->when($search, function ($query, $search) {
                $query->whereHas('pemesanan', function ($q) use ($search) {
                    $q->where('nomor_pemesanan', 'like', "%{$search}%")
                        ->orWhereHas('pelanggan', function ($pelanggan) use ($search) {
                            $pelanggan->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.transaksi.verifikasi-pembayaran.index', compact(
            'pembayaran',
            'search'
        ));
    }

    // Menampilkan detail pembayaran.
    public function show(Pembayaran $pembayaran)
    {
        $pembayaran->load([
            'pemesanan.pelanggan',
            'pemesanan.jenisProperti',
            'verifikator'
        ]);

        return view('admin.transaksi.verifikasi-pembayaran.show', compact('pembayaran'));
    }

    // Memproses keputusan verifikasi pembayaran admin.
    public function store(
        VerifikasiPembayaranRequest $request,
        Pembayaran $pembayaran
    ) {
        $data = $request->validated();

        DB::transaction(function () use ($request, $pembayaran, $data) {
            $pembayaran = Pembayaran::whereKey($pembayaran->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pembayaran->status_pembayaran !== 'Menunggu Verifikasi') {
                abort(422, 'Pembayaran sudah diverifikasi.');
            }

            $pemesanan = Pemesanan::whereKey($pembayaran->pemesanan_id)
                ->lockForUpdate()
                ->firstOrFail();

            $statusSebelumnya = $pemesanan->status_pemesanan;
            $diterima = $data['keputusan'] === 'Lunas';
            $statusBaru = $diterima
                ? Pemesanan::STATUS_SIAP_DIKERJAKAN
                : Pemesanan::STATUS_MENUNGGU_PEMBAYARAN;

            $pembayaran->update([
                'status_pembayaran' => $data['keputusan'],
                'catatan_admin' => $data['catatan_admin'] ?? null,
                'verified_by' => $request->user()->id,
                'waktu_verifikasi' => now(),
            ]);

            // Pembayaran yang ditolak dapat diajukan ulang oleh pelanggan.
            $pemesanan->update([
                'status_pemesanan' => $statusBaru,
            ]);

            if (
                $statusSebelumnya !== $statusBaru
                && DB::getSchemaBuilder()->hasTable('riwayat_status_pemesanan')
            ) {
                DB::table('riwayat_status_pemesanan')->insert([
                    'pemesanan_id' => $pemesanan->id,
                    'status_sebelumnya' => $statusSebelumnya,
                    'status_baru' => $statusBaru,
                    'diubah_oleh' => $request->user()->id,
                    'keterangan' => $diterima
                        ? 'Pembayaran diverifikasi dan dinyatakan lunas.'
                        : 'Pembayaran ditolak. Pelanggan dapat mengirim bukti pembayaran ulang. Alasan: ' . ($data['catatan_admin'] ?? '-'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return redirect()
            ->route('admin.verifikasi-pembayaran.index')
            ->with('success', 'Verifikasi pembayaran berhasil disimpan.');
    }
}
