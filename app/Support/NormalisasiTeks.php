<?php

namespace App\Support;

/**
 * Normalisasi teks daftar (syarat, prosedur): satu per baris, tanpa nomor.
 */
class NormalisasiTeks
{
    public static function bersihkanNomor(string $baris): string
    {
        return trim((string) preg_replace('/^\d+[.)]\s*/', '', $baris));
    }

    /** @return array<int, string> */
    public static function baris(?string $teks): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $teks))
            ->map(fn (string $b): string => self::bersihkanNomor($b))
            ->filter()
            ->values()
            ->all();
    }

    public static function gabung(?string $teks): string
    {
        return implode("\n", self::baris($teks));
    }

    public static function menyebutDokumen(string $baris): bool
    {
        return (bool) preg_match('/\b(ktp|kk|sktm|foto|scan|surat|kartu)\b/i', $baris);
    }
}
