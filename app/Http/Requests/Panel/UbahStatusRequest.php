<?php

namespace App\Http\Requests\Panel;

use App\Enums\StatusPengajuan;
use App\Models\Pengajuan;
use App\Support\TransisiStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UbahStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        if (! $this->user()->can('pengajuan.verifikasi')) {
            return false;
        }

        /** @var Pengajuan $pengajuan */
        $pengajuan = $this->route('pengajuan');

        // Status final hanya boleh dibuka kembali oleh Administrator.
        if (in_array($pengajuan->status, [StatusPengajuan::Ditolak, StatusPengajuan::Disetujui], true)) {
            return $this->user()->hasRole('Administrator');
        }

        return true;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        /** @var Pengajuan $pengajuan */
        $pengajuan = $this->route('pengajuan');

        if (in_array($pengajuan->status, [StatusPengajuan::Ditolak, StatusPengajuan::Disetujui], true)) {
            $boleh = [StatusPengajuan::DalamVerifikasi->value];
        } else {
            $boleh = array_map(fn (StatusPengajuan $s): string => $s->value, TransisiStatus::dari($pengajuan->status));
        }

        $dariFinal = in_array($pengajuan->status, [StatusPengajuan::Ditolak, StatusPengajuan::Disetujui], true);

        return [
            'ke_status' => ['required', Rule::in($boleh)],
            'catatan' => ['nullable', 'string', 'max:1000', Rule::requiredIf(fn (): bool => $dariFinal || in_array($this->string('ke_status')->toString(), ['perlu_perbaikan', 'ditolak'], true))],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'ke_status.in' => 'Perubahan status ini tidak diizinkan dari status saat ini.',
            'catatan.required' => 'Tulis catatan: wajib saat meminta perbaikan, menolak, atau membuka kembali.',
        ];
    }
}
