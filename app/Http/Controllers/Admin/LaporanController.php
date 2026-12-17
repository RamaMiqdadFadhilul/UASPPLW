<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LaporanController extends Controller
{
    private function filters(Request $request): array
    {
        return validator([
            'tanggal_awal' => $request->input(
                'tanggal_awal',
                now()->startOfMonth()->toDateString()
            ),
            'tanggal_akhir' => $request->input(
                'tanggal_akhir',
                now()->toDateString()
            ),
            'status' => $request->input('status'),
            'search' => $request->input('search'),
        ], [
            'tanggal_awal' => 'required|date_format:Y-m-d',
            'tanggal_akhir' => 'required|date_format:Y-m-d|after_or_equal:tanggal_awal',
            'status' => 'nullable|string|max:50',
            'search' => 'nullable|string|max:100',
        ])->validate();
    }

    private function statusPesanan(): array
    {
        return [
            'Menunggu Verifikasi',
            'Menunggu Pembayaran',
            'Siap Dikerjakan',
            'Dalam Pengerjaan',
            'Selesai',
            'Ditolak',
            'Pembatalan Diajukan',
            'Dibatalkan',
        ];
    }

    private function rupiah($nominal): string
    {
        return 'Rp ' . number_format(
            $nominal ?? 0,
            2,
            ',',
            '.'
        );
    }

    private function periode(array $filters): array
    {
        return [
            CarbonImmutable::parse(
                $filters['tanggal_awal']
            )->startOfDay(),

            CarbonImmutable::parse(
                $filters['tanggal_akhir']
            )->addDay()->startOfDay(),
        ];
    }

    // ==========================================
    // R1 - LAPORAN PENDAPATAN FULL PAYMENT
    // ==========================================

    public function pendapatan(Request $request)
    {
        abort_unless(
            Schema::hasTable('pembayaran') &&
            Schema::hasTable('pemesanan'),
            503,
            'Modul pembayaran belum terintegrasi.'
        );

        $filters = $this->filters($request);
        $statusOptions = $this->statusPesanan();

        [$awal, $akhir] = $this->periode($filters);

        $query = DB::table('pembayaran as b')
            ->join(
                'pemesanan as p',
                'p.id_pemesanan',
                '=',
                'b.pemesanan_id'
            )
            ->join(
                'users as u',
                'u.id_user',
                '=',
                'p.pelanggan_id'
            )
            ->where('b.status_pembayaran', 'Lunas')
            ->whereColumn(
                'b.nominal',
                '=',
                'p.total_tagihan'
            )
            ->where('b.waktu_verifikasi', '>=', $awal)
            ->where('b.waktu_verifikasi', '<', $akhir);

        if (!empty($filters['status'])) {
            $query->where(
                'p.status_pemesanan',
                $filters['status']
            );
        }

        if (!empty($filters['search'])) {
            $search = '%' . mb_strtolower(
                trim($filters['search'])
            ) . '%';

            $query->where(function ($q) use ($search) {
                $q->whereRaw(
                    'LOWER(p.nomor_pemesanan) LIKE ?',
                    [$search]
                )->orWhereRaw(
                    'LOWER(u.name) LIKE ?',
                    [$search]
                )->orWhereRaw(
                    'LOWER(b.metode_pembayaran) LIKE ?',
                    [$search]
                );
            });
        }

        $totalPendapatan = (clone $query)
            ->sum('b.nominal');

        $jumlahPembayaran = (clone $query)
            ->count('b.id_pembayaran');

        $pesananSelesai = (clone $query)
            ->where('p.status_pemesanan', 'Selesai')
            ->distinct()
            ->count('p.id_pemesanan');

        $rataRata = $jumlahPembayaran > 0
            ? $totalPendapatan / $jumlahPembayaran
            : 0;

        $rows = (clone $query)
            ->select([
                'p.nomor_pemesanan',
                'u.name as pelanggan',
                'b.metode_pembayaran',
                'b.nominal',
                'b.status_pembayaran',
                'b.waktu_verifikasi',
                'p.status_pemesanan',
            ])
            ->orderByDesc('b.waktu_verifikasi')
            ->orderByDesc('b.id_pembayaran')
            ->paginate(15)
            ->withQueryString();

        $title = 'Laporan Pendapatan';
        $routeName = 'laporan.pendapatan';

        $description = 'Rekap penerimaan pembayaran penuh '
            . 'yang telah diverifikasi oleh admin '
            . 'berdasarkan periode transaksi.';

        $summary = [
            'Total Pendapatan' => $this->rupiah(
                $totalPendapatan
            ),
            'Pembayaran Lunas' => $jumlahPembayaran,
            'Pesanan Selesai' => $pesananSelesai,
            'Rata-rata Pembayaran' => $this->rupiah(
                $rataRata
            ),
        ];

        $columns = [
            'nomor_pemesanan' => 'Nomor Pesanan',
            'pelanggan' => 'Pelanggan',
            'metode_pembayaran' => 'Metode Pembayaran',
            'nominal' => 'Nominal',
            'status_pembayaran' => 'Status Pembayaran',
            'waktu_verifikasi' => 'Tanggal Verifikasi',
            'status_pemesanan' => 'Status Pesanan',
        ];

        $moneyColumns = ['nominal'];

        return view('admin.laporan.index', compact(
            'title',
            'routeName',
            'description',
            'summary',
            'columns',
            'moneyColumns',
            'rows',
            'filters',
            'statusOptions'
        ));
    }

    // ==========================================
    // R2 - LAPORAN LAYANAN TERPOPULER
    // ==========================================

    public function layanan(Request $request)
    {
        $filters = $this->filters($request);
        $statusOptions = $this->statusPesanan();

        [$awal, $akhir] = $this->periode($filters);

        $query = DB::table('detail_pemesanan as d')
            ->join(
                'pemesanan as p',
                'p.id_pemesanan',
                '=',
                'd.pemesanan_id'
            )
            ->join(
                'layanan as l',
                'l.id_layanan',
                '=',
                'd.layanan_id'
            )
            ->join(
                'kategori_layanan as k',
                'k.id_kategori',
                '=',
                'l.id_kategori'
            )
            ->where('p.created_at', '>=', $awal)
            ->where('p.created_at', '<', $akhir)
            ->whereNotIn('p.status_pemesanan', [
                'Ditolak',
                'Dibatalkan',
            ]);

        if (!empty($filters['status'])) {
            $query->where(
                'p.status_pemesanan',
                $filters['status']
            );
        }

        if (!empty($filters['search'])) {
            $search = '%' . mb_strtolower(
                trim($filters['search'])
            ) . '%';

            $query->where(function ($q) use ($search) {
                $q->whereRaw(
                    'LOWER(l.nama_layanan) LIKE ?',
                    [$search]
                )->orWhereRaw(
                    'LOWER(k.nama_kategori) LIKE ?',
                    [$search]
                );
            });
        }

        $jumlahLayanan = (clone $query)
            ->distinct()
            ->count('l.id_layanan');

        $frekuensiQuery = (clone $query)
            ->select('p.id_pemesanan', 'l.id_layanan')
            ->distinct();

        $frekuensi = DB::query()
            ->fromSub($frekuensiQuery, 'frekuensi_layanan')
            ->count();

        $totalKuantitas = (clone $query)
            ->sum('d.kuantitas');

        $totalPendapatan = (clone $query)
            ->where('p.status_pemesanan', 'Selesai')
            ->sum('d.subtotal');

        $rows = (clone $query)
            ->select([
                'l.id_layanan',
                'l.nama_layanan',
                'k.nama_kategori',
            ])
            ->selectRaw(
                'COUNT(DISTINCT p.id_pemesanan) as frekuensi'
            )
            ->selectRaw(
                'SUM(d.kuantitas) as total_kuantitas'
            )
            ->selectRaw(
                'SUM(CASE
                    WHEN p.status_pemesanan = ?
                    THEN d.subtotal
                    ELSE 0
                END) as pendapatan',
                ['Selesai']
            )
            ->groupBy(
                'l.id_layanan',
                'l.nama_layanan',
                'k.nama_kategori'
            )
            ->orderByDesc('frekuensi')
            ->orderByDesc('total_kuantitas')
            ->orderBy('l.id_layanan')
            ->paginate(15)
            ->withQueryString();

        $title = 'Laporan Layanan Terpopuler';
        $routeName = 'laporan.layanan';

        $description = 'Rekap popularitas layanan berdasarkan '
            . 'frekuensi, kuantitas, dan nilai layanan '
            . 'pada pesanan selesai. '
            . 'Pesanan ditolak dan dibatalkan tidak dihitung.';

        $statusOptions = array_values(array_diff(
            $statusOptions,
            ['Ditolak', 'Dibatalkan']
        ));

        $summary = [
            'Jenis Layanan Dipesan' => $jumlahLayanan,
            'Frekuensi Pemesanan' => $frekuensi,
            'Total Kuantitas' => $totalKuantitas,
            'Pendapatan Layanan' => $this->rupiah(
                $totalPendapatan
            ),
        ];

        $columns = [
            'nama_layanan' => 'Nama Layanan',
            'nama_kategori' => 'Kategori',
            'frekuensi' => 'Frekuensi Pemesanan',
            'total_kuantitas' => 'Total Kuantitas',
            'pendapatan' => 'Pendapatan',
        ];

        $moneyColumns = ['pendapatan'];

        return view('admin.laporan.index', compact(
            'title',
            'routeName',
            'description',
            'summary',
            'columns',
            'moneyColumns',
            'rows',
            'filters',
            'statusOptions'
        ));
    }

    // ==========================================
    // R3 - LAPORAN PRODUKTIVITAS PETUGAS
    // ==========================================

    public function produktivitas(Request $request)
    {
        abort_unless(
            Schema::hasTable('petugas') &&
            Schema::hasTable('penugasan') &&
            Schema::hasTable('pekerjaan'),
            503,
            'Modul penugasan belum terintegrasi.'
        );

        $filters = $this->filters($request);

        $statusOptions = [
            'Menunggu Konfirmasi',
            'Diterima',
            'Dalam Pengerjaan',
            'Selesai',
            'Ditolak',
            'Dibatalkan',
        ];

        [$awal, $akhir] = $this->periode($filters);

        $query = DB::table('petugas as pt')
            ->join(
                'penugasan as t',
                't.petugas_id',
                '=',
                'pt.id_petugas'
            )
            ->leftJoin(
                'pekerjaan as j',
                'j.penugasan_id',
                '=',
                't.id_penugasan'
            )
            ->where('t.waktu_penugasan', '>=', $awal)
            ->where('t.waktu_penugasan', '<', $akhir);

        if (!empty($filters['status'])) {
            $query->where(
                't.status_penugasan',
                $filters['status']
            );
        }

        if (!empty($filters['search'])) {
            $search = '%' . mb_strtolower(
                trim($filters['search'])
            ) . '%';

            $query->where(function ($q) use ($search) {
                $q->whereRaw(
                    'LOWER(pt.nama_lengkap) LIKE ?',
                    [$search]
                )->orWhereRaw(
                    'LOWER(pt.keahlian) LIKE ?',
                    [$search]
                );
            });
        }

        $jumlahPetugas = (clone $query)
            ->distinct()
            ->count('pt.id_petugas');

        $totalDiterima = (clone $query)
            ->whereIn('t.status_penugasan', [
                'Diterima',
                'Dalam Pengerjaan',
                'Selesai',
            ])
            ->count();

        $totalSelesai = (clone $query)
            ->where('j.status_pekerjaan', 'Selesai')
            ->count();

        $totalBerjalan = (clone $query)
            ->whereIn('j.status_pekerjaan', [
                'Menuju Lokasi',
                'Dalam Pengerjaan',
            ])
            ->count();

        $rows = (clone $query)
            ->select([
                'pt.id_petugas',
                'pt.nama_lengkap',
                'pt.keahlian',
            ])
            ->selectRaw(
                'COUNT(t.id_penugasan) as total_penugasan'
            )
            ->selectRaw(
                'SUM(CASE
                    WHEN t.status_penugasan IN (?, ?, ?)
                    THEN 1 ELSE 0
                END) as total_diterima',
                [
                    'Diterima',
                    'Dalam Pengerjaan',
                    'Selesai',
                ]
            )
            ->selectRaw(
                'SUM(CASE
                    WHEN j.status_pekerjaan = ?
                    THEN 1 ELSE 0
                END) as total_selesai',
                ['Selesai']
            )
            ->selectRaw(
                'SUM(CASE
                    WHEN j.status_pekerjaan IN (?, ?)
                    THEN 1 ELSE 0
                END) as total_berjalan',
                [
                    'Menuju Lokasi',
                    'Dalam Pengerjaan',
                ]
            )
            ->groupBy(
                'pt.id_petugas',
                'pt.nama_lengkap',
                'pt.keahlian'
            )
            ->orderByDesc('total_selesai')
            ->orderByDesc('total_diterima')
            ->orderBy('pt.id_petugas')
            ->paginate(15)
            ->withQueryString();

        $title = 'Laporan Produktivitas Petugas';
        $routeName = 'laporan.produktivitas';

        $description = 'Rekap produktivitas petugas '
            . 'berdasarkan tanggal penugasan, '
            . 'tugas diterima, pekerjaan selesai, '
            . 'dan pekerjaan berjalan.';

        $summary = [
            'Jumlah Petugas' => $jumlahPetugas,
            'Penugasan Diterima' => $totalDiterima,
            'Pekerjaan Selesai' => $totalSelesai,
            'Pekerjaan Berjalan' => $totalBerjalan,
        ];

        $columns = [
            'nama_lengkap' => 'Nama Petugas',
            'keahlian' => 'Keahlian',
            'total_penugasan' => 'Total Penugasan',
            'total_diterima' => 'Diterima',
            'total_selesai' => 'Selesai',
            'total_berjalan' => 'Berjalan',
        ];

        $moneyColumns = [];

        return view('admin.laporan.index', compact(
            'title',
            'routeName',
            'description',
            'summary',
            'columns',
            'moneyColumns',
            'rows',
            'filters',
            'statusOptions'
        ));
    }

    // ==========================================
    // R4 - LAPORAN REKAPITULASI PEMESANAN
    // ==========================================

    public function pemesanan(Request $request)
    {
        $filters = $this->filters($request);
        $statusOptions = $this->statusPesanan();

        [$awal, $akhir] = $this->periode($filters);

        $query = DB::table('pemesanan as p')
            ->join(
                'users as u',
                'u.id_user',
                '=',
                'p.pelanggan_id'
            )
            ->join(
                'jenis_properti as jp',
                'jp.id_jenis_properti',
                '=',
                'p.jenis_properti_id'
            )
            ->where('p.created_at', '>=', $awal)
            ->where('p.created_at', '<', $akhir);

        $hasArea = Schema::hasTable('area_layanan')
            && Schema::hasColumn(
                'pemesanan',
                'area_layanan_id'
            );

        if ($hasArea) {
            $query->leftJoin(
                'area_layanan as a',
                'a.id',
                '=',
                'p.area_layanan_id'
            );
        }

        if (!empty($filters['status'])) {
            $query->where(
                'p.status_pemesanan',
                $filters['status']
            );
        }

        if (!empty($filters['search'])) {
            $search = '%' . mb_strtolower(
                trim($filters['search'])
            ) . '%';

            $query->where(function ($q) use ($search, $hasArea) {
                $q->whereRaw(
                    'LOWER(p.nomor_pemesanan) LIKE ?',
                    [$search]
                )->orWhereRaw(
                    'LOWER(u.name) LIKE ?',
                    [$search]
                )->orWhereRaw(
                    'LOWER(p.alamat_pengerjaan) LIKE ?',
                    [$search]
                )->orWhereRaw(
                    'LOWER(jp.nama_jenis) LIKE ?',
                    [$search]
                );

                if ($hasArea) {
                    $q->orWhereRaw(
                        'LOWER(a.nama_area) LIKE ?',
                        [$search]
                    );
                }
            });
        }

        $totalPemesanan = (clone $query)->count();

        $totalTagihan = (clone $query)
            ->sum('p.total_tagihan');

        $pesananSelesai = (clone $query)
            ->where('p.status_pemesanan', 'Selesai')
            ->count();

        $pesananAktif = (clone $query)
            ->whereNotIn('p.status_pemesanan', [
                'Selesai',
                'Ditolak',
                'Dibatalkan',
            ])
            ->count();

        $dataQuery = (clone $query)->select([
            'p.id_pemesanan',
            'p.nomor_pemesanan',
            'p.created_at as tanggal_pemesanan',
            'u.name as pelanggan',
            'jp.nama_jenis as jenis_properti',
            'p.alamat_pengerjaan',
            'p.total_tagihan',
            'p.status_pemesanan',
        ]);

        if ($hasArea) {
            $dataQuery->selectRaw(
                'COALESCE(a.nama_area, ?) as area_layanan',
                ['Belum ditentukan']
            );
        } else {
            $dataQuery->selectRaw(
                '? as area_layanan',
                ['Belum terintegrasi']
            );
        }

        $rows = $dataQuery
            ->orderByDesc('p.created_at')
            ->orderByDesc('p.id_pemesanan')
            ->paginate(15)
            ->withQueryString();

        $title = 'Rekapitulasi Pemesanan';
        $routeName = 'laporan.pemesanan';

        $description = 'Rekap seluruh transaksi pemesanan '
            . 'berdasarkan periode, pelanggan, lokasi, '
            . 'total tagihan, dan status pesanan.';

        $summary = [
            'Total Pemesanan' => $totalPemesanan,
            'Total Tagihan' => $this->rupiah(
                $totalTagihan
            ),
            'Pesanan Selesai' => $pesananSelesai,
            'Pesanan Aktif' => $pesananAktif,
        ];

        $columns = [
            'nomor_pemesanan' => 'Nomor Pesanan',
            'tanggal_pemesanan' => 'Tanggal Pemesanan',
            'pelanggan' => 'Pelanggan',
            'jenis_properti' => 'Jenis Properti',
            'area_layanan' => 'Area Layanan',
            'alamat_pengerjaan' => 'Alamat Pengerjaan',
            'total_tagihan' => 'Total Tagihan',
            'status_pemesanan' => 'Status',
        ];

        $moneyColumns = ['total_tagihan'];

        return view('admin.laporan.index', compact(
            'title',
            'routeName',
            'description',
            'summary',
            'columns',
            'moneyColumns',
            'rows',
            'filters',
            'statusOptions'
        ));
    }
}