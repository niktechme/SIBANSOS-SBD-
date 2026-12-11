<?php

namespace App\Http\Requests\Panel;

use App\Models\SyaratBerkas;
use App\Support\NormalisasiTeks;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ProgramRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('program.kelola');
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        $id = $this->route('program')?->id;

        return [
            'kode' => ['required', 'string', 'max:10', 'alpha_dash', Rule::unique('programs', 'kode')->ignore($id)],
            'nama' => ['required', 'string', 'max:120'],
            'deskripsi' => ['required', 'string'],
            'syarat_kelayakan' => ['nullable', 'string'],
            'prosedur' => ['required', 'string'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'is_aktif' => ['nullable', 'boolean'],
            'kelompok_bantuan' => ['nullable', 'string', 'max:30', 'alpha_dash'],
            'berkas_rows' => ['required', 'array', 'min:1'],
            'berkas_rows.*.id' => ['nullable', 'integer'],
            'berkas_rows.*.nama' => ['required', 'string', 'max:80'],
            'berkas_rows.*.wajib' => ['nullable', 'boolean'],
            'berkas_rows.*.jenis_berkas' => ['required', Rule::in(SyaratBerkas::daftarJenis())],
            'berkas_rows.*.keterangan' => ['nullable', 'string', 'max:160'],
            'berkas_rows.*.hapus' => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $baris = collect($this->input('berkas_rows', []))
            ->reject(fn ($b): bool => empty($b['id']) && trim((string) ($b['nama'] ?? '')) === '')
            ->values()
            ->all();
        $this->merge(['berkas_rows' => $baris]);

        // Terima dd/mm/yyyy dari komponen tanggal; Y-m-d dibiarkan apa adanya.
        foreach (['tanggal_mulai', 'tanggal_selesai'] as $kunci) {
            $nilai = $this->input($kunci);

            if (is_string($nilai) && preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $nilai, $m) && checkdate((int) $m[2], (int) $m[1], (int) $m[3])) {
                $this->merge([$kunci => "{$m[3]}-{$m[2]}-{$m[1]}"]);
            }
        }
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v): void {
            $baris = collect($this->input('berkas_rows', []))
                ->reject(fn ($b): bool => ! empty($b['hapus']));

            if ($baris->isEmpty()) {
                $v->errors()->add('berkas_rows', 'Isi minimal satu berkas persyaratan.');
            }

            if ($baris->isNotEmpty() && $baris->where('wajib', true)->isEmpty()) {
                $v->errors()->add('berkas_rows', 'Minimal satu berkas harus wajib.');
            }

            $nama = $baris->map(fn ($b): string => mb_strtolower(trim((string) ($b['nama'] ?? ''))));
            if ($nama->count() !== $nama->unique()->count()) {
                $v->errors()->add('berkas_rows', 'Nama berkas tidak boleh kembar dalam satu program.');
            }
        });
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'kode.unique' => 'Kode program ini sudah dipakai.',
            'kelompok_bantuan.alpha_dash' => 'Kelompok bantuan hanya huruf, angka, dasis, dan garis bawah.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        ];
    }

    /** @return array<string, mixed> */
    public function validated($key = null, $default = null): mixed
    {
        $data = parent::validated($key, $default);

        // Normalisasi hanya untuk hasil penuh; bila satu kunci diminta,
        // kembalikan apa adanya agar daftar tidak tercemar kunci lain.
        if ($key !== null || ! is_array($data)) {
            return $data;
        }

        $data['is_aktif'] = $this->boolean('is_aktif');

        $kelompok = trim((string) ($data['kelompok_bantuan'] ?? ''));
        $data['kelompok_bantuan'] = $kelompok === '' ? null : mb_strtolower($kelompok);

        foreach (['syarat_kelayakan', 'prosedur'] as $kolom) {
            if (isset($data[$kolom])) {
                $data[$kolom] = NormalisasiTeks::gabung($data[$kolom]) ?: null;
            }
        }

        return $data;
    }
}
