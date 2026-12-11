<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * Kontrak query string tabel panel (server-side, dipakai semua modul):
 * ?cari=teks &sortir=kolom &arah=asc|desc &per_halaman=10|25|50
 * Filter spesifik modul (mis. ?status=) ditambahkan controller masing-masing.
 */
trait InteraksiTabel
{
    /**
     * @param  array<int, string>  $kolomCari  Kolom LIKE untuk ?cari=
     * @param  array<int, string>  $kolomSortir  Kolom yang boleh diurut (?sortir=, whitelist)
     */
    protected function queryTabel(Request $r, Builder $q, array $kolomCari = [], array $kolomSortir = [], ?string $sortirBawaan = null): Builder
    {
        if ($r->filled('cari') && $kolomCari !== []) {
            $kata = trim((string) $r->query('cari'));
            $q->where(function (Builder $b) use ($kata, $kolomCari): void {
                foreach ($kolomCari as $kolom) {
                    $b->orWhere($kolom, 'like', '%'.$kata.'%');
                }
            });
        }

        $sortir = (string) $r->query('sortir', $sortirBawaan ?? '');
        $arah = strtolower((string) $r->query('arah', 'desc')) === 'asc' ? 'asc' : 'desc';

        if ($sortir !== '' && in_array($sortir, $kolomSortir, true)) {
            $q->orderBy($sortir, $arah);
        } elseif ($sortirBawaan !== null) {
            $q->orderBy($sortirBawaan, 'desc');
        }

        return $q;
    }

    protected function perHalaman(Request $r): int
    {
        $nilai = (int) $r->query('per_halaman', 10);

        return in_array($nilai, [10, 25, 50], true) ? $nilai : 10;
    }
}
