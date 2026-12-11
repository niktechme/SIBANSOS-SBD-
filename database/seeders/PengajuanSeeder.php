<?php

namespace Database\Seeders;

use App\Enums\StatusPengajuan;
use App\Models\BerkasPengajuan;
use App\Models\PenerimaBantuan;
use App\Models\Pengajuan;
use App\Models\Program;
use App\Models\RiwayatStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class PengajuanSeeder extends Seeder
{
    private const KECAMATAN = [
        'Kodi', 'Kodi Bangedo', 'Kodi Balaghar', 'Loura', 'Laura', 'Tana Righu',
        'Wewewa Barat', 'Wewewa Tengah', 'Wewewa Timur', 'Wewewa Selatan', 'Kota Tambolaka',
    ];

    private const DESA = [
        'Waimangura', 'Watukawula', 'Kadahang', 'Kalembu Kaha', 'Waikajawi',
        'Pahola', 'Tana Modu', 'Weepangali', 'Mareda Wuni', 'Lete Wungana',
    ];

    private const NAMA = [
        'Marta Lodok', 'Yohanis Malo', 'Maria Deta', 'Petrus Kaka',
        'Benedikta Bili', 'Agustinus Dedu', 'Kristina Walu', 'Dominikus Rihi',
        'Yuliana Kahi', 'Fransiskus Nibo', 'Magdalena Holo', 'Stefanus Lede',
    ];

    /**
     * NIK tetap per orang (urut sejajar NAMA) agar contoh ganda dan
     * uji cek status konsisten antar seed. 16 digit, 4 terakhir unik.
     */
    private const NIK_ORANG = [
        '5318010101900001', '5318020202850002', '5318030303900003', '5318040404880004',
        '5318050505910005', '5318060606900006', '5318070707890007', '5318080808900008',
        '5318090909890009', '5318101010880010', '5318111111870011', '5318121212860012',
    ];

    private const ALASAN = [
        'PKH' => [
            'Biaya sekolah tiga anak, suami hanya buruh tani musiman.',
            'Anak balita perlu posyandu rutin dan ibu hamil perlu periksa.',
            'Anak pertama masuk SMP, butuh seragam dan buku.',
        ],
        'BPNT' => [
            'Penghasilan tidak menentu, sembako sering kurang di akhir bulan.',
            'Janda dengan dua anak, mengandalkan kebun kecil di belakang rumah.',
            'Suami sakit-sakitan, tidak bisa bekerja berat lagi.',
        ],
        'BLTDD' => [
            'Belum pernah menerima bantuan apa pun, ingin modal bibit jagung.',
            'Rumah berdinding bambu, ingin beternak ayam untuk tambahan.',
            'Petani penggarap, hasil panen habis untuk makan sehari-hari.',
        ],
    ];

    public function run(): void
    {
        $warga = User::role('Masyarakat')->orderBy('id')->get();
        $petugas = User::role('Petugas')->orderBy('id')->first();
        $program = Program::where('is_aktif', true)->orderBy('id')->get();

        $statusUrutan = collect([
            ...array_fill(0, 5, StatusPengajuan::Diajukan),
            ...array_fill(0, 5, StatusPengajuan::DalamVerifikasi),
            ...array_fill(0, 3, StatusPengajuan::PerluPerbaikan),
            ...array_fill(0, 4, StatusPengajuan::Disetujui),
            ...array_fill(0, 3, StatusPengajuan::Ditolak),
        ])->shuffle()->values()->all();

        // Kristina Walu ($i=6 dan $i=18, keduanya PKH, NIK sama) dijadikan
        // contoh "ditolak lalu diajukan ulang": 00003 ditolak, 00007 aktif.
        $statusUrutan[6] = StatusPengajuan::Ditolak;

        if ($statusUrutan[18] === StatusPengajuan::Ditolak) {
            $statusUrutan[18] = StatusPengajuan::Diajukan;
        }

        foreach ($statusUrutan as $i => $status) {
            $pemohon = $warga[$i % $warga->count()];
            $prog = $program[$i % $program->count()];
            $desa = self::DESA[$i % count(self::DESA)];
            // Sebagian antrean segar (1–6 hari, belum lewat SLA 7 hari),
            // sebagian antrean lama (8–45 hari) untuk demo penanda SLA.
            $masuk = now()->subDays($i % 2 === 0
                ? fake()->numberBetween(1, 6)
                : fake()->numberBetween(8, 45));
            $nikOrang = self::NIK_ORANG[$i % count(self::NIK_ORANG)];

            /** @var Pengajuan $pengajuan */
            $pengajuan = Pengajuan::factory()->create([
                'user_id' => $pemohon->id,
                'program_id' => $prog->id,
                'nama_lengkap' => self::NAMA[$i % count(self::NAMA)],
                'nik' => $nikOrang,
                'nik_terakhir' => substr($nikOrang, -4),
                'tempat_lahir' => $i % 2 === 0 ? 'Tambolaka' : 'Waitabula',
                'alamat' => 'Rt 00'.(($i % 5) + 1).'/Rw 002, Desa '.$desa,
                'desa' => 'Desa '.$desa,
                'kecamatan' => self::KECAMATAN[$i % count(self::KECAMATAN)],
                'alasan' => self::ALASAN[$prog->kode][$i % 3],
                'status' => $status,
                'created_at' => $masuk,
                'updated_at' => $masuk,
            ]);

            $this->riwayat($pengajuan, $pemohon, $petugas, $status);
            $this->berkas($pengajuan);

            if ($status === StatusPengajuan::Disetujui) {
                PenerimaBantuan::firstOrCreate(
                    ['pengajuan_id' => $pengajuan->id],
                    [
                        'program_id' => $prog->id,
                        'periode' => now()->format('Y'),
                        'ditetapkan_oleh' => $petugas->id,
                        'keterangan' => 'Ditetapkan dari pengajuan '.$pengajuan->nomor,
                    ]
                );
            }
        }
    }

    private function riwayat(Pengajuan $pengajuan, User $pemohon, User $petugas, StatusPengajuan $status): void
    {
        // Entri pertama SELALU: kosong -> diajukan oleh pemohon.
        RiwayatStatus::create([
            'pengajuan_id' => $pengajuan->id,
            'dari_status' => null,
            'ke_status' => StatusPengajuan::Diajukan->value,
            'user_id' => $pemohon->id,
            'catatan' => 'Pengajuan dibuat pemohon.',
            'created_at' => $pengajuan->created_at,
        ]);

        if ($status === StatusPengajuan::Diajukan) {
            return;
        }

        RiwayatStatus::create([
            'pengajuan_id' => $pengajuan->id,
            'dari_status' => StatusPengajuan::Diajukan->value,
            'ke_status' => StatusPengajuan::DalamVerifikasi->value,
            'user_id' => $petugas->id,
            'catatan' => 'Berkas diterima, mulai diverifikasi.',
            'created_at' => $pengajuan->created_at->copy()->addDay(),
        ]);

        if ($status === StatusPengajuan::DalamVerifikasi) {
            return;
        }

        $catatanAkhir = match ($status) {
            StatusPengajuan::PerluPerbaikan => 'Foto rumah kurang jelas, mohon unggah ulang yang lebih terang.',
            StatusPengajuan::Disetujui => 'Memenuhi seluruh persyaratan sesuai hasil verifikasi lapangan.',
            StatusPengajuan::Ditolak => 'Sudah menerima bantuan sejenis pada periode berjalan.',
            default => null,
        };

        RiwayatStatus::create([
            'pengajuan_id' => $pengajuan->id,
            'dari_status' => StatusPengajuan::DalamVerifikasi->value,
            'ke_status' => $status->value,
            'user_id' => $petugas->id,
            'catatan' => $catatanAkhir,
            // Keputusan bervariasi 1–9 hari setelah masuk (selalu setelahnya).
            'created_at' => $pengajuan->created_at->copy()->addDays(fake()->numberBetween(1, 9))->addHours(fake()->numberBetween(1, 8)),
        ]);
    }

    private function berkas(Pengajuan $pengajuan): void
    {
        $baris = $pengajuan->program->syaratBerkas;

        if ($baris->isEmpty()) {
            return;
        }

        foreach ($baris as $dok) {
            $path = $pengajuan->id.'/syarat-'.$dok->id.'.pdf';
            $isi = $this->pdfContoh('Berkas '.$dok->nama.' — '.$pengajuan->nomor);
            Storage::disk('berkas')->put($path, $isi);

            BerkasPengajuan::create([
                'pengajuan_id' => $pengajuan->id,
                'jenis' => $dok->nama,
                'nama_file' => $dok->nama.'-'.$pengajuan->nomor.'.pdf',
                'path' => $path,
                'mime' => 'application/pdf',
                'ukuran_byte' => strlen($isi),
            ]);
        }
    }

    private function pdfContoh(string $teks): string
    {
        $teks = substr(preg_replace('/[^A-Za-z0-9 ._-]/', '', $teks) ?? 'contoh', 0, 60);
        $stream = "BT /F1 12 Tf 50 150 Td ({$teks}) Tj ET";

        return "%PDF-1.4\n"
            ."1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n"
            ."2 0 obj<</Type/Pages/Kids[3 0 R]/Count 1>>endobj\n"
            ."3 0 obj<</Type/Page/Parent 2 0 R/MediaBox[0 0 200 200]/Contents 4 0 R>>endobj\n"
            .'4 0 obj<</Length '.strlen($stream).'>>stream'."\n{$stream}\nendstream endobj\n"
            .'trailer<</Root 1 0 R>>';
    }
}
