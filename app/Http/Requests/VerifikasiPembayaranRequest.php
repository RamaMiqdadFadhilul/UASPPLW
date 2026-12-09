<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VerifikasiPembayaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'keputusan' => ['required', 'in:Lunas,Ditolak'],

            'catatan_admin' => [
                'required_if:keputusan,Ditolak',
                'nullable',
                'string',
                'max:1000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'keputusan.required' => 'Keputusan verifikasi wajib dipilih.',
            'keputusan.in' => 'Keputusan hanya boleh Lunas atau Ditolak.',
            'catatan_admin.required_if' => 'Alasan penolakan wajib diisi.',
            'catatan_admin.max' => 'Catatan maksimal 1000 karakter.',
        ];
    }
}
