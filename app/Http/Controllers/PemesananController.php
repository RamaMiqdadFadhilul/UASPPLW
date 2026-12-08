<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Role;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PemesananController extends Controller
{
    public function index(Request $request)
    {
        $pelangganId = $this->getPelangganId($request);

        $pemesanan = Pemesanan::where(
                'pelanggan_id',
                $pelangganId
            )
            ->latest('created_at')
            ->orderByDesc('id')
            ->paginate(10);

        return view('pemesanan.index', compact('pemesanan'));
    }

    public function create(Request $request)
    {
        $this->getPelangganId($request);

        $layanan = DB::table('layanan')
            ->where('is_active', true)
            ->orderBy('nama_layanan')
            ->get();

        $jenisProperti = DB::table('jenis_properti')
            ->where('is_active', true)
            ->orderBy('nama_jenis')
            ->get();

        $areaLayanan = DB::table('area_layanan')
            ->where('is_active', true)
            ->orderBy('nama_area')
            ->get();

        $layananJenisProperti = DB::table(
            'layanan_jenis_properti'
        )->get();

        return view('pemesanan.create', compact(
            'layanan',
            'jenisProperti',
            'areaLayanan',
            'layananJenisProperti'
        ));
    }
public function store(Request $request)
{
    $pelangganId = $this->getPelangganId($request);

    $validated = $request->validate([
        'jenis_properti_id' => 'required|integer',
        'area_layanan_id' => 'required|integer',
        'alamat_pengerjaan' => 'required|string|max:1000',
        'tanggal_jadwal' => 'required|date_format:Y-m-d|after_or_equal:today',
        'jam_mulai' => 'required|date_format:H:i',
        'catatan_pelanggan' => 'nullable|string|max:1000',

        'layanan' => 'required|array|min:1|max:20',
        'layanan.*.layanan_id' => 'required|integer|distinct',
        'layanan.*.kuantitas' => 'required|integer|min:1|max:100',
    ], [
        'jenis_properti_id.required' => 'Jenis properti wajib dipilih.',
        'area_layanan_id.required' => 'Area layanan wajib dipilih.',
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
        $jadwalMulai,
        $request
    ) {
        // Validasi jenis properti aktif.
        $jenisProperti = DB::table('jenis_properti')
            ->where('id', $validated['jenis_properti_id'])
            ->where('is_active', true)
            ->first();

        if (!$jenisProperti) {
            throw ValidationException::withMessages([
                'jenis_properti_id' => 'Jenis properti tidak tersedia.',
            ]);
        }

        // Validasi area layanan aktif.
        $areaLayanan = DB::table('area_layanan')
            ->where('id', $validated['area_layanan_id'])
            ->where('is_active', true)
            ->first();

        if (!$areaLayanan) {
            throw ValidationException::withMessages([
                'area_layanan_id' => 'Area layanan tidak tersedia.',
            ]);
        }

        $totalTagihan = 0;
        $totalDurasi = 0;
        $details = [];

        foreach ($validated['layanan'] as $index => $item) {

            // Mengambil harga dan durasi asli dari database.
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

            // Memeriksa kesesuaian jenis properti.
            $sesuai = DB::table('layanan_jenis_properti')
                ->where('layanan_id', $layanan->id_layanan)
                ->where(
                    'jenis_properti_id',
                    $validated['jenis_properti_id']
                )
                ->exists();

            if (!$sesuai) {
                throw ValidationException::withMessages([
                    "layanan.$index.layanan_id" =>
                        $layanan->nama_layanan .
                        ' tidak mendukung jenis properti yang dipilih.',
                ]);
            }

            $kuantitas = (int) $item['kuantitas'];

            // Nominal dihitung dalam satuan perseratus rupiah.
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

            // Menyimpan snapshot setiap layanan.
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

        // Menyimpan header pemesanan.
        $pemesanan = Pemesanan::create([
            'nomor_pemesanan' => 'CC-' . Str::ulid(),
            'pelanggan_id' => $pelangganId,
            'jenis_properti_id' => $validated['jenis_properti_id'],
            'area_layanan_id' => $validated['area_layanan_id'],
            'alamat_pengerjaan' => $validated['alamat_pengerjaan'],
            'tanggal_jadwal' => $validated['tanggal_jadwal'],
            'jam_mulai' => $validated['jam_mulai'],
            'estimasi_selesai' => $estimasiSelesai->toDateTimeString(),
            'catatan_pelanggan' => $validated['catatan_pelanggan'] ?? null,
            'total_tagihan' => $this->formatNominal($totalTagihan),
            'status_pemesanan' => Pemesanan::STATUS_MENUNGGU_VERIFIKASI,
        ]);

        // Menyimpan seluruh detail pemesanan.
        $pemesanan->detailPemesanan()->createMany(
            $details
        );

        // Mencatat riwayat status pertama.
        $pemesanan->riwayatStatus()->create([
            'status_sebelumnya' => null,
            'status_baru' => Pemesanan::STATUS_MENUNGGU_VERIFIKASI,
            'diubah_oleh' => $request->user()->id,
            'keterangan' => 'Pemesanan dibuat oleh pelanggan.',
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
                'layanan.nama_layanan'
            )
            ->orderBy('detail_pemesanan.id')
            ->get();

        $riwayatStatus = $pemesanan
            ->riwayatStatus()
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        return view('pemesanan.show', compact(
            'pemesanan',
            'detailPemesanan',
            'riwayatStatus'
        ));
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

        $pelangganId = DB::table('pelanggan')
            ->where('user_id', $user->id)
            ->value('id');

        abort_unless(
            $pelangganId !== null,
            403,
            'Profil pelanggan belum tersedia.'
        );

        return (int) $pelangganId;
    }
}