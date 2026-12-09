<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VerifikasiPemesananRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'keputusan' => ['required', 'in:disetujui,ditolak'],
            'catatan' => ['required_if:keputusan,ditolak', 'nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'keputusan.required' => 'Keputusan verifikasi wajib dipilih.',
            'keputusan.in' => 'Keputusan harus berupa disetujui atau ditolak.',
            'catatan.required_if' => 'Alasan penolakan wajib diisi apabila pesanan ditolak.',
            'catatan.max' => 'Catatan maksimal 1000 karakter.',
        ];
    }
}