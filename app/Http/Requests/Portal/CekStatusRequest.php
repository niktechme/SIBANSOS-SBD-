<?php

namespace App\Http\Requests\Portal;

use Illuminate\Foundation\Http\FormRequest;

class CekStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, array<int, string>> */
    public function rules(): array
    {
        return [
            'nomor' => ['required', 'string', 'max:30'],
            'nik_akhir' => ['required', 'digits:4'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'nomor.required' => 'Isi nomor pengajuan Anda. Contoh: BS-2026-PKH-00001.',
            'nik_akhir.required' => 'Isi 4 angka terakhir NIK Anda.',
            'nik_akhir.digits' => 'Hanya 4 angka terakhir NIK, bukan NIK penuh.',
        ];
    }
}
