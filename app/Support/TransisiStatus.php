<?php

namespace App\Support;

use App\Enums\StatusPengajuan;

/**
 * Alur status yang sah. Status akhir (disetujui, ditolak) tidak bisa berubah.
 *
 * @return array<int, StatusPengajuan>
 */
class TransisiStatus
{
    public static function dari(StatusPengajuan $status): array
    {
        return match ($status) {
            StatusPengajuan::Diajukan => [StatusPengajuan::DalamVerifikasi, StatusPengajuan::Ditolak],
            StatusPengajuan::DalamVerifikasi => [StatusPengajuan::PerluPerbaikan, StatusPengajuan::Ditolak, StatusPengajuan::Disetujui],
            StatusPengajuan::PerluPerbaikan => [StatusPengajuan::DalamVerifikasi, StatusPengajuan::Ditolak],
            StatusPengajuan::Ditolak, StatusPengajuan::Disetujui => [],
        };
    }
}
