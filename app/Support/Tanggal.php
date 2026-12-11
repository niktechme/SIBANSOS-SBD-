<?php

namespace App\Support;

use Carbon\Carbon;
use Carbon\CarbonInterface;

/**
 * Format tanggal Bahasa Indonesia terpusat. Jangan format manual per view.
 * Mengandalkan locale Carbon `id` (diatur di AppServiceProvider).
 */
class Tanggal
{
    public static function tgl(CarbonInterface|string|null $tanggal): string
    {
        if ($tanggal === null || $tanggal === '') {
            return '—';
        }

        return $tanggal instanceof CarbonInterface
            ? $tanggal->translatedFormat('j M Y')
            : Carbon::parse($tanggal)->translatedFormat('j M Y');
    }

    public static function tglJam(CarbonInterface|string|null $tanggal): string
    {
        if ($tanggal === null || $tanggal === '') {
            return '—';
        }

        $karbon = $tanggal instanceof CarbonInterface ? $tanggal : Carbon::parse($tanggal);

        return $karbon->translatedFormat('j M Y H:i');
    }

    public static function rentang(CarbonInterface|string|null $mulai, CarbonInterface|string|null $selesai): string
    {
        if ($mulai === null && $selesai === null) {
            return '—';
        }

        return self::tgl($mulai).' – '.self::tgl($selesai);
    }
}
