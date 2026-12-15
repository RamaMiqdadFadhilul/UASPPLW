<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Http\Requests\StoreLayananRequest;
use App\Http\Requests\UpdateLayananRequest;
use App\Models\KategoriLayanan;
use App\Models\Layanan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class LayananController extends Controller
{
    public function index(Request $request)
    {
        $layanan = Layanan::with('kategori')
            ->when($request->q, fn ($query, $cari) =>
                $query->where('nama_layanan', 'ilike', "%{$cari}%"))
            ->when($request->kategori, fn ($query, $id) =>
                $query->where('id_kategori', $id))
            ->orderBy('nama_layanan')
            ->paginate(25)
            ->withQueryString();

        $daftarKategori = KategoriLayanan::orderBy('nama_kategori')->get();

        return view('admin.master.layanan.index', compact('layanan', 'daftarKategori'));
    }

    public function create()
    {
        $daftarKategori = KategoriLayanan::where('is_active', true)
            ->orderBy('nama_kategori')->get();

        $jenisPropertiList = $this->getJenisPropertiList();
        $selectedJenisPropertiIds = [];

        return view('admin.master.layanan.create', compact(
            'daftarKategori',
            'jenisPropertiList',
            'selectedJenisPropertiIds'
        ));
    }

    public function store(StoreLayananRequest $request)
    {
        $data = $request->validated();
        $jenisPropertiIds = $data['jenis_properti_ids'] ?? [];
        unset($data['jenis_properti_ids']);

        $fileGambar = $request->file('gambar');
        if ($fileGambar && !$fileGambar->isValid()) {
            throw ValidationException::withMessages([
                'gambar' => 'Upload gambar gagal: ' . $fileGambar->getErrorMessage(),
            ]);
        }

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('layanan', 'public');
        }

        DB::transaction(function () use ($data, $jenisPropertiIds) {
            $layanan = Layanan::create($data);
            $this->syncJenisProperti($layanan, $jenisPropertiIds);
        });

        return redirect()->route('layanan.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $layanan = Layanan::findOrFail($id);

        $daftarKategori = KategoriLayanan::where('is_active', true)
            ->orWhere('id_kategori', $layanan->id_kategori)
            ->orderBy('nama_kategori')->get();

        $jenisPropertiList = $this->getJenisPropertiList();
        $selectedJenisPropertiIds = $this->getSelectedJenisPropertiIds($layanan);

        return view('admin.master.layanan.edit', compact(
            'layanan',
            'daftarKategori',
            'jenisPropertiList',
            'selectedJenisPropertiIds'
        ));
    }

    public function update(UpdateLayananRequest $request, $id)
    {
        $layanan = Layanan::findOrFail($id);
        $data = $request->validated();
        $jenisPropertiIds = $data['jenis_properti_ids'] ?? [];
        unset($data['jenis_properti_ids']);

        if ($request->hasFile('gambar')) {
            if (!empty($layanan->gambar) && !str_starts_with($layanan->gambar, 'http')) {
                Storage::disk('public')->delete($layanan->gambar);
            }

            $data['gambar'] = $request->file('gambar')->store('layanan', 'public');
        }

        DB::transaction(function () use ($layanan, $data, $jenisPropertiIds) {
            $layanan->update($data);
            $this->syncJenisProperti($layanan, $jenisPropertiIds);
        });

        return redirect()->route('layanan.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $layanan = Layanan::findOrFail($id);
        $oldGambar = $layanan->gambar;

        try {
            $layanan->delete();
        } catch (QueryException $e) {
            return redirect()->route('layanan.index')
                ->with('error', 'Layanan tidak dapat dihapus karena sudah dipakai pada pesanan. Nonaktifkan saja.');
        }

        if (!empty($oldGambar) && !str_starts_with($oldGambar, 'http')) {
            Storage::disk('public')->delete($oldGambar);
        }

        return redirect()->route('layanan.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }

    private function getJenisPropertiList()
    {
        if (!Schema::hasTable('jenis_properti')) {
            return collect();
        }

        $query = DB::table('jenis_properti');
        if (Schema::hasColumn('jenis_properti', 'is_active')) {
            $query->where('is_active', true);
        }

        return $query->orderBy('nama_jenis')->get();
    }

    private function getSelectedJenisPropertiIds(Layanan $layanan): array
    {
        if (!Schema::hasTable('layanan_jenis_properti')) {
            return [];
        }

        $layananKey = $layanan->id_layanan ?? $layanan->getKey();

        return DB::table('layanan_jenis_properti')
            ->where('layanan_id', $layananKey)
            ->pluck('jenis_properti_id')
            ->map(fn ($val) => (int) $val)
            ->all();
    }

    private function syncJenisProperti(Layanan $layanan, array $jenisPropertiIds): void
    {
        if (!Schema::hasTable('layanan_jenis_properti')) {
            return;
        }

        $layananKey = $layanan->id_layanan ?? $layanan->getKey();

        $validIds = [];
        if (Schema::hasTable('jenis_properti') && !empty($jenisPropertiIds)) {
            $validIds = DB::table('jenis_properti')
                ->whereIn('id_jenis_properti', array_map('intval', $jenisPropertiIds))
                ->pluck('id_jenis_properti')
                ->map(fn ($val) => (int) $val)
                ->unique()
                ->values()
                ->all();
        }

        DB::table('layanan_jenis_properti')
            ->where('layanan_id', $layananKey)
            ->delete();

        if (!empty($validIds)) {
            $now = now();
            $rows = array_map(fn ($jpId) => [
                'layanan_id' => $layananKey,
                'jenis_properti_id' => $jpId,
                'created_at' => $now,
                'updated_at' => $now,
            ], $validIds);

            DB::table('layanan_jenis_properti')->insert($rows);
        }
    }
}