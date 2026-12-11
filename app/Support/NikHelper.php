<?php

namespace App\Support;

/**
 * NIK penuh hanya untuk Petugas/Administrator (kebijakan di Fase 3).
 * Portal publik selalu memakai samaran; 4 digit terakhir disimpan
 * plain (nik_terakhir) khusus untuk verifikasi cek status.
 */
class NikHelper
{
    public static function samarkan(string $nik): string
    {
        $panjang = strlen($nik);

        if ($panjang <= 4) {
            return str_repeat('*', $panjang);
        }

        return str_repeat('*', $panjang - 4).substr($nik, -4);
    }

    public static function akhir(string $nik): string
    {
        return substr($nik, -4);
    }

    /**
     * Indeks buta NIK untuk cek ganda tanpa mendekripsi massal.
     *
     * HMAC-SHA256 atas NIK ternormalisasi (hanya digit) dengan kunci yang
     * diturunkan dari APP_KEY. NIK asli tidak bisa dipulihkan dari indeks.
     */
    public static function indeks(string $nik): string
    {
        $digit = preg_replace('/\D/', '', $nik) ?? '';
        $kunci = hash_hmac('sha256', 'sibansos-indeks-nik-v1', (string) config('app.key'));

        return hash_hmac('sha256', $digit, $kunci);
    }
}
