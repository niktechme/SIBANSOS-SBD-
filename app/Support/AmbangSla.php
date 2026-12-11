<?php

namespace App\Support;

/**
 * Batas SLA antrean verifikasi (hari). Pengajuan yang menunggu lebih
 * lama dari ini ditandai "melewati SLA" di dashboard dan daftar.
 */
class AmbangSla
{
    public const HARI = 7;

    /**
     * Batas peringatan (hari). Sumber: pengaturan sla.peringatan_hari,
     * config/sibansos.php hanya sebagai default.
     */
    public static function peringatan(): int
    {
        return max(0, (int) pengaturan('sla.peringatan_hari', config('sibansos.sla_peringatan_hari', 3)));
    }

    /**
     * Batas terlambat (hari). Sumber: pengaturan sla.terlambat_hari,
     * config/sibansos.php hanya sebagai default.
     */
    public static function terlambat(): int
    {
        return max(1, (int) pengaturan('sla.terlambat_hari', config('sibansos.sla_terlambat_hari', self::HARI)));
    }
}
