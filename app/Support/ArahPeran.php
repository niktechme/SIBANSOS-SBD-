<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Session\Store;

/**
 * Pengalihan beranda sesuai peran setelah masuk/daftar.
 */
class ArahPeran
{
    public static function staf(User $user): bool
    {
        return $user->hasAnyRole(['Administrator', 'Petugas']);
    }

    public static function dasbor(User $user): string
    {
        if (self::staf($user)) {
            return '/panel';
        }

        return '/';
    }

    /**
     * Intended hanya dipakai bila sejalur peran (staf <-> /panel) dan
     * satu host; selain itu dasbor peran. Menutup intended basi lintas
     * peran sekaligus open-redirect via perujuk luar.
     */
    public static function bolehDituju(User $user, string $url, string $host): bool
    {
        $bagian = parse_url($url);

        if (! is_array($bagian)) {
            return false;
        }

        if (isset($bagian['host']) && strtolower($bagian['host']) !== strtolower($host)) {
            return false;
        }

        $kePanel = str_starts_with($bagian['path'] ?? '/', '/panel');

        return self::staf($user) === $kePanel;
    }

    public static function bersihkanBasi(Store $sesi, User $user, string $host): void
    {
        $dituju = $sesi->get('url.intended');

        if (is_string($dituju) && ! self::bolehDituju($user, $dituju, $host)) {
            $sesi->forget('url.intended');
        }
    }
}
