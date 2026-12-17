<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;

use App\Models\DokumentasiPekerjaan;
use App\Services\PelaksanaanPekerjaanRules as Rules;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class PelaksanaanPekerjaanController extends Controller
{
    public function __construct(
        private Rules $rules
    ) {}

    // Daftar penugasan petugas.
    public function index(Request $request)
    {
        $petugasId = $this->getPetugasId($request);
        $filter = $request->string('filter')->toString();

        $query = DB::table('penugasan as t')
            ->join(
                'pemesanan as p',
                'p.id_pemesanan',
                '=',
                't.pemesanan_id'
            )
            ->leftJoin(
                'pekerjaan as j',
                'j.penugasan_id',
                '=',
                't.id_penugasan'
            )
            ->where('t.petugas_id', $petugasId)
            ->select(
                't.*',
                't.id_penugasan as id',
                'p.nomor_pemesanan',
                'p.tanggal_jadwal',
                'p.jam_mulai',
                'p.alamat_pengerjaan',
                'p.status_pemesanan',
                'j.status_pekerjaan'
            );

        if ($filter === 'penugasan') {
            $query->whereIn('t.status_penugasan', [
                'Menunggu Konfirmasi',
                'Diterima',
            ])->orderByDesc('t.id_penugasan');
        } elseif ($filter === 'jadwal') {
            $query->whereNotIn('t.status_penugasan', [
                'Ditolak',
                'Dibatalkan',
                'Selesai',
            ])
                ->orderBy('p.tanggal_jadwal')
                ->orderBy('p.jam_mulai');
        } elseif ($filter === 'pelaksanaan') {
            $query->whereIn('t.status_penugasan', [
                'Diterima',
                'Dalam Pengerjaan',
            ])->orderByDesc('t.id_penugasan');
        } elseif ($filter === 'riwayat') {
            $query->whereIn('t.status_penugasan', [
                'Selesai',
                'Ditolak',
                'Dibatalkan',
            ])->orderByDesc('t.id_penugasan');
        } else {
            $query->orderByDesc('t.id_penugasan');
        }

        $penugasan = $query->paginate(10)->withQueryString();

        return view(
            'petugas.pekerjaan.index',
            compact('penugasan', 'filter')
        );
    }

    // Detail penugasan dan pekerjaan.
    public function show(Request $request, int $penugasan)
    {
        $tugas = $this->ownedAssignment($request, $penugasan);

        $pemesanan = DB::table('pemesanan')
            ->select('*', 'id_pemesanan as id')
            ->where('id_pemesanan', $tugas->pemesanan_id)
            ->first();

        $pekerjaan = DB::table('pekerjaan')
            ->select('*', 'id_pekerjaan as id')
            ->where('penugasan_id', $tugas->id)
            ->first();

        abort_if(!$pemesanan || !$pekerjaan, 404);

        $dokumen = DokumentasiPekerjaan::where(
            'pekerjaan_id',
            $pekerjaan->id
        )->get();

        $pembayaranLunas = $this->pembayaranLunas(
            $pemesanan->id
        );

        // Kompatibilitas dengan Blade sebelumnya.
        $dpLunas = $pembayaranLunas;

        $rules = $this->rules;

        return view('petugas.pekerjaan.show', compact(
            'tugas',
            'pemesanan',
            'pekerjaan',
            'dokumen',
            'pembayaranLunas',
            'dpLunas',
            'rules'
        ));
    }

    // Menerima atau menolak penugasan.
    public function respond(Request $request, int $penugasan)
    {
        $data = $request->validate([
            'status' => ['required', 'in:Diterima,Ditolak'],
            'alasan_penolakan' => [
                'nullable',
                'required_if:status,Ditolak',
                'string',
                'max:1000',
            ],
        ]);

        $this->withLockedAssignment(
            $request,
            $penugasan,
            function ($tugas, $pesanan, $pekerjaan) use ($data) {

                $this->ensureAllowed(
                    $this->rules->canRespond(
                        $tugas->status_penugasan,
                        $pesanan->status_pemesanan,
                        $this->pembayaranLunas($pesanan->id)
                    ) &&
                    $pekerjaan->status_pekerjaan ===
                        Rules::MENUNGGU_PENGERJAAN,
                    'Penugasan tidak dapat direspons.'
                );

                DB::table('penugasan')
                    ->where('id_penugasan', $tugas->id)
                    ->update([
                        'status_penugasan' => $data['status'],
                        'alasan_penolakan' =>
                            $data['status'] === Rules::DITOLAK
                                ? $data['alasan_penolakan']
                                : null,
                        'waktu_respons' => now(),
                        'updated_at' => now(),
                    ]);
            }
        );

        return back()->with(
            'success',
            'Respons penugasan berhasil disimpan.'
        );
    }

    // Petugas menuju lokasi.
    public function depart(Request $request, int $penugasan)
    {
        $this->withLockedAssignment(
            $request,
            $penugasan,
            function ($tugas, $pesanan, $pekerjaan) use ($request) {

                $this->ensureAllowed(
                    $this->rules->canDepart(
                        $tugas->status_penugasan,
                        $pekerjaan->status_pekerjaan,
                        $pesanan->status_pemesanan,
                        $this->pembayaranLunas($pesanan->id)
                    ),
                    'Pekerjaan belum dapat dimulai.'
                );

                DB::table('pekerjaan')
                    ->where('id_pekerjaan', $pekerjaan->id)
                    ->update([
                        'status_pekerjaan' => Rules::MENUJU_LOKASI,
                        'updated_at' => now(),
                    ]);

                DB::table('penugasan')
                    ->where('id_penugasan', $tugas->id)
                    ->update([
                        'status_penugasan' => Rules::DALAM_PENGERJAAN,
                        'updated_at' => now(),
                    ]);

                $this->changeOrderStatus(
                    $pesanan,
                    Rules::DALAM_PENGERJAAN,
                    $request->user()->id,
                    'Petugas menuju lokasi pekerjaan.'
                );
            }
        );

        return back()->with(
            'success',
            'Status berhasil diubah menjadi Menuju Lokasi.'
        );
    }

    // Upload foto sebelum pekerjaan.
    public function start(Request $request, int $penugasan)
    {
        return $this->saveWorkPhoto(
            $request,
            $penugasan,
            false
        );
    }

    // Upload foto sesudah pekerjaan.
    public function finish(Request $request, int $penugasan)
    {
        return $this->saveWorkPhoto(
            $request,
            $penugasan,
            true
        );
    }

    private function saveWorkPhoto(
        Request $request,
        int $penugasan,
        bool $finish
    ) {
        $data = $request->validate([
            'foto' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'keterangan' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'catatan_petugas' => [
                $finish ? 'required' : 'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $path = null;

        try {
            $this->withLockedAssignment(
                $request,
                $penugasan,
                function ($tugas, $pesanan, $pekerjaan)
                    use ($request, $data, $finish, &$path) {

                    $pembayaranLunas = $this->pembayaranLunas(
                        $pesanan->id
                    );

                    $hasFotoSebelum = DokumentasiPekerjaan::where(
                        'pekerjaan_id',
                        $pekerjaan->id
                    )->where(
                        'jenis_foto',
                        DokumentasiPekerjaan::SEBELUM
                    )->exists();

                    if ($finish) {

                        $this->ensureAllowed(
                            $this->rules->canFinish(
                                $tugas->status_penugasan,
                                $pekerjaan->status_pekerjaan,
                                $pesanan->status_pemesanan,
                                $pembayaranLunas,
                                $hasFotoSebelum,
                                true
                            ),
                            'Pekerjaan belum dapat diselesaikan.'
                        );

                    } else {

                        $this->ensureAllowed(
                            $this->rules->canStart(
                                $tugas->status_penugasan,
                                $pekerjaan->status_pekerjaan,
                                $pesanan->status_pemesanan,
                                $pembayaranLunas,
                                true
                            ),
                            'Pekerjaan belum dapat dimulai.'
                        );
                    }

                    $path = Storage::disk('local')->putFile(
                        'dokumentasi-pekerjaan',
                        $request->file('foto')
                    );

                    abort_unless(
                        $path,
                        500,
                        'Gagal menyimpan foto.'
                    );

                    DokumentasiPekerjaan::create([
                        'pekerjaan_id' => $pekerjaan->id,
                        'jenis_foto' => $finish
                            ? DokumentasiPekerjaan::SESUDAH
                            : DokumentasiPekerjaan::SEBELUM,
                        'path_foto' => $path,
                        'keterangan' => $data['keterangan'] ?? null,
                    ]);

                    if (!$finish) {

                        DB::table('pekerjaan')
                            ->where('id_pekerjaan', $pekerjaan->id)
                            ->update([
                                'status_pekerjaan' =>
                                    Rules::DALAM_PENGERJAAN,
                                'waktu_mulai' => now(),
                                'updated_at' => now(),
                            ]);

                        return;
                    }

                    DB::table('pekerjaan')
                        ->where('id_pekerjaan', $pekerjaan->id)
                        ->update([
                            'status_pekerjaan' => Rules::SELESAI,
                            'waktu_selesai' => now(),
                            'catatan_petugas' => $data['catatan_petugas'],
                            'updated_at' => now(),
                        ]);

                    DB::table('penugasan')
                        ->where('id_penugasan', $tugas->id)
                        ->update([
                            'status_penugasan' => Rules::SELESAI,
                            'updated_at' => now(),
                        ]);

                    $statuses = DB::table('penugasan')
                        ->where('pemesanan_id', $pesanan->id)
                        ->pluck('status_penugasan')
                        ->all();

                    // Full Payment:
                    // Jika seluruh penugasan aktif selesai,
                    // pemesanan langsung berstatus Selesai.

                    if ($this->rules->allAssignmentsCompleted($statuses)) {

                        $this->changeOrderStatus(
                            $pesanan,
                            Rules::SELESAI,
                            $request->user()->id,
                            'Seluruh penugasan aktif telah selesai.'
                        );
                    }
                }
            );

        } catch (Throwable $exception) {

            if ($path) {
                Storage::disk('local')->delete($path);
            }

            throw $exception;
        }

        return back()->with(
            'success',
            $finish
                ? 'Pekerjaan berhasil diselesaikan.'
                : 'Pekerjaan berhasil dimulai.'
        );
    }

    // Menampilkan foto secara privat.
    public function photo(
        Request $request,
        int $penugasan,
        int $foto
    ) {
        $tugas = $this->ownedAssignment($request, $penugasan);

        $pekerjaan = DB::table('pekerjaan')
            ->where('penugasan_id', $tugas->id)
            ->first();

        abort_if(!$pekerjaan, 404);

        $dokumen = DokumentasiPekerjaan::where(
            'pekerjaan_id',
            $pekerjaan->id
        )->findOrFail($foto);

        abort_unless(
            Storage::disk('local')->exists($dokumen->path_foto),
            404
        );

        return Storage::disk('local')->response(
            $dokumen->path_foto,
            null,
            [
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    // Mendapatkan profil petugas aktif.
    private function getPetugasId(Request $request): int
    {
        Gate::authorize('perform-service');

        $petugasId = DB::table('petugas')
            ->where('user_id', $request->user()->id)
            ->where('is_active', true)
            ->value('id_petugas');

        abort_unless(
            $petugasId,
            403,
            'Profil petugas tidak ditemukan atau tidak aktif.'
        );

        return (int) $petugasId;
    }

    // Memastikan penugasan milik petugas yang login.
    private function ownedAssignment(
        Request $request,
        int $id
    ): object {
        $tugas = DB::table('penugasan')
            ->select('*', 'id_penugasan as id')
            ->where('id_penugasan', $id)
            ->where('petugas_id', $this->getPetugasId($request))
            ->first();

        abort_if(!$tugas, 404);

        return $tugas;
    }

    // Memeriksa Full Payment yang telah terverifikasi.
    private function pembayaranLunas(int $pemesananId): bool
    {
        return DB::table('pembayaran as b')
            ->join(
                'pemesanan as p',
                'p.id_pemesanan',
                '=',
                'b.pemesanan_id'
            )
            ->where('b.pemesanan_id', $pemesananId)
            ->where('b.status_pembayaran', Rules::LUNAS)
            ->whereColumn('b.nominal', '=', 'p.total_tagihan')
            ->exists();
    }

    // Transaksi dan penguncian data.
    private function withLockedAssignment(
        Request $request,
        int $id,
        callable $action
    ): void {
        DB::transaction(function () use ($request, $id, $action) {

            $initial = $this->ownedAssignment($request, $id);

            $pesanan = DB::table('pemesanan')
                ->select('*', 'id_pemesanan as id')
                ->where('id_pemesanan', $initial->pemesanan_id)
                ->lockForUpdate()
                ->first();

            abort_if(!$pesanan, 404);

            $tugas = DB::table('penugasan')
                ->select('*', 'id_penugasan as id')
                ->where('id_penugasan', $id)
                ->where('petugas_id', $initial->petugas_id)
                ->where('pemesanan_id', $pesanan->id)
                ->lockForUpdate()
                ->first();

            abort_if(!$tugas, 404);

            $pekerjaan = DB::table('pekerjaan')
                ->select('*', 'id_pekerjaan as id')
                ->where('penugasan_id', $tugas->id)
                ->lockForUpdate()
                ->first();

            abort_if(!$pekerjaan, 404);

            $action($tugas, $pesanan, $pekerjaan);
        });
    }

    // Menyimpan status dan riwayat pemesanan.
    private function changeOrderStatus(
        object $pesanan,
        string $statusBaru,
        int $userId,
        string $keterangan
    ): void {
        if ($pesanan->status_pemesanan === $statusBaru) {
            return;
        }

        DB::table('pemesanan')
            ->where('id_pemesanan', $pesanan->id)
            ->update([
                'status_pemesanan' => $statusBaru,
                'updated_at' => now(),
            ]);

        DB::table('riwayat_status_pemesanan')->insert([
            'pemesanan_id' => $pesanan->id,
            'status_sebelumnya' => $pesanan->status_pemesanan,
            'status_baru' => $statusBaru,
            'diubah_oleh' => $userId,
            'keterangan' => $keterangan,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    // Menolak perubahan status yang tidak valid.
    private function ensureAllowed(
        bool $condition,
        string $message
    ): void {
        if (!$condition) {
            throw ValidationException::withMessages([
                'status' => $message,
            ]);
        }
    }
}