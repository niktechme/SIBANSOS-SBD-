<?php

namespace App\Http\Requests\Panel;

use App\Support\Pengaturan;
use App\Support\Unggahan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class PengaturanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('pengaturan.kelola');
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        $tab = (string) $this->input('tab', 'identitas');

        $aturan = match ($tab) {
            'penandatangan' => [
                'ttd_nama' => ['nullable', 'string', 'max:120'],
                'ttd_jabatan' => ['nullable', 'string', 'max:120'],
                'ttd_nip' => ['nullable', 'digits:18'],
            ],
            'aturan' => [
                'sla_peringatan' => ['required', 'integer', 'min:0', 'max:30'],
                'sla_terlambat' => ['required', 'integer', 'min:1', 'max:60'],
                'berkas_maks_mb' => ['required', 'integer', 'min:1', 'max:10'],
            ],
            'kontak' => [
                'bantuan_wa' => ['nullable', 'regex:/^(\+62|0)8[0-9]{7,12}$/'],
                'bantuan_telepon' => ['nullable', 'string', 'max:20'],
            ],
            'layanan' => [
                'registrasi_buka' => ['nullable', 'boolean'],
            ],
            default => [
                'app_nama' => ['required', 'string', 'max:60'],
                'instansi_nama' => ['required', 'string', 'max:120'],
                'instansi_alamat' => ['nullable', 'string', 'max:255'],
                'instansi_telepon' => ['nullable', 'string', 'max:20'],
                'instansi_email' => ['nullable', 'email', 'max:160'],
                'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:1024'],
            ],
        };

        $aturan['tab'] = ['required', Rule::in(array_keys(Pengaturan::TAB))];

        return $aturan;
    }

    protected function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v): void {
            // Bila post_max_size terlampaui, PHP membuang seluruh body
            // (termasuk 'tab') — ganti hujan galat teknis dengan satu pesan.
            if (! $this->has('tab') && (int) $this->server('CONTENT_LENGTH', 0) > 0) {
                foreach (['tab', 'app_nama', 'instansi_nama'] as $kunci) {
                    $v->errors()->forget($kunci);
                }
                $v->errors()->add('tab', 'Data yang dikirim melebihi batas ukuran server. Kecilkan berkas logo (maksimal 1 MB) lalu coba lagi.');

                return;
            }

            // Ganti pesan `uploaded` generik logo dengan sebab spesifik.
            $pesanLogo = Unggahan::pesan($this->file('logo'), 'Logo');

            if ($pesanLogo !== null) {
                $v->errors()->forget('logo');
                $v->errors()->add('logo', $pesanLogo);
            }

            if ((string) $this->input('tab') !== 'aturan') {
                return;
            }

            $peringatan = (int) $this->input('sla_peringatan', 0);
            $terlambat = (int) $this->input('sla_terlambat', 0);

            if ($v->errors()->isEmpty() && $terlambat < $peringatan) {
                $v->errors()->add('sla_terlambat', 'Batas terlambat harus sama atau lebih besar dari batas peringatan.');
            }
        });
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'app_nama.required' => 'Nama aplikasi wajib diisi.',
            'app_nama.max' => 'Nama aplikasi maksimal 60 karakter.',
            'instansi_nama.required' => 'Nama dinas/instansi wajib diisi.',
            'instansi_nama.max' => 'Nama dinas/instansi maksimal 120 karakter.',
            'instansi_alamat.max' => 'Alamat maksimal 255 karakter.',
            'instansi_telepon.max' => 'Nomor telepon maksimal 20 karakter.',
            'instansi_email.email' => 'Format alamat email kurang tepat.',
            'logo.file' => 'Logo harus berupa berkas gambar.',
            'logo.uploaded' => 'Logo gagal diunggah oleh server (kemungkinan ukurannya melebihi batas server 2 MB atau koneksi terputus). Gunakan PNG/JPG asli di bawah 1 MB lalu coba lagi.',
            'logo.mimes' => 'Logo harus PNG atau JPG asli (SVG tidak diterima, hasil ganti nama ditolak).',
            'logo.max' => 'Ukuran logo maksimal 1 MB.',
            'ttd_nama.max' => 'Nama penandatangan maksimal 120 karakter.',
            'ttd_jabatan.max' => 'Jabatan penandatangan maksimal 120 karakter.',
            'ttd_nip.digits' => 'NIP harus tepat 18 angka.',
            'sla_peringatan.required' => 'Batas peringatan wajib diisi.',
            'sla_peringatan.integer' => 'Batas peringatan harus angka hari.',
            'sla_peringatan.min' => 'Batas peringatan minimal 0 hari.',
            'sla_peringatan.max' => 'Batas peringatan maksimal 30 hari.',
            'sla_terlambat.required' => 'Batas terlambat wajib diisi.',
            'sla_terlambat.integer' => 'Batas terlambat harus angka hari.',
            'sla_terlambat.min' => 'Batas terlambat minimal 1 hari.',
            'sla_terlambat.max' => 'Batas terlambat maksimal 60 hari.',
            'berkas_maks_mb.required' => 'Batas ukuran berkas wajib diisi.',
            'berkas_maks_mb.integer' => 'Batas ukuran berkas harus angka MB.',
            'berkas_maks_mb.min' => 'Batas ukuran berkas minimal 1 MB.',
            'berkas_maks_mb.max' => 'Batas ukuran berkas maksimal 10 MB.',
            'bantuan_wa.regex' => 'Nomor WhatsApp diawali 08 atau +62, 9–15 digit. Contoh: 081234567890.',
            'bantuan_telepon.max' => 'Nomor telepon maksimal 20 karakter.',
        ];
    }
}
