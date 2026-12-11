<?php

namespace App\Http\Requests\Portal;

use App\Models\Pengajuan;
use App\Models\Program;
use App\Models\SyaratBerkas;
use App\Support\Unggahan;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Keputusan kolom: WAJIB = nama, NIK, No KK, HP, tanggal lahir, desa,
 * kecamatan, jumlah anggota (1-30), alamat. OPSIONAL = tempat lahir,
 * penghasilan (>= 0), alasan. Dokumen wajib mengikuti tiap program.
 */
class PengajuanStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Pengajuan::class);
    }

    protected function prepareForValidation(): void
    {
        $h = (int) $this->input('lahir_hari');
        $b = (int) $this->input('lahir_bulan');
        $t = (int) $this->input('lahir_tahun');

        if ($h > 0 && $b > 0 && $t > 0 && checkdate($b, $h, $t)) {
            $this->merge(['tanggal_lahir' => sprintf('%04d-%02d-%02d', $t, $b, $h)]);
        }
    }

    /** @return Collection<int, SyaratBerkas> */
    private function barisBerkas(): Collection
    {
        $program = $this->integer('program_id') > 0
            ? Program::with('syaratBerkas')->find($this->integer('program_id'))
            : null;

        return $program?->syaratBerkas ?? collect();
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        $baris = $this->barisBerkas();
        $maksMb = max(1, (int) pengaturan('berkas.maks_mb', 2));

        $aturan = [
            'nama_lengkap' => ['required', 'string', 'max:120'],
            'nik' => ['required', 'digits:16'],
            'no_kk' => ['required', 'digits:16'],
            'tempat_lahir' => ['nullable', 'string', 'max:60'],
            'lahir_hari' => ['required', 'integer', 'between:1,31'],
            'lahir_bulan' => ['required', 'integer', 'between:1,12'],
            'lahir_tahun' => ['required', 'integer', 'between:1926,2010'],
            'tanggal_lahir' => ['required', 'date', 'before:today', function ($attr, $nilai, $gagal): void {
                $usia = Carbon::parse($nilai)->age;
                if ($usia < 17 || $usia > 100) {
                    $gagal('Umumnya pemohon berusia 17 sampai 100 tahun.');
                }
            }],
            'alamat' => ['required', 'string', 'max:500'],
            'desa' => ['required', 'string', 'max:80'],
            'kecamatan' => ['required', 'string', 'max:80'],
            'no_hp' => ['required', 'regex:/^(\+62|0)8[0-9]{7,12}$/'],
            'anggota_keluarga' => ['required', 'integer', 'min:1', 'max:30'],
            'penghasilan_bulanan' => ['nullable', 'integer', 'min:0'],
            'alasan' => ['nullable', 'string', 'max:1000'],
            'program_id' => ['required', Rule::exists('programs', 'id')->where('is_aktif', true)],
            'pernyataan' => ['required', 'accepted'],
        ];

        foreach ($baris as $row) {
            $mimes = $row->jenis_berkas === SyaratBerkas::JENIS_GAMBAR_SAJA
                ? ['jpg', 'jpeg', 'png']
                : ['jpg', 'jpeg', 'png', 'pdf'];
            $aturan['berkas.'.$row->id] = [
                $row->wajib ? 'required' : 'nullable',
                'file',
                'mimes:'.implode(',', $mimes),
                'max:'.($maksMb * 1024),
            ];
        }

        return $aturan;
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        $maksMb = max(1, (int) pengaturan('berkas.maks_mb', 2));

        $pesan = [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus tepat 16 angka.',
            'no_kk.required' => 'Nomor Kartu Keluarga wajib diisi.',
            'no_kk.digits' => 'Nomor KK harus tepat 16 angka.',
            'lahir_hari.required' => 'Tanggal lahir wajib dilengkapi.',
            'lahir_bulan.required' => 'Tanggal lahir wajib dilengkapi.',
            'lahir_tahun.required' => 'Tanggal lahir wajib dilengkapi.',
            'tanggal_lahir.required' => 'Tanggal lahir tidak valid, periksa tanggal-bulan-tahun.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
            'desa.required' => 'Desa/kelurahan wajib diisi.',
            'kecamatan.required' => 'Kecamatan wajib diisi.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.regex' => 'Nomor HP diawali 08 atau +62, 9–15 digit. Contoh: 081234567890.',
            'anggota_keluarga.required' => 'Jumlah anggota keluarga wajib diisi.',
            'anggota_keluarga.min' => 'Jumlah anggota keluarga minimal 1.',
            'anggota_keluarga.max' => 'Jumlah anggota keluarga maksimal 30.',
            'penghasilan_bulanan.min' => 'Penghasilan tidak boleh negatif.',
            'program_id.required' => 'Pilih dulu program bantuannya.',
            'program_id.exists' => 'Program tidak tersedia atau sudah ditutup.',
            'pernyataan.required' => 'Centang dulu pernyataan kebenaran data.',
            'pernyataan.accepted' => 'Centang dulu pernyataan kebenaran data.',
        ];

        foreach ($this->barisBerkas() as $row) {
            if ($row->wajib) {
                $pesan['berkas.'.$row->id.'.required'] = $row->nama.' wajib diunggah.';
            }
            $pesan['berkas.'.$row->id.'.uploaded'] = $row->nama.' gagal diunggah ke server. Coba lagi; bila tetap gagal, hubungi petugas.';
            $pesan['berkas.'.$row->id.'.mimes'] = $row->nama.' harus '.
                ($row->jenis_berkas === SyaratBerkas::JENIS_GAMBAR_SAJA ? 'foto JPG atau PNG asli.' : 'JPG, PNG, atau PDF asli (bukan hasil ganti nama).');
            $pesan['berkas.'.$row->id.'.max'] = 'Ukuran '.$row->nama.' maksimal '.$maksMb.' MB.';
        }

        return $pesan;
    }

    protected function withValidator(Validator $validator): void
    {
        // Ganti pesan `uploaded` generik dengan sebab spesifik per kode galat PHP.
        $validator->after(function (Validator $v): void {
            foreach ($this->barisBerkas() as $row) {
                $kunci = 'berkas.'.$row->id;
                $pesan = Unggahan::pesan($this->file($kunci), $row->nama);

                if ($pesan !== null) {
                    $v->errors()->forget($kunci);
                    $v->errors()->add($kunci, $pesan);
                }
            }
        });
    }
}
