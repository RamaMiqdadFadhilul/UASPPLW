<?php

namespace App\Http\Requests;

use App\Models\Layanan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLayananRequest extends FormRequest
{
    // protected function prepareForValidation(): void
    // {
    //     $file = $this->file('gambar');

    //     if ($file) {
    //         dd([
    //             'file_exists' => true,
    //             'is_valid' => $file->isValid(),
    //             'error_code' => $file->getError(),
    //             'error_message' => $file->getErrorMessage(),
    //             'tmp_dir' => sys_get_temp_dir(),
    //             'tmp_writable' => is_writable(sys_get_temp_dir()),
    //         ]);
    //     }
    // }
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_kategori'     => 'required|exists:kategori_layanan,id_kategori',
            'nama_layanan'    => [
                'required', 'string', 'max:150',
                Rule::unique('layanan', 'nama_layanan')
                    ->where('id_kategori', $this->id_kategori),
            ],
            'deskripsi'       => 'nullable|string|max:1000',
            'harga_satuan'    => 'required|numeric|min:0|max:9999999999',
            'satuan_harga'    => ['required', Rule::in(Layanan::SATUAN_HARGA)],
            'estimasi_durasi' => 'required|integer|min:1|max:1440',
            'gambar'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'       => 'required|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'id_kategori.required'     => 'Kategori wajib dipilih.',
            'id_kategori.exists'       => 'Kategori yang dipilih tidak valid.',
            'nama_layanan.required'    => 'Nama layanan wajib diisi.',
            'nama_layanan.unique'      => 'Nama layanan sudah ada pada kategori ini.',
            'harga_satuan.required'    => 'Harga satuan wajib diisi.',
            'harga_satuan.numeric'     => 'Harga satuan harus berupa angka.',
            'harga_satuan.min'         => 'Harga satuan tidak boleh negatif.',
            'satuan_harga.required'    => 'Satuan harga wajib dipilih.',
            'satuan_harga.in'          => 'Satuan harga tidak valid.',
            'estimasi_durasi.required' => 'Estimasi durasi wajib diisi.',
            'estimasi_durasi.integer'  => 'Estimasi durasi harus berupa bilangan bulat (menit).',
            'estimasi_durasi.min'      => 'Estimasi durasi minimal 1 menit.',
            'estimasi_durasi.max'      => 'Estimasi durasi maksimal 1440 menit (24 jam).',
            'gambar.image'             => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes'             => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max'               => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}

