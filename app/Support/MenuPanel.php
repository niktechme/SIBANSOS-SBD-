<?php

namespace App\Support;

use App\Enums\StatusPengajuan;
use App\Models\Pengajuan;
use App\Models\User;

/**
 * Struktur menu sidebar panel di satu tempat.
 *
 * Kelompok + item disaring izin di sini (cermin middleware route);
 * judul kelompok disembunyikan bila semua anaknya tak berizin.
 */
class MenuPanel
{
    /**
     * @var array<int, array{grup: ?string, kunci: string, label: string, href: string, ikon: string, izin: ?string, lencana: bool}>
     */
    public const STRUKTUR = [
        ['grup' => null, 'kunci' => 'dashboard', 'label' => 'Dashboard', 'href' => '/panel', 'ikon' => 'M3 3h7v7H3zM14 3h7v4h-7zM14 10h7v11h-7zM3 13h7v8H3z', 'izin' => null, 'lencana' => false],
        ['grup' => 'PELAYANAN', 'kunci' => 'pengajuan', 'label' => 'Pengajuan', 'href' => '/panel/pengajuan', 'ikon' => 'M6 2h9l5 5v15H6zM14 2v6h6M9 13h7M9 17h7', 'izin' => 'pengajuan.kelola', 'lencana' => true],
        ['grup' => 'PELAYANAN', 'kunci' => 'penerima', 'label' => 'Penerima', 'href' => '/panel/penerima', 'ikon' => 'M8 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM2 21c0-3.3 2.7-6 6-6s6 2.7 6 6M16 8a3 3 0 1 0 0-6M17 14c2.8.5 5 2.9 5 6', 'izin' => 'penerima.kelola', 'lencana' => false],
        ['grup' => 'PELAYANAN', 'kunci' => 'program', 'label' => 'Program', 'href' => '/panel/program', 'ikon' => 'M3 7 12 3l9 4-9 4-9-4ZM3 12l9 4 9-4M3 17l9 4 9-4', 'izin' => 'program.kelola', 'lencana' => false],
        ['grup' => 'PELAYANAN', 'kunci' => 'informasi', 'label' => 'Informasi', 'href' => '/panel/informasi', 'ikon' => 'M4 5h16v14H4zM4 9h16M8 5V3M16 5V3M8 13h3', 'izin' => 'informasi.kelola', 'lencana' => false],
        ['grup' => 'LAPORAN DAN AUDIT', 'kunci' => 'laporan', 'label' => 'Laporan', 'href' => '/panel/laporan', 'ikon' => 'M3 21h18M6 21v-7M11 21V8M16 21v-11M21 21V4', 'izin' => 'laporan.lihat', 'lencana' => false],
        ['grup' => 'LAPORAN DAN AUDIT', 'kunci' => 'log', 'label' => 'Log Aktivitas', 'href' => '/panel/log', 'ikon' => 'M4 6h16M4 12h16M4 18h10', 'izin' => 'log.lihat', 'lencana' => false],
        ['grup' => 'ADMINISTRASI', 'kunci' => 'pengguna', 'label' => 'Pengguna', 'href' => '/panel/pengguna', 'ikon' => 'M12 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7ZM5 20c0-3.9 3.1-7 7-7s7 3.1 7 7', 'izin' => 'pengguna.kelola', 'lencana' => false],
        ['grup' => 'ADMINISTRASI', 'kunci' => 'peran', 'label' => 'Peran', 'href' => '/panel/peran', 'ikon' => 'M7.5 15.5m-4 0a4 4 0 1 0 8 0a4 4 0 1 0-8 0M10.8 12.2 20 3m-4 4.5 2.5 2.5M13.5 9.5l2 2', 'izin' => 'peran.kelola', 'lencana' => false],
        ['grup' => 'ADMINISTRASI', 'kunci' => 'pengaturan', 'label' => 'Pengaturan', 'href' => '/panel/pengaturan', 'ikon' => 'M4 8h3M17 8h3M4 16h3M17 16h3M7 8a2 2 0 1 0 0 .01M17 16a2 2 0 1 0 0 .01M7 16a2 2 0 1 0 0 .01M17 8a2 2 0 1 0 0 .01', 'izin' => 'pengaturan.kelola', 'lencana' => false],
    ];

    /**
     * @return array<int, array{judul: ?string, item: array<int, array{kunci: string, label: string, href: string, ikon: string, lencana: int}>}>
     */
    public static function untuk(?User $user): array
    {
        $ditindak = null;
        $kelompok = [];

        foreach (self::STRUKTUR as $baris) {
            if ($baris['izin'] !== null && ! ($user?->can($baris['izin']) ?? false)) {
                continue;
            }

            $lencana = 0;

            if ($baris['lencana']) {
                $ditindak ??= Pengajuan::whereIn('status', [
                    StatusPengajuan::Diajukan,
                    StatusPengajuan::DalamVerifikasi,
                    StatusPengajuan::PerluPerbaikan,
                ])->count();
                $lencana = $ditindak;
            }

            $terakhir = array_key_last($kelompok);

            if ($terakhir === null || $kelompok[$terakhir]['judul'] !== $baris['grup']) {
                $kelompok[] = ['judul' => $baris['grup'], 'item' => []];
                $terakhir = array_key_last($kelompok);
            }

            $kelompok[$terakhir]['item'][] = [
                'kunci' => $baris['kunci'],
                'label' => $baris['label'],
                'href' => $baris['href'],
                'ikon' => $baris['ikon'],
                'lencana' => $lencana,
            ];
        }

        return $kelompok;
    }
}
