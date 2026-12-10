<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\VerifikasiPemesananRequest;
use App\Models\Pemesanan;
use App\Models\VerifikasiPemesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VerifikasiPemesananController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim();

        $pemesanan = Pemesanan::query()
            ->with([
                'pelanggan',
                'jenisProperti',
                'detailPemesanan.layanan',
            ])
            ->where('status_pemesanan', Pemesanan::STATUS_MENUNGGU_VERIFIKASI)
            ->when($search->isNotEmpty(), function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('nomor_pemesanan', 'ilike', "%{$search}%")
                        ->orWhere('alamat_pengerjaan', 'ilike', "%{$search}%")
                        ->orWhereHas('pelanggan', function ($q) use ($search) {
                            $q->where('name', 'ilike', "%{$search}%");
                        });
                });
            })
            ->orderBy('tanggal_jadwal')
            ->orderBy('jam_mulai')
            ->paginate(10)
            ->withQueryString();

        $riwayat = VerifikasiPemesanan::query()
    ->with(['pemesanan.pelanggan', 'pemesanan.jenisProperti', 'admin'])
    ->when($search->isNotEmpty(), function ($query) use ($search) {
        $query->whereHas('pemesanan', function ($sub) use ($search) {
            $sub->where('nomor_pemesanan', 'ilike', "%{$search}%")
                ->orWhere('alamat_pengerjaan', 'ilike', "%{$search}%")
                ->orWhereHas('pelanggan', function ($q) use ($search) {
                    $q->where('name', 'ilike', "%{$search}%");
                });
        });
    })
    ->orderByDesc('waktu_verifikasi')
    ->paginate(10, ['*'], 'riwayat_page')
    ->withQueryString();

        return view('verifikasi-pemesanan.index', compact('pemesanan', 'search', 'riwayat'));
    }

    public function show(Pemesanan $pemesanan): View
    {
        $pemesanan->load([
            'pelanggan',
            'jenisProperti',
            'detailPemesanan.layanan',
            'verifikasi',
        ]);

        return view('verifikasi-pemesanan.show', compact('pemesanan'));
    }

    public function store(VerifikasiPemesananRequest $request, Pemesanan $pemesanan): RedirectResponse
    {
        if ($pemesanan->status_pemesanan !== Pemesanan::STATUS_MENUNGGU_VERIFIKASI) {
            return back()->with('error', 'Pesanan ini tidak lagi berstatus Menunggu Verifikasi.');
        }

        $keputusan = $request->validated('keputusan');
        $catatan = $request->validated('catatan');
        $statusSebelumnya = $pemesanan->status_pemesanan;
        $statusBaru = $keputusan === 'disetujui'
            ? Pemesanan::STATUS_MENUNGGU_PEMBAYARAN
            : Pemesanan::STATUS_DITOLAK;
        $adminId = $request->user()->id;
        $now = now();

        DB::transaction(function () use (
            $pemesanan,
            $keputusan,
            $catatan,
            $statusSebelumnya,
            $statusBaru,
            $adminId,
            $now
        ) {
            VerifikasiPemesanan::create([
                'pemesanan_id' => $pemesanan->id,
                'admin_id' => $adminId,
                'status_verifikasi' => $keputusan,
                'catatan' => $catatan,
                'waktu_verifikasi' => $now,
            ]);

            $pemesanan->update([
                'status_pemesanan' => $statusBaru,
            ]);

        });

        $pesan = $keputusan === 'disetujui'
            ? "Pesanan {$pemesanan->nomor_pemesanan} disetujui (status: Menunggu Pembayaran)."
            : "Pesanan {$pemesanan->nomor_pemesanan} ditolak.";

        return redirect()
            ->route('admin.verifikasi-pemesanan.index')
            ->with('success', $pesan);
    }
}