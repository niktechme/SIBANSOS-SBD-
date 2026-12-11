<?php

use App\Models\Program;
use App\Models\SyaratBerkas;
use App\Support\NormalisasiTeks;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const KATALOG = [
        'ktp' => ['nama' => 'KTP', 'pola' => '/\bktp\b|kartu tanda penduduk/i', 'jenis' => SyaratBerkas::JENIS_DOKUMEN_ATAU_GAMBAR],
        'kk' => ['nama' => 'Kartu Keluarga', 'pola' => '/\bkk\b|kartu keluarga/i', 'jenis' => SyaratBerkas::JENIS_DOKUMEN_ATAU_GAMBAR],
        'sktm' => ['nama' => 'SKTM', 'pola' => '/\bsktm\b|tidak mampu/i', 'jenis' => SyaratBerkas::JENIS_DOKUMEN_ATAU_GAMBAR],
        'foto_rumah' => ['nama' => 'Foto rumah', 'pola' => '/\bfoto\b/i', 'jenis' => SyaratBerkas::JENIS_GAMBAR_SAJA],
    ];

    public function up(): void
    {
        foreach (Program::withTrashed()->get() as $program) {
            if ($program->syaratBerkas()->exists()) {
                continue;
            }

            $wajibKode = $program->dokumen_wajib ?? [];
            $urutan = 0;
            $ditambah = [];

            // Pecah persyaratan lama: baris dokumen -> syarat_berkas.
            foreach (NormalisasiTeks::baris($program->getAttributes()['persyaratan'] ?? null) as $baris) {
                if (! NormalisasiTeks::menyebutDokumen($baris)) {
                    $this->gabungSyarat($program, $baris);

                    continue;
                }

                foreach (self::KATALOG as $kode => $info) {
                    if (isset($ditambah[$kode]) || preg_match($info['pola'], $baris) !== 1) {
                        continue;
                    }

                    $program->syaratBerkas()->create([
                        'nama' => $info['nama'],
                        'wajib' => in_array($kode, $wajibKode, true),
                        'jenis_berkas' => $info['jenis'],
                        'urutan' => $urutan++,
                    ]);
                    $ditambah[$kode] = true;
                }
            }

            // Lengkapi katalog agar tampilan = kondisi kini (SKTM + foto opsional).
            foreach (['ktp' => true, 'kk' => true, 'sktm' => false, 'foto_rumah' => false] as $kode => $wajibBaku) {
                if (isset($ditambah[$kode])) {
                    continue;
                }

                $program->syaratBerkas()->create([
                    'nama' => self::KATALOG[$kode]['nama'],
                    'wajib' => $wajibBaku,
                    'jenis_berkas' => self::KATALOG[$kode]['jenis'],
                    'urutan' => $urutan++,
                ]);
            }

            // Bersihkan nomor di prosedur + syarat.
            $program->forceFill([
                'prosedur' => NormalisasiTeks::gabung($program->getAttributes()['prosedur'] ?? null),
                'syarat_kelayakan' => NormalisasiTeks::gabung($program->getAttributes()['syarat_kelayakan'] ?? null) ?: null,
            ])->save();
        }
    }

    private function gabungSyarat(Program $program, string $baris): void
    {
        $ada = NormalisasiTeks::baris($program->getAttributes()['syarat_kelayakan'] ?? null);
        $rendah = array_map(mb_strtolower(...), $ada);

        if (! in_array(mb_strtolower($baris), $rendah, true)) {
            $ada[] = $baris;
            $program->forceFill(['syarat_kelayakan' => implode("\n", $ada)])->save();
        }
    }

    public function down(): void
    {
        // Data hasil migrasi tidak dihapus otomatis (aman di-rollback skema saja).
    }
};
