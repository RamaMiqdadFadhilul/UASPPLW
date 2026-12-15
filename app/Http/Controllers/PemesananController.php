<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Role;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PemesananController extends Controller
{
    public function index(Request $request)
    {
        $pelangganId = $this->getPelangganId($request);
        $status = $request->query('status', 'Semua');
        $search = trim((string) $request->query('search', ''));

        $baseQuery = Pemesanan::where('pelanggan_id', $pelangganId);

        $statusCounts = (clone $baseQuery)
            ->selectRaw('status_pemesanan, COUNT(*) as jumlah')
            ->groupBy('status_pemesanan')
            ->pluck('jumlah', 'status_pemesanan');

        $query = clone $baseQuery;

        if ($status === 'Tidak Berhasil') {
            $query->whereIn('status_pemesanan', [
                Pemesanan::STATUS_DITOLAK,
                Pemesanan::STATUS_DIBATALKAN,
            ]);
        } elseif ($status !== 'Semua') {
            $allowedStatuses = [
                Pemesanan::STATUS_MENUNGGU_VERIFIKASI,
                Pemesanan::STATUS_MENUNGGU_PEMBAYARAN,
                Pemesanan::STATUS_SIAP_DIKERJAKAN,
                Pemesanan::STATUS_DALAM_PENGERJAAN,
                Pemesanan::STATUS_SELESAI,
            ];

            if (in_array($status, $allowedStatuses, true)) {
                $query->where('status_pemesanan', $status);
            } else {
                $status = 'Semua';
            }
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where('nomor_pemesanan', 'ilike', "%{$search}%")
                    ->orWhere('alamat_pengerjaan', 'ilike', "%{$search}%");
            });
        }

        $pemesanan = $query
            ->with('detailPemesanan.layanan')
            ->latest('created_at')
            ->orderByDesc('id_pemesanan')
            ->paginate(8)
            ->withQueryString();

        return view('pelanggan.pemesanan.index', compact(
            'pemesanan',
            'status',
            'search',
            'statusCounts',
        ));
    }

    public function create(Request $request)
    {
        $pelangganId = $this->getPelangganId($request);

        $layanan = DB::table('layanan')
            ->where('is_active', true)
            ->orderBy('nama_layanan')
            ->get()
            ->map(function ($item) {
                $item->jenis_properti_ids = DB::table('layanan_jenis_properti')
                    ->where('layanan_id', $item->id_layanan)
                    ->pluck('jenis_properti_id')
                    ->map(fn ($id) => (int) $id)
                    ->values()
                    ->all();

                return $item;
            });

        $jenisProperti = DB::table('jenis_properti')
            ->where('is_active', true)
            ->select('*', 'id_jenis_properti as id')
            ->orderBy('nama_jenis')
            ->get();

        $alamatList = collect();
        if (Schema::hasTable('alamat_pelanggan')) {
            $query = DB::table('alamat_pelanggan as ap');

            if (Schema::hasTable('jenis_properti') && Schema::hasColumn('alamat_pelanggan', 'jenis_properti_id')) {
                $query->leftJoin('jenis_properti as jp', 'jp.id_jenis_properti', '=', 'ap.jenis_properti_id')
                    ->select(
                        'ap.*',
                        'ap.id_alamat_pelanggan as id',
                        DB::raw('COALESCE(jp.nama_jenis, ap.label_alamat) as label_tampil')
                    );
            } else {
                $query->select(
                    'ap.*',
                    'ap.id_alamat_pelanggan as id',
                    DB::raw('ap.label_alamat as label_tampil')
                );
            }

            $alamatList = $query
                ->where('ap.user_id', $pelangganId)
                ->orderByDesc('ap.is_default')
                ->orderByDesc('ap.id_alamat_pelanggan')
                ->get();
        }

        return view('pelanggan.pemesanan.create', compact(
            'layanan',
            'jenisProperti',
            'alamatList',
        ));
    }

    public function store(Request $request)
    {
        $pelangganId = $this->getPelangganId($request);

        $validated = $request->validate([
            'alamat_pelanggan_id' => 'nullable|integer',
            'jenis_properti_id' => 'nullable|integer',
            'alamat_pengerjaan' => 'required|string|max:1000',
            'tanggal_jadwal' => 'required|date_format:Y-m-d|after_or_equal:today',
            'jam_mulai' => 'required|date_format:H:i',
            'catatan_pelanggan' => 'nullable|string|max:1000',

            'layanan' => 'required|array|min:1|max:20',
            'layanan.*.layanan_id' => 'required|integer|distinct',
            'layanan.*.kuantitas' => 'required|integer|min:1|max:100',
        ], [
            'alamat_pengerjaan.required' => 'Alamat pengerjaan wajib diisi.',
            'tanggal_jadwal.required' => 'Tanggal jadwal wajib diisi.',
            'tanggal_jadwal.after_or_equal' => 'Tanggal jadwal tidak boleh di masa lalu.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'layanan.required' => 'Minimal satu layanan wajib dipilih.',
            'layanan.*.layanan_id.distinct' => 'Layanan tidak boleh dipilih lebih dari sekali.',
            'layanan.*.kuantitas.min' => 'Kuantitas minimal 1.',
            'layanan.*.kuantitas.max' => 'Kuantitas maksimal 100.',
        ]);

        $jadwalMulai = CarbonImmutable::createFromFormat(
            '!Y-m-d H:i',
            $validated['tanggal_jadwal'] . ' ' . $validated['jam_mulai'],
            config('app.timezone')
        );

        if ($jadwalMulai->lessThanOrEqualTo(CarbonImmutable::now())) {
            throw ValidationException::withMessages([
                'jam_mulai' => 'Jadwal pengerjaan harus berada di masa mendatang.',
            ]);
        }

        $pemesanan = DB::transaction(function () use (
            $validated,
            $pelangganId,
            $jadwalMulai
        ) {
            $alamatDipilih = null;
            if (!empty($validated['alamat_pelanggan_id']) && Schema::hasTable('alamat_pelanggan')) {
                $alamatDipilih = DB::table('alamat_pelanggan')
                    ->where('id_alamat_pelanggan', $validated['alamat_pelanggan_id'])
                    ->where('user_id', $pelangganId)
                    ->first();

                if (!$alamatDipilih) {
                    throw ValidationException::withMessages([
                        'alamat_pelanggan_id' => 'Alamat tersimpan tidak valid atau bukan milik akun Anda.',
                    ]);
                }
            }

            $jenisPropertiId = $validated['jenis_properti_id'] ?? null;
            if (!$jenisPropertiId && $alamatDipilih && !empty($alamatDipilih->jenis_properti_id)) {
                $jenisPropertiId = (int) $alamatDipilih->jenis_properti_id;
            }
            if (!$jenisPropertiId) {
                $jenisPropertiId = DB::table('jenis_properti')
                    ->where('is_active', true)
                    ->orderBy('id_jenis_properti')
                    ->value('id_jenis_properti');
            }

            $jenisProperti = $jenisPropertiId
                ? DB::table('jenis_properti')
                    ->where('id_jenis_properti', $jenisPropertiId)
                    ->where('is_active', true)
                    ->first()
                : null;

            if (!$jenisProperti) {
                throw ValidationException::withMessages([
                    'alamat_pelanggan_id' => 'Jenis properti pada alamat belum tersedia atau tidak aktif.',
                ]);
            }

            $totalTagihan = 0;
            $totalDurasi = 0;
            $details = [];

            foreach ($validated['layanan'] as $index => $item) {
                $layanan = DB::table('layanan')
                    ->where('id_layanan', $item['layanan_id'])
                    ->where('is_active', true)
                    ->first();

                if (!$layanan) {
                    throw ValidationException::withMessages([
                        "layanan.$index.layanan_id" =>
                            'Layanan tidak tersedia.',
                    ]);
                }

                $kompatibel = DB::table('layanan_jenis_properti')
                    ->where('layanan_id', $layanan->id_layanan)
                    ->where(
                        'jenis_properti_id',
                        $jenisProperti->id_jenis_properti_jenis_properti
                    )
                    ->exists();

                if (!$kompatibel) {
                    throw ValidationException::withMessages([
                        "layanan.$index.layanan_id" =>
                            'Layanan tidak sesuai dengan jenis properti pada alamat terpilih.',
                    ]);
                }

                $kuantitas = (int) $item['kuantitas'];

                $hargaSatuan = (int) round(
                    (float) $layanan->harga_satuan * 100
                );

                $durasiSatuan = (int) $layanan->estimasi_durasi;

                if (
                    $hargaSatuan < 0 ||
                    $hargaSatuan > 999999999999999 ||
                    $durasiSatuan < 1
                ) {
                    throw ValidationException::withMessages([
                        "layanan.$index.layanan_id" =>
                            'Harga atau durasi layanan tidak valid.',
                    ]);
                }

                $subtotal = $hargaSatuan * $kuantitas;
                $durasi = $durasiSatuan * $kuantitas;

                $totalTagihan += $subtotal;
                $totalDurasi += $durasi;

                $details[] = [
                    'layanan_id' => $layanan->id_layanan,
                    'harga_satuan' => $this->formatNominal($hargaSatuan),
                    'kuantitas' => $kuantitas,
                    'estimasi_durasi_menit' => $durasiSatuan,
                    'subtotal' => $this->formatNominal($subtotal),
                ];
            }

            if ($totalTagihan > 999999999999999) {
                throw ValidationException::withMessages([
                    'layanan' => 'Total tagihan melebihi batas sistem.',
                ]);
            }

            if ($totalDurasi > 43200) {
                throw ValidationException::withMessages([
                    'layanan' => 'Estimasi durasi maksimal 30 hari.',
                ]);
            }

            $estimasiSelesai = $jadwalMulai->addMinutes(
                $totalDurasi
            );

            $alamatFinal = trim((string) $validated['alamat_pengerjaan']);
            if ($alamatFinal === '' && $alamatDipilih) {
                $alamatFinal = (string) $alamatDipilih->alamat_lengkap;
            }

            $payloadPemesanan = [
                'nomor_pemesanan' => 'CC-' . Str::ulid(),
                'pelanggan_id' => $pelangganId,
                'jenis_properti_id' => $jenisProperti->id,
                'alamat_pengerjaan' => $alamatFinal,
                'tanggal_jadwal' => $validated['tanggal_jadwal'],
                'jam_mulai' => $validated['jam_mulai'],
                'estimasi_selesai' => $estimasiSelesai->toDateTimeString(),
                'catatan_pelanggan' => $validated['catatan_pelanggan'] ?? null,
                'total_tagihan' => $this->formatNominal($totalTagihan),
                'status_pemesanan' => Pemesanan::STATUS_MENUNGGU_VERIFIKASI,
            ];

            if ($alamatDipilih && Schema::hasColumn('pemesanan', 'alamat_pelanggan_id')) {
                $payloadPemesanan['alamat_pelanggan_id'] = $alamatDipilih->id_alamat_pelanggan_alamat_pelanggan;
            }

            $pemesanan = Pemesanan::create($payloadPemesanan);

            $pemesanan->detailPemesanan()->createMany(
                $details
            );

            DB::table('riwayat_status_pemesanan')->insert([
                'pemesanan_id' => $pemesanan->id,
                'status_sebelumnya' => null,
                'status_baru' => 'Menunggu Verifikasi',
                'diubah_oleh' => $pelangganId,
                'keterangan' => 'Pemesanan baru dibuat oleh pelanggan.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $pemesanan;
        });

        return redirect()
            ->route('pemesanan.show', $pemesanan)
            ->with(
                'success',
                'Pemesanan berhasil dibuat dan menunggu verifikasi admin.'
            );
    }

    public function show(
        Request $request,
        Pemesanan $pemesanan
    ) {
        $pelangganId = $this->getPelangganId($request);

        abort_unless(
            (int) $pemesanan->pelanggan_id === $pelangganId,
            403
        );

        $detailPemesanan = $pemesanan
            ->detailPemesanan()
            ->join(
                'layanan',
                'layanan.id_layanan',
                '=',
                'detail_pemesanan.layanan_id'
            )
            ->select(
                'detail_pemesanan.*',
                'detail_pemesanan.id_detail_pemesanan as id',
                'layanan.nama_layanan'
            )
            ->orderBy('detail_pemesanan.id_detail_pemesanan')
            ->get();

        $dokumentasi = DB::table('dokumentasi_pekerjaan as d')
            ->join('pekerjaan as j', 'j.id_pekerjaan', '=', 'd.pekerjaan_id')
            ->join('penugasan as t', 't.id_penugasan', '=', 'j.penugasan_id')
            ->where('t.pemesanan_id', $pemesanan->id)
            ->select('d.id_dokumentasi_pekerjaan as id', 'd.jenis_foto', 'd.keterangan', 'd.created_at')
            ->orderBy('d.created_at')
            ->get();

        return view('pelanggan.pemesanan.show', compact(
            'pemesanan',
            'detailPemesanan',
            'dokumentasi',
        ));
    }

    // Dokumentasi hanya dapat dilihat oleh pemilik pesanan.
    public function photo(Request $request, int $pemesanan, int $foto)
    {
        $pelangganId = $this->getPelangganId($request);

        $dokumen = DB::table('dokumentasi_pekerjaan as d')
            ->join('pekerjaan as j', 'j.id_pekerjaan', '=', 'd.pekerjaan_id')
            ->join('penugasan as t', 't.id_penugasan', '=', 'j.penugasan_id')
            ->join('pemesanan as p', 'p.id_pemesanan', '=', 't.pemesanan_id')
            ->where('p.id_pemesanan', $pemesanan)
            ->where('p.pelanggan_id', $pelangganId)
            ->where('d.id_dokumentasi_pekerjaan', $foto)
            ->value('d.path_foto');

        abort_unless($dokumen, 404);
        abort_unless(Storage::disk('local')->exists($dokumen), 404);

        return Storage::disk('local')->response($dokumen, null, [
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function formatNominal(int $nominal): string
    {
        return sprintf(
            '%d.%02d',
            intdiv($nominal, 100),
            $nominal % 100
        );
    }

    private function getPelangganId(Request $request): int
    {
        $user = $request->user();

        abort_unless(
            $user && $user->is_active,
            403
        );

        $roleName = Role::whereKey($user->role_id)
            ->value('nama_role');

        abort_unless(
            strtolower((string) $roleName) === 'pelanggan',
            403
        );

        return (int) $user->id;
    }
}