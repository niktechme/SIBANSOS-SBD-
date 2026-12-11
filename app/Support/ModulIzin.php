<?php

namespace App\Support;

use Illuminate\Support\Collection;

/**
 * Label izin berbahasa Indonesia, dikelompokkan per modul.
 */
class ModulIzin
{
    public const MODUL = [
        'program' => 'Program Bantuan',
        'informasi' => 'Informasi Layanan',
        'pengajuan' => 'Pengajuan',
        'penerima' => 'Penerima Bantuan',
        'laporan' => 'Laporan',
        'pengguna' => 'Pengguna',
        'peran' => 'Peran & Hak Akses',
        'log' => 'Log Aktivitas',
        'pengaturan' => 'Pengaturan',
    ];

    public const AKSI = [
        'kelola' => 'Kelola',
        'verifikasi' => 'Verifikasi',
        'lihat' => 'Lihat',
    ];

    public static function label(string $nama): string
    {
        [$modul, $aksi] = explode('.', $nama) + [null, null];

        return (self::AKSI[$aksi] ?? $aksi).' '.strtolower(self::MODUL[$modul] ?? $modul ?? $nama);
    }

    /**
     * @param  Collection<int, string>  $namaIzin
     * @return array<string, array<int, string>> modul => [nama izin...]
     */
    public static function kelompok(Collection $namaIzin): array
    {
        $hasil = [];

        foreach ($namaIzin as $nama) {
            $modul = explode('.', $nama)[0];
            $hasil[self::MODUL[$modul] ?? $modul][] = $nama;
        }

        return $hasil;
    }
}
