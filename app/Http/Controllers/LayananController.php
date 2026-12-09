<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLayananRequest;
use App\Http\Requests\UpdateLayananRequest;
use App\Models\KategoriLayanan;
use App\Models\Layanan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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

        return view('layanan.index', compact('layanan', 'daftarKategori'));
    }

    public function create()
    {
        $daftarKategori = KategoriLayanan::where('is_active', true)
            ->orderBy('nama_kategori')->get();

        return view('layanan.create', compact('daftarKategori'));
    }

    public function store(StoreLayananRequest $request)
    {
        // dd([
        //     'has_file' => $request->hasFile('gambar'),
        //     'file' => $request->file('gambar'),
        //     'all_files' => $request->allFiles(),
        //     'content_type' => $request->header('Content-Type'),
        // ]);
        $data = $request->validated();

        if ($request->hasFile('gambar') && !$request->file('gambar')->isValid()) {
            dd([
                'error_code'    => $request->file('gambar')->getError(),
                'error_message' => $request->file('gambar')->getErrorMessage(),
                'tmp_dir'       => sys_get_temp_dir(),
            ]);
        }
                if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('layanan', 'public');
        }

        Layanan::create($data);

        return redirect()->route('layanan.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $layanan = Layanan::findOrFail($id);

        $daftarKategori = KategoriLayanan::where('is_active', true)
            ->orWhere('id_kategori', $layanan->id_kategori)
            ->orderBy('nama_kategori')->get();

        return view('layanan.edit', compact('layanan', 'daftarKategori'));
    }

    public function update(UpdateLayananRequest $request, $id)
    {
        $layanan = Layanan::findOrFail($id);
        $data = $request->validated();

        if ($request->hasFile('gambar')) {
            if (!empty($layanan->gambar) && !str_starts_with($layanan->gambar, 'http')) {
                Storage::disk('public')->delete($layanan->gambar);
            }

            $data['gambar'] = $request->file('gambar')->store('layanan', 'public');
        }

        $layanan->update($data);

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
}