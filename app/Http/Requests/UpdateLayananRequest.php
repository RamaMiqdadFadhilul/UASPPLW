<?php

namespace App\Http\Requests;

use App\Models\Layanan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLayananRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_kategori'          => 'required|exists:kategori_layanan,id_kategori',
            'nama_layanan'         => [
                'required', 'string', 'max:150',
                Rule::unique('layanan', 'nama_layanan')
                    ->where('id_kategori', $this->id_kategori)
                    ->ignore($this->route('layanan'), 'id_layanan'),
            ],
            'deskripsi'            => 'nullable|string|max:1000',
            'harga_satuan'         => 'required|numeric|min:0|max:9999999999',
            'satuan_harga'         => ['required', Rule::in(Layanan::SATUAN_HARGA)],
            'estimasi_durasi'      => 'required|integer|min:1|max:1440',
            'gambar'               => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'jenis_properti_ids'   => 'nullable|array',
            'jenis_properti_ids.*' => 'integer|exists:jenis_properti,id',
            'is_active'            => 'required|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'id_kategori.required'          => 'Kategori wajib dipilih.',
            'id_kategori.exists'            => 'Kategori yang dipilih tidak valid.',
            'nama_layanan.required'         => 'Nama layanan wajib diisi.',
            'nama_layanan.unique'           => 'Nama layanan sudah ada pada kategori ini.',
            'harga_satuan.required'         => 'Harga satuan wajib diisi.',
            'harga_satuan.numeric'          => 'Harga satuan harus berupa angka.',
            'harga_satuan.min'              => 'Harga satuan tidak boleh negatif.',
            'satuan_harga.required'         => 'Satuan harga wajib dipilih.',
            'satuan_harga.in'               => 'Satuan harga tidak valid.',
            'estimasi_durasi.required'      => 'Estimasi durasi wajib diisi.',
            'estimasi_durasi.integer'       => 'Estimasi durasi harus berupa bilangan bulat (menit).',
            'estimasi_durasi.min'           => 'Estimasi durasi minimal 1 menit.',
            'estimasi_durasi.max'           => 'Estimasi durasi maksimal 1440 menit (24 jam).',
            'gambar.image'                  => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes'                  => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max'                    => 'Ukuran gambar maksimal 2 MB.',
            'jenis_properti_ids.array'      => 'Pilihan jenis properti tidak valid.',
            'jenis_properti_ids.*.integer'  => 'ID jenis properti harus berupa angka.',
            'jenis_properti_ids.*.exists'   => 'Salah satu jenis properti yang dipilih tidak valid.',
        ];
    }
}