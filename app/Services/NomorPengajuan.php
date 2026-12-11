<?php

namespace App\Services;

use App\Models\Pengajuan;
use Illuminate\Support\Facades\DB;

/**
 * Nomor pengajuan format BS-{TAHUN}-{KODE_PROGRAM}-{URUT 5 digit}.
 * Urutan reset per program per tahun (bagian dari prefix). Dibuat dalam
 * transaksi dengan penguncian baris (MySQL: FOR UPDATE; SQLite: no-op)
 * dan kolom `nomor` unik sebagai jaring pengaman + percobaan ulang.
 */
class NomorPengajuan
{
    public static function tetapkan(Pengajuan $pengajuan): void
    {
        $pengajuan->loadMissing('program');

        retry(5, function () use ($pengajuan): void {
            DB::transaction(function () use ($pengajuan): void {
                $prefix = sprintf('BS-%s-%s-', now()->format('Y'), $pengajuan->program->kode);
                $maks = Pengajuan::where('nomor', 'like', $prefix.'%')->lockForUpdate()->max('nomor');
                $urut = $maks === null ? 1 : ((int) substr($maks, -5)) + 1;
                $pengajuan->nomor = $prefix.str_pad((string) $urut, 5, '0', STR_PAD_LEFT);
                $pengajuan->save();
            });
        }, 0);
    }
}
