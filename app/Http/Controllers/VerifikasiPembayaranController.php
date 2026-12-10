<?php

namespace App\Http\Controllers;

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

        $riwayat = Pembayaran::with([
            'pemesanan.pelanggan',
            'pemesanan.jenisProperti',
            'verifikator',
        ])
        ->whereIn('status_pembayaran', ['Lunas', 'Ditolak'])
        ->when($search, function ($query, $search) {
            $query->whereHas('pemesanan', function ($q) use ($search) {
                $q->where('nomor_pemesanan', 'ilike', "%{$search}%")
                    ->orWhereHas('pelanggan', function ($pelanggan) use ($search) {
                        $pelanggan->where('name', 'ilike', "%{$search}%");
                    });
            });
        })
        ->orderByDesc('waktu_verifikasi')
        ->paginate(10, ['*'], 'riwayat_page')
        ->withQueryString();
 

        return view('verifikasi-pembayaran.index', compact(
            'pembayaran',
            'riwayat',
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

        return view('verifikasi-pembayaran.show', compact('pembayaran'));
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

            $pembayaran->update([
                'status_pembayaran' => $data['keputusan'],
                'catatan_admin' => $data['catatan_admin'] ?? null,
                'verified_by' => $request->user()->id,
                'waktu_verifikasi' => now(),
            ]);

            // Jika pembayaran diterima, pesanan siap dikerjakan.
            if ($data['keputusan'] === 'Lunas') {
                $pemesanan->update([
                    'status_pemesanan' => 'Siap Dikerjakan',
                ]);
            }
        });

        return redirect()
            ->route('admin.verifikasi-pembayaran.index')
            ->with('success', 'Verifikasi pembayaran berhasil disimpan.');
    }
}
