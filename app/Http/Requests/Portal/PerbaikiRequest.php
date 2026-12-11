<?php

namespace App\Http\Requests\Portal;

use App\Enums\StatusPengajuan;
use App\Models\Pengajuan;
use App\Models\SyaratBerkas;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Validation\Validator;

/**
 * Perbaikan oleh pemilik saat status perlu_perbaikan.
 * Program, NIK, dan nomor tidak ada di aturan: diabaikan bila dikirim.
 */
class PerbaikiRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Pengajuan $pengajuan */
        $pengajuan = $this->route('pengajuan');

        return $pengajuan->user_id === $this->user()->id
            && $pengajuan->status === StatusPengajuan::PerluPerbaikan;
    }

    /** @return Collection<int, SyaratBerkas> */
    private function barisBerkas(): Collection
    {
        /** @var Pengajuan $pengajuan */
        $pengajuan = $this->route('pengajuan');

        return $pengajuan->program->syaratBerkas ?? collect();
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        $maksMb = max(1, (int) pengaturan('berkas.maks_mb', 2));

        $aturan = [
            'nama_lengkap' => ['required', 'string', 'max:120'],
            'no_hp' => ['required', 'regex:/^(\+62|0)8[0-9]{7,12}$/'],
            'alamat' => ['required', 'string', 'max:500'],
            'desa' => ['required', 'string', 'max:80'],
            'kecamatan' => ['required', 'string', 'max:80'],
            'anggota_keluarga' => ['required', 'integer', 'min:1', 'max:30'],
            'penghasilan_bulanan' => ['nullable', 'integer', 'min:0'],
            'alasan' => ['nullable', 'string', 'max:1000'],
        ];

        foreach ($this->barisBerkas() as $row) {
            $mimes = $row->jenis_berkas === SyaratBerkas::JENIS_GAMBAR_SAJA
                ? ['jpg', 'jpeg', 'png']
                : ['jpg', 'jpeg', 'png', 'pdf'];
            $aturan['berkas.'.$row->id] = [
                'nullable',
                'file',
                'mimes:'.implode(',', $mimes),
                'max:'.($maksMb * 1024),
            ];
        }

        return $aturan;
    }

    protected function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v): void {
            /** @var Pengajuan $pengajuan */
            $pengajuan = $this->route('pengajuan');
            $aktif = $pengajuan->berkasAktif()->get();

            foreach ($this->barisBerkas() as $row) {
                if (! $row->wajib) {
                    continue;
                }

                $adaBaru = $this->file('berkas.'.$row->id) !== null;
                $adaLama = $aktif->contains(
                    fn ($b): bool => ($b->syarat_berkas_id !== null && (int) $b->syarat_berkas_id === (int) $row->id)
                        || ($b->syarat_berkas_id === null && $b->jenis === $row->nama)
                );

                if (! $adaBaru && ! $adaLama) {
                    $v->errors()->add('berkas.'.$row->id, $row->nama.' wajib diunggah.');
                }
            }
        });
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        $maksMb = max(1, (int) pengaturan('berkas.maks_mb', 2));

        $pesan = [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.regex' => 'Nomor HP diawali 08 atau +62, 9–15 digit. Contoh: 081234567890.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'desa.required' => 'Desa/kelurahan wajib diisi.',
            'kecamatan.required' => 'Kecamatan wajib diisi.',
            'anggota_keluarga.required' => 'Jumlah anggota keluarga wajib diisi.',
            'anggota_keluarga.min' => 'Jumlah anggota keluarga minimal 1.',
            'anggota_keluarga.max' => 'Jumlah anggota keluarga maksimal 30.',
            'penghasilan_bulanan.min' => 'Penghasilan tidak boleh negatif.',
        ];

        foreach ($this->barisBerkas() as $row) {
            $pesan['berkas.'.$row->id.'.mimes'] = $row->nama.' harus '.
                ($row->jenis_berkas === SyaratBerkas::JENIS_GAMBAR_SAJA ? 'foto JPG atau PNG asli.' : 'JPG, PNG, atau PDF asli (bukan hasil ganti nama).');
            $pesan['berkas.'.$row->id.'.max'] = 'Ukuran '.$row->nama.' maksimal '.$maksMb.' MB.';
        }

        return $pesan;
    }
}
