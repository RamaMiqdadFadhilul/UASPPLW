<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreKategoriLayananRequest;
use App\Http\Requests\UpdateKategoriLayananRequest;
use App\Models\KategoriLayanan;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class KategoriLayananController extends Controller
{
    public function index(Request $request)
    {
        $kategori = KategoriLayanan::query()
            ->when($request->q, fn ($query, $cari) =>
                $query->where('nama_kategori', 'ilike', "%{$cari}%"))
            ->orderBy('nama_kategori')
            ->paginate(10)
            ->withQueryString();

        return view('admin.master.kategori-layanan.index', compact('kategori'));
    }

    public function create()
    {
        return view('admin.master.kategori-layanan.create');
    }

    public function store(StoreKategoriLayananRequest $request)
    {
        KategoriLayanan::create($request->validated());

        return redirect()->route('admin.master.kategori-layanan.index')
            ->with('success', 'Kategori layanan berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kategori = KategoriLayanan::findOrFail($id);

        return view('admin.master.kategori-layanan.edit', compact('kategori'));
    }

    public function update(UpdateKategoriLayananRequest $request, $id)
    {
        $kategori = KategoriLayanan::findOrFail($id);
        $kategori->update($request->validated());

        return redirect()->route('admin.master.kategori-layanan.index')
            ->with('success', 'Kategori layanan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kategori = KategoriLayanan::findOrFail($id);

        try {
            $kategori->delete();
        } catch (QueryException $exception) {
            return redirect()->route('admin.master.kategori-layanan.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh layanan. Hapus atau pindahkan layanan terkait terlebih dahulu.');
        }

        return redirect()->route('admin.master.kategori-layanan.index')
            ->with('success', 'Kategori layanan berhasil dihapus.');
    }
}