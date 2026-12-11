<?php

namespace App\Http\Requests\Panel;

use App\Models\InformasiPelayanan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InformasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('informasi.kelola');
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:160'],
            'isi' => ['required', 'string', 'max:5000'],
            'jenis' => ['required', Rule::in(InformasiPelayanan::daftarJenis())],
            'program_id' => ['nullable', 'integer', Rule::exists('programs', 'id')],
            'tanggal_tayang' => ['required', 'date'],
            'tanggal_berakhir' => ['nullable', 'date', 'after_or_equal:tanggal_tayang'],
            'diterbitkan' => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        // Terima dd/mm/yyyy dari komponen tanggal; Y-m-d dibiarkan apa adanya.
        foreach (['tanggal_tayang', 'tanggal_berakhir'] as $kunci) {
            $nilai = $this->input($kunci);

            if (is_string($nilai) && preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $nilai, $m) && checkdate((int) $m[2], (int) $m[1], (int) $m[3])) {
                $this->merge([$kunci => "{$m[3]}-{$m[2]}-{$m[1]}"]);
            }
        }
    }

    /** @return array<string, mixed> */
    public function validated($key = null, $default = null): mixed
    {
        $data = parent::validated($key, $default);

        if ($key !== null || ! is_array($data)) {
            return $data;
        }

        $data['diterbitkan'] = $this->boolean('diterbitkan');
        $data['program_id'] = $this->input('program_id') ? (int) $this->input('program_id') : null;

        return $data;
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'judul.required' => 'Judul informasi wajib diisi.',
            'judul.max' => 'Judul maksimal 160 karakter.',
            'isi.required' => 'Isi informasi wajib diisi.',
            'isi.max' => 'Isi maksimal 5000 karakter.',
            'jenis.in' => 'Jenis informasi tidak dikenal.',
            'program_id.exists' => 'Program terkait tidak ditemukan.',
            'tanggal_tayang.required' => 'Tanggal tayang wajib diisi.',
            'tanggal_tayang.date' => 'Tanggal tayang tidak valid.',
            'tanggal_berakhir.after_or_equal' => 'Tanggal berakhir tidak boleh sebelum tanggal tayang.',
        ];
    }
}
