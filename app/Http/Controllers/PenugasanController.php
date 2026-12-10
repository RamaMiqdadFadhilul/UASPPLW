<?php

namespace App\Http\Controllers;

use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenugasanController extends Controller
{
    public function index()
    {
        $pemesanan = DB::table('pemesanan as p')
            ->join('users as u', 'u.id', '=', 'p.pelanggan_id')
            ->whereIn('p.status_pemesanan', [
                'Siap Dikerjakan',
                'Dalam Pengerjaan',
            ])
            ->whereExists(function ($q) {
                $q->selectRaw('1')
                    ->from('pembayaran as b')
                    ->whereColumn('b.pemesanan_id', 'p.id')
                    ->whereColumn('b.nominal', 'p.total_tagihan')
                    ->where('b.status_pembayaran', 'Lunas');
            })
            ->select('p.*', 'u.name as pelanggan')
            ->orderBy('p.tanggal_jadwal')
            ->paginate(10);

        $petugas = DB::table('petugas as pt')
            ->join('users as u', 'u.id', '=', 'pt.user_id')
            ->join('roles as r', 'r.id', '=', 'u.role_id')
            ->where('pt.is_active', true)
            ->where('u.is_active', true)
            ->whereRaw('LOWER(r.nama_role) = ?', ['petugas'])
            ->select('pt.*')
            ->orderBy('pt.nama_lengkap')
            ->get();

        $penugasan = DB::table('penugasan as t')
            ->join('petugas as pt', 'pt.id', '=', 't.petugas_id')
            ->whereIn(
                't.pemesanan_id',
                $pemesanan->pluck('id')
            )
            ->select(
                't.*',
                'pt.nama_lengkap'
            )
            ->get()
            ->groupBy('pemesanan_id');

        $riwayat = DB::table('penugasan as t')
        ->join('pemesanan as p', 'p.id', '=', 't.pemesanan_id')
        ->join('users as u', 'u.id', '=', 'p.pelanggan_id')
        ->join('petugas as pt', 'pt.id', '=', 't.petugas_id')
        ->leftJoin('users as a', 'a.id', '=', 't.admin_id')
        ->select(
            't.id',
            't.status_penugasan',
            't.waktu_penugasan',
            'p.nomor_pemesanan',
            'p.tanggal_jadwal',
            'p.jam_mulai',
            'u.name as pelanggan',
            'pt.nama_lengkap as petugas',
            'a.name as admin'
        )
        ->orderByDesc('t.waktu_penugasan')
        ->paginate(10, ['*'], 'riwayat_page');

        return view('penugasan.index', compact(
            'pemesanan',
            'petugas',
            'penugasan',
            'riwayat'
        ));
    }

    public function store(
        Request $request,
        int $pemesanan
    ) {
        $data = $request->validate([
            'petugas_id' => 'required|array|min:1',
            'petugas_id.*' => 'required|integer|distinct',
        ]);

        DB::transaction(function () use (
            $request,
            $pemesanan,
            $data
        ) {
            $pesanan = DB::table('pemesanan')
                ->where('id', $pemesanan)
                ->lockForUpdate()
                ->first();

            abort_if(!$pesanan, 404);

            if (!in_array($pesanan->status_pemesanan, [
                'Siap Dikerjakan',
                'Dalam Pengerjaan',
            ], true)) {
                throw ValidationException::withMessages([
                    'petugas_id' => 'Pesanan belum siap dikerjakan.',
                ]);
            }

            $lunas = DB::table('pembayaran')
                ->where('pemesanan_id', $pesanan->id)
                ->where('nominal', $pesanan->total_tagihan)
                ->where('status_pembayaran', 'Lunas')
                ->exists();

            if (!$lunas) {
                throw ValidationException::withMessages([
                    'petugas_id' => 'Pembayaran penuh belum diverifikasi.',
                ]);
            }

            $mulai = CarbonImmutable::parse(
                $pesanan->tanggal_jadwal . ' ' . $pesanan->jam_mulai
            );

            $selesai = CarbonImmutable::parse(
                $pesanan->estimasi_selesai
            );

            $ids = array_map('intval', $data['petugas_id']);

            sort($ids);

            foreach ($ids as $petugasId) {

                $profil = DB::table('petugas')
                    ->where('id', $petugasId)
                    ->where('is_active', true)
                    ->lockForUpdate()
                    ->first();

                if (!$profil) {
                    throw ValidationException::withMessages([
                        'petugas_id' => 'Profil petugas tidak aktif.',
                    ]);
                }

                $akunAktif = DB::table('users as u')
                    ->join('roles as r', 'r.id', '=', 'u.role_id')
                    ->where('u.id', $profil->user_id)
                    ->where('u.is_active', true)
                    ->whereRaw('LOWER(r.nama_role) = ?', ['petugas'])
                    ->exists();

                if (!$akunAktif) {
                    throw ValidationException::withMessages([
                        'petugas_id' => 'Akun petugas tidak aktif.',
                    ]);
                }

                $sudahDitugaskan = DB::table('penugasan')
                    ->where('pemesanan_id', $pesanan->id)
                    ->where('petugas_id', $petugasId)
                    ->exists();

                if ($sudahDitugaskan) {
                    throw ValidationException::withMessages([
                        'petugas_id' => $profil->nama_lengkap
                            . ' sudah memiliki penugasan pada pesanan ini.',
                    ]);
                }

                // Cek bentrok jadwal dengan penugasan lain.
                $jadwalLain = DB::table('penugasan as t')
                    ->join(
                        'pemesanan as p',
                        'p.id',
                        '=',
                        't.pemesanan_id'
                    )
                    ->where('t.petugas_id', $petugasId)
                    ->whereIn('t.status_penugasan', [
                        'Menunggu Konfirmasi',
                        'Diterima',
                        'Dalam Pengerjaan',
                    ])
                    ->whereNotIn('p.status_pemesanan', [
                        'Ditolak',
                        'Dibatalkan',
                        'Selesai',
                    ])
                    ->where(
                        'p.estimasi_selesai',
                        '>',
                        $mulai
                    )
                    ->select(
                        'p.tanggal_jadwal',
                        'p.jam_mulai',
                        'p.estimasi_selesai'
                    )
                    ->get();

                foreach ($jadwalLain as $jadwal) {

                    $mulaiLain = CarbonImmutable::parse(
                        $jadwal->tanggal_jadwal . ' ' . $jadwal->jam_mulai
                    );

                    if ($mulaiLain->lessThan($selesai)) {
                        throw ValidationException::withMessages([
                            'petugas_id' => 'Jadwal '
                                . $profil->nama_lengkap
                                . ' mengalami bentrok.',
                        ]);
                    }
                }

                $penugasanId = DB::table('penugasan')
                    ->insertGetId([
                        'pemesanan_id' => $pesanan->id,
                        'petugas_id' => $petugasId,
                        'admin_id' => $request->user()->id,
                        'status_penugasan' => 'Menunggu Konfirmasi',
                        'waktu_penugasan' => now(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                DB::table('pekerjaan')->insert([
                    'penugasan_id' => $penugasanId,
                    'status_pekerjaan' => 'Menunggu Pengerjaan',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        return back()->with(
            'success',
            'Penugasan petugas berhasil dibuat.'
        );
    }
}