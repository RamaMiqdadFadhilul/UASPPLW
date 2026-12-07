<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLayananRequest;
use App\Http\Requests\UpdateLayananRequest;
use App\Models\KategoriLayanan;
use App\Models\Layanan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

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
            ->paginate(10)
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
        Layanan::create($request->validated());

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
        $layanan->update($request->validated());

        return redirect()->route('layanan.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kategori = KategoriLayanan::findOrFail($id);

        if ($kategori->layanan()->exists()) {
            return redirect()->route('kategori-layanan.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki layanan. Nonaktifkan saja.');
        }

        $kategori->delete();

        return redirect()->route('kategori-layanan.index')
            ->with('success', 'Kategori layanan berhasil dihapus.');
    }
}