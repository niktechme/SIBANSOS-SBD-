<?php

namespace App\Services;

use App\Enums\StatusPengajuan;
use App\Models\Pengajuan;
use App\Models\Program;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Pencegahan pengajuan ganda berbasis blind index NIK.
 *
 * "Aktif" = diajukan, dalam_verifikasi, perlu_perbaikan, disetujui.
 * Ditolak tidak memblokir. Satu NIK boleh satu pengajuan aktif per
 * program per periode; program sekelompok_bantuan saling meniadakan
 * pada periode yang tumpang tindih. Berlaku lintas akun (kunci = NIK).
 */
class CegahGanda
{
    /**
     * Cari pengajuan aktif yang bentrok untuk program + NIK hash.
     * Dengan $kunci=true, baris dikunci (lockForUpdate) untuk dipakai
     * di dalam transaksi simpan sehingga kirim bersamaan tidak lolos.
     */
    public static function bentrok(Program $program, string $nikHash, bool $kunci = false): ?Pengajuan
    {
        $query = Pengajuan::with('program')
            ->where('nik_hash', $nikHash)
            ->whereIn('status', StatusPengajuan::nilaiAktif())
            ->whereIn('program_id', self::cakupanProgram($program))
            ->whereHas('program', function (Builder $q) use ($program): void {
                self::batasTumpangTindih($q, $program->tanggal_mulai, $program->tanggal_selesai);
            })
            ->latest('id');

        if ($kunci) {
            $query->lockForUpdate();
        }

        return $query->first();
    }

    /**
     * Pengajuan aktif lain yang kemungkinan ganda dengan satu pengajuan
     * (untuk penanda panel). Hanya informatif; keputusan di petugas.
     *
     * @return Collection<int, Pengajuan>
     */
    public static function terkait(Pengajuan $pengajuan): Collection
    {
        $pengajuan->loadMissing('program');

        if ($pengajuan->nik_hash === null) {
            return collect();
        }

        return Pengajuan::with('program')
            ->where('nik_hash', $pengajuan->nik_hash)
            ->where('id', '!=', $pengajuan->id)
            ->whereIn('status', StatusPengajuan::nilaiAktif())
            ->whereIn('program_id', self::cakupanProgram($pengajuan->program))
            ->latest('id')
            ->get()
            ->filter(fn (Pengajuan $lain): bool => self::tumpangTindih(
                $pengajuan->program->tanggal_mulai, $pengajuan->program->tanggal_selesai,
                $lain->program->tanggal_mulai, $lain->program->tanggal_selesai
            ))
            ->values();
    }

    /**
     * Peta id pengajuan => ringkasan ganda untuk satu halaman daftar.
     * Dua kueri untuk seluruh halaman (tanpa N+1).
     *
     * @param  Collection<int, Pengajuan>  $pengajuans
     * @return array<int, array{jenis: string, jumlah: int}>
     */
    public static function petaUntuk(Collection $pengajuans): array
    {
        $pengajuans->loadMissing('program');

        $hashes = $pengajuans->map(fn (Pengajuan $p): ?string => $p->nik_hash)->filter()->unique()->values();

        if ($hashes->isEmpty()) {
            return [];
        }

        $kandidat = Pengajuan::with('program')
            ->whereIn('nik_hash', $hashes)
            ->whereIn('status', StatusPengajuan::nilaiAktif())
            ->whereNotIn('id', $pengajuans->modelKeys())
            ->get()
            ->groupBy('nik_hash');

        $peta = [];

        foreach ($pengajuans as $pengajuan) {
            if ($pengajuan->nik_hash === null || ! isset($kandidat[$pengajuan->nik_hash])) {
                continue;
            }

            // Program sama selalu satu periode dengan dirinya; program
            // sekelompok dicek tumpang tindih periodenya.
            $cocok = $kandidat[$pengajuan->nik_hash]->filter(
                fn (Pengajuan $lain): bool => $lain->program_id === $pengajuan->program_id
                    || ($pengajuan->program->kelompok_bantuan !== null
                        && $lain->program->kelompok_bantuan === $pengajuan->program->kelompok_bantuan
                        && self::tumpangTindih(
                            $pengajuan->program->tanggal_mulai, $pengajuan->program->tanggal_selesai,
                            $lain->program->tanggal_mulai, $lain->program->tanggal_selesai
                        ))
            );

            if ($cocok->isNotEmpty()) {
                $peta[$pengajuan->id] = [
                    'jenis' => $cocok->contains(fn (Pengajuan $lain): bool => $lain->program_id === $pengajuan->program_id) ? 'sama' : 'kelompok',
                    'jumlah' => $cocok->count(),
                ];
            }
        }

        return $peta;
    }

    /**
     * @return array<int, int>
     */
    private static function cakupanProgram(Program $program): array
    {
        $ids = [$program->id];

        if ($program->kelompok_bantuan !== null && $program->kelompok_bantuan !== '') {
            $ids = array_merge($ids, Program::where('kelompok_bantuan', $program->kelompok_bantuan)
                ->where('id', '!=', $program->id)
                ->pluck('id')
                ->all());
        }

        return $ids;
    }

    private static function batasTumpangTindih(Builder $query, mixed $mulai, mixed $selesai): void
    {
        // Query relasi programs: bandingkan sebagai tanggal Y-m-d
        // (cast model memberi Carbon yang bila di-string-kan membawa jam).
        $m = self::ymd($mulai);
        $s = self::ymd($selesai);

        // Baris berakhir setelah target mulai (null = tak berbatas).
        if ($m !== null) {
            $query->where(fn (Builder $w) => $w->whereNull('programs.tanggal_selesai')->orWhereDate('programs.tanggal_selesai', '>=', $m));
        }

        // Baris mulai sebelum target selesai.
        if ($s !== null) {
            $query->where(fn (Builder $w) => $w->whereNull('programs.tanggal_mulai')->orWhereDate('programs.tanggal_mulai', '<=', $s));
        }
    }

    private static function ymd(mixed $nilai): ?string
    {
        if ($nilai === null || $nilai === '') {
            return null;
        }

        if ($nilai instanceof \DateTimeInterface) {
            return $nilai->format('Y-m-d');
        }

        return substr((string) $nilai, 0, 10);
    }

    /**
     * Apakah dua rentang periode tumpang tindih (null = tak berbatas).
     */
    public static function tumpangTindih(mixed $m1, mixed $s1, mixed $m2, mixed $s2): bool
    {
        $m1 = self::ymd($m1);
        $s1 = self::ymd($s1);
        $m2 = self::ymd($m2);
        $s2 = self::ymd($s2);

        return ($s1 === null || $m2 === null || $s1 >= $m2)
            && ($m1 === null || $s2 === null || $m1 <= $s2);
    }
}
