<?php

namespace App\Enums;

/**
 * Status pengajuan. Setiap perubahan dicatat di riwayat_statuses.
 */
enum StatusPengajuan: string
{
    case Diajukan = 'diajukan';
    case PerluPerbaikan = 'perlu_perbaikan';
    case DalamVerifikasi = 'dalam_verifikasi';
    case Ditolak = 'ditolak';
    case Disetujui = 'disetujui';

    public function label(): string
    {
        return match ($this) {
            self::Diajukan => 'Diajukan',
            self::PerluPerbaikan => 'Perlu Perbaikan',
            self::DalamVerifikasi => 'Dalam Verifikasi',
            self::Ditolak => 'Ditolak',
            self::Disetujui => 'Disetujui',
        };
    }

    /** @return array<int, string> */
    public static function nilai(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Status yang dianggap "aktif" (memblokir pengajuan ganda).
     * Ditolak tidak termasuk: boleh mengajukan ulang.
     *
     * @return array<int, self>
     */
    public static function aktif(): array
    {
        return [self::Diajukan, self::DalamVerifikasi, self::PerluPerbaikan, self::Disetujui];
    }

    /** @return array<int, string> */
    public static function nilaiAktif(): array
    {
        return array_map(fn (self $s): string => $s->value, self::aktif());
    }
}
