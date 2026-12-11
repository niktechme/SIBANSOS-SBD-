<?php

namespace App\Support;

/**
 * Ukuran berkas berbahasa Indonesia untuk daftar berkas.
 */
class UkuranBerkas
{
    public static function format(?int $byte): string
    {
        if ($byte === null) {
            return '—';
        }

        if ($byte < 1024) {
            return $byte.' B';
        }

        if ($byte < 1048576) {
            return round($byte / 1024).' KB';
        }

        return number_format($byte / 1048576, 1, ',', '.').' MB';
    }
}
