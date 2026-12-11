<?php

use App\Support\Pengaturan;

if (! function_exists('pengaturan')) {
    /**
     * Ambil nilai pengaturan bertipe (lihat App\Support\Pengaturan::get).
     */
    function pengaturan(string $kunci, mixed $default = null): mixed
    {
        return Pengaturan::get($kunci, $default);
    }
}
