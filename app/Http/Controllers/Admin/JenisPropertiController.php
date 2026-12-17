<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\JenisProperti;
use Illuminate\Http\Request;

class JenisPropertiController extends Controller
{
    public function index(Request $request)
    {
        $jenisProperti = JenisProperti::query()
            ->when($request->q, function ($query, $cari) {
                $query->where('nama_jenis', 'ilike', "%{$cari}%");
            })
            ->orderBy('id_jenis_properti')
            ->paginate(10)
            ->withQueryString();

        return view('admin.master.jenis-properti.index', compact('jenisProperti'));
    }

    public function create()
    {
        return view('admin.master.jenis-properti.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_jenis' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        $data['is_active'] = true;

        JenisProperti::create($data);

        return redirect()->route('jenis-properti.index')
            ->with('success', 'Jenis properti berhasil ditambahkan.');
    }

    public function edit(JenisProperti $jenis_properti)
    {
        return view('admin.master.jenis-properti.edit', [
            'properti' => $jenis_properti
        ]);
    }

    public function update(Request $request, JenisProperti $jenis_properti)
    {
        $data = $request->validate([
            'nama_jenis' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'is_active' => 'required|boolean',
        ]);

        $jenis_properti->update($data);

        return redirect()->route('jenis-properti.index')
            ->with('success', 'Jenis properti berhasil diubah.');
    }

    public function destroy(JenisProperti $jenis_properti)
    {
        $jenis_properti->update([
            'is_active' => false
        ]);

        return redirect()->route('jenis-properti.index')
            ->with('success', 'Jenis properti berhasil dinonaktifkan.');
    }
}
