<?php

namespace App\Support;

use App\Models\Pengaturan as ModelPengaturan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * Katalog + akses nilai pengaturan.
 *
 * Nilai dibaca dari cache selamanya (dibersihkan tiap simpan) agar
 * pemanggilan di layout tidak menambah kueri berulang.
 */
class Pengaturan
{
    public const CACHE = 'sibansos.pengaturan.v1';

    /**
     * Logo bawaan (lambang kabupaten) bila admin belum mengunggah logo.
     * Berkas ada di public/ agar bisa dipakai <img> maupun kop PDF.
     */
    public const LOGO_BAWAAN = 'Lambang_Kabupaten_Sumba_Barat_Daya.jpg';

    /** @var array<string, string> tab => label */
    public const TAB = [
        'identitas' => 'Identitas Instansi',
        'penandatangan' => 'Penandatangan Laporan',
        'aturan' => 'Aturan Layanan',
        'kontak' => 'Kontak Bantuan',
        'layanan' => 'Layanan',
    ];

    /** @var array<string, string> kunci => nama input form */
    public const INPUT = [
        'app.nama' => 'app_nama',
        'instansi.nama' => 'instansi_nama',
        'instansi.alamat' => 'instansi_alamat',
        'instansi.telepon' => 'instansi_telepon',
        'instansi.email' => 'instansi_email',
        'instansi.logo' => 'logo',
        'laporan.penandatangan_nama' => 'ttd_nama',
        'laporan.penandatangan_jabatan' => 'ttd_jabatan',
        'laporan.penandatangan_nip' => 'ttd_nip',
        'sla.peringatan_hari' => 'sla_peringatan',
        'sla.terlambat_hari' => 'sla_terlambat',
        'berkas.maks_mb' => 'berkas_maks_mb',
        'bantuan.whatsapp' => 'bantuan_wa',
        'bantuan.telepon' => 'bantuan_telepon',
        'registrasi.buka' => 'registrasi_buka',
    ];

    /** @var array<string, array<int, string>> tab => daftar kunci */
    public const TAB_KUNCI = [
        'identitas' => ['app.nama', 'instansi.nama', 'instansi.alamat', 'instansi.telepon', 'instansi.email', 'instansi.logo'],
        'penandatangan' => ['laporan.penandatangan_nama', 'laporan.penandatangan_jabatan', 'laporan.penandatangan_nip'],
        'aturan' => ['sla.peringatan_hari', 'sla.terlambat_hari', 'berkas.maks_mb'],
        'kontak' => ['bantuan.whatsapp', 'bantuan.telepon'],
        'layanan' => ['registrasi.buka'],
    ];

    /**
     * Nilai awal: [nilai, tipe, grup]. Dipakai seeder + pengaman simpan.
     *
     * @var array<string, array{0: ?string, 1: string, 2: string}>
     */
    public const BAWAAN = [
        'app.nama' => ['SIBANSOS SBD', 'string', 'identitas'],
        'instansi.nama' => ['Dinas Sosial Kabupaten Sumba Barat Daya', 'string', 'identitas'],
        'instansi.alamat' => ['Tambolaka, Kabupaten Sumba Barat Daya, Nusa Tenggara Timur', 'teks', 'identitas'],
        'instansi.telepon' => [null, 'string', 'identitas'],
        'instansi.email' => [null, 'string', 'identitas'],
        'instansi.logo' => [null, 'gambar', 'identitas'],
        'laporan.penandatangan_nama' => [null, 'string', 'penandatangan'],
        'laporan.penandatangan_jabatan' => [null, 'string', 'penandatangan'],
        'laporan.penandatangan_nip' => [null, 'string', 'penandatangan'],
        'sla.peringatan_hari' => ['3', 'integer', 'aturan'],
        'sla.terlambat_hari' => ['7', 'integer', 'aturan'],
        'berkas.maks_mb' => ['2', 'integer', 'aturan'],
        'bantuan.whatsapp' => [null, 'string', 'kontak'],
        'bantuan.telepon' => [null, 'string', 'kontak'],
        'registrasi.buka' => ['1', 'boolean', 'layanan'],
    ];

    /**
     * @return array<string, array{nilai: ?string, tipe: string}>
     */
    public static function semua(): array
    {
        return Cache::rememberForever(self::CACHE, function (): array {
            return ModelPengaturan::query()
                ->get(['kunci', 'nilai', 'tipe'])
                ->mapWithKeys(fn (ModelPengaturan $p): array => [$p->kunci => ['nilai' => $p->nilai, 'tipe' => $p->tipe]])
                ->all();
        });
    }

    public static function mentah(string $kunci): ?string
    {
        return self::semua()[$kunci]['nilai'] ?? null;
    }

    public static function get(string $kunci, mixed $default = null): mixed
    {
        $baris = self::semua()[$kunci] ?? null;

        if ($baris === null || $baris['nilai'] === null) {
            return $default;
        }

        return match ($baris['tipe']) {
            'integer' => (int) $baris['nilai'],
            'boolean' => in_array($baris['nilai'], ['1', 'true', 'ya'], true),
            default => (string) $baris['nilai'],
        };
    }

    public static function set(string $kunci, ?string $nilai): void
    {
        $bawaan = self::BAWAAN[$kunci] ?? [null, 'string', 'umum'];

        ModelPengaturan::updateOrCreate(
            ['kunci' => $kunci],
            ['nilai' => $nilai, 'tipe' => $bawaan[1], 'grup' => $bawaan[2]]
        );
        self::flush();
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE);
    }

    public static function registrasiBuka(): bool
    {
        return (bool) self::get('registrasi.buka', true);
    }

    /**
     * URL unduh logo unggahan, atau null bila memakai logo bawaan.
     */
    public static function logoUrl(): ?string
    {
        $path = self::mentah('instansi.logo');

        if ($path === null || $path === '' || ! Storage::disk('public')->exists($path)) {
            return null;
        }

        return Storage::disk('public')->url($path);
    }

    /**
     * Path lokal logo untuk kop PDF: unggahan bila ada, lambang bawaan
     * bila tidak, null bila keduanya tak tersedia.
     */
    public static function logoPdf(): ?string
    {
        $unggah = self::mentah('instansi.logo');

        if ($unggah !== null && $unggah !== '') {
            $path = Storage::disk('public')->path($unggah);

            if (is_file($path)) {
                return $path;
            }
        }

        $bawaan = public_path(self::LOGO_BAWAAN);

        return is_file($bawaan) ? $bawaan : null;
    }

    /**
     * Tautan wa.me nomor bantuan, atau null bila belum diisi.
     */
    public static function wa(): ?string
    {
        $nomor = (string) (self::get('bantuan.whatsapp', '') ?? '');
        $digit = preg_replace('/\D/', '', $nomor) ?? '';

        if ($digit === '') {
            return null;
        }

        if (str_starts_with($digit, '0')) {
            $digit = '62'.substr($digit, 1);
        }

        return 'https://wa.me/'.$digit;
    }
}
