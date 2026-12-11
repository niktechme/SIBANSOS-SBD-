<?php

namespace Database\Seeders;

use App\Models\Program;
use App\Models\SyaratBerkas;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    public const BERKAS_BAKU = [
        ['nama' => 'KTP', 'wajib' => true, 'jenis_berkas' => SyaratBerkas::JENIS_DOKUMEN_ATAU_GAMBAR],
        ['nama' => 'Kartu Keluarga', 'wajib' => true, 'jenis_berkas' => SyaratBerkas::JENIS_DOKUMEN_ATAU_GAMBAR],
        ['nama' => 'SKTM', 'wajib' => false, 'jenis_berkas' => SyaratBerkas::JENIS_DOKUMEN_ATAU_GAMBAR],
        ['nama' => 'Foto rumah', 'wajib' => false, 'jenis_berkas' => SyaratBerkas::JENIS_GAMBAR_SAJA],
    ];

    public function run(): void
    {
        // Default kelompok (dikonfirmasi pemilik): BLTDD dan BSL sama-sama
        // bantuan tunai langsung bagi rumah tangga miskin yang belum menerima
        // bantuan lain, sehingga satu NIK tidak boleh memegang keduanya
        // bersamaan. PKH (bersyarat pendidikan/kesehatan) dan BPNT (pangan
        // non-tunai) sasarannya berbeda sehingga boleh diajukan bersamaan.
        $kelompok = ['BLTDD' => 'tunai', 'BSL' => 'tunai'];

        $daftar = [
            [
                'kode' => 'PKH',
                'nama' => 'Program Keluarga Harapan (PKH)',
                'deskripsi' => 'Bantuan sosial bersyarat bagi keluarga miskin dan rentan di Kabupaten Sumba Barat Daya untuk akses pendidikan dan kesehatan.',
                'syarat_kelayakan' => "Warga Kabupaten Sumba Barat Daya.\nMemiliki komponen PKH (ibu hamil, balita, anak sekolah, lansia, atau disabilitas).\nBelum menerima bantuan sejenis pada periode berjalan.",
                'prosedur' => "Isi formulir pengajuan dan unggah berkas.\nPetugas memverifikasi kelengkapan dan kebenaran data.\nPantau status melalui nomor pengajuan.\nPenerima ditetapkan setelah pengajuan disetujui.",
                'is_aktif' => true,
            ],
            [
                'kode' => 'BPNT',
                'nama' => 'Bantuan Pangan Non Tunai (BPNT)',
                'deskripsi' => 'Bantuan pangan bagi keluarga penerima manfaat untuk memenuhi kebutuhan pokok sehari-hari.',
                'syarat_kelayakan' => "Warga Kabupaten Sumba Barat Daya.\nTermasuk keluarga berpenghasilan rendah.\nBelum menerima bantuan sejenis pada periode berjalan.",
                'prosedur' => "Ajukan permohonan beserta berkas.\nVerifikasi oleh petugas Dinas Sosial.\nKeputusan diumumkan melalui status pengajuan.",
                'is_aktif' => true,
            ],
            [
                'kode' => 'BLTDD',
                'nama' => 'Bantuan Langsung Tunai Dana Desa (BLT-DD)',
                'deskripsi' => 'Bantuan langsung tunai yang bersumber dari dana desa bagi keluarga miskin yang belum menerima bantuan lain.',
                'syarat_kelayakan' => "Berdomisili di desa pengusul.\nBelum menerima PKH, BPNT, atau bantuan sejenis.\nKehilangan mata pencaharian atau berpendapatan sangat rendah.",
                'prosedur' => "Lengkapi formulir dan berkas persyaratan.\nMusyawarah dan verifikasi tingkat desa/kecamatan.\nPenetapan penerima oleh Dinas Sosial.",
                'is_aktif' => true,
            ],
            [
                'kode' => 'BSL',
                'nama' => 'Bantuan Sosial Lanjut Usia (BSL)',
                'deskripsi' => 'Bantuan bagi warga lanjut usia kurang mampu. Periode pendaftaran 2026 sudah ditutup.',
                'syarat_kelayakan' => "Berusia 60 tahun ke atas.\nWarga Kabupaten Sumba Barat Daya.\nBelum menerima bantuan sejenis pada periode berjalan.",
                'prosedur' => "Pengajuan melalui formulir.\nVerifikasi lapangan oleh petugas.\nPenetapan dan pengumuman penerima.",
                'is_aktif' => false,
            ],
        ];

        foreach ($daftar as $data) {
            $program = Program::firstOrCreate(
                ['kode' => $data['kode']],
                $data + [
                    'tanggal_mulai' => now()->startOfYear()->toDateString(),
                    'tanggal_selesai' => now()->endOfYear()->toDateString(),
                    'kelompok_bantuan' => $kelompok[$data['kode']] ?? null,
                    'dokumen_wajib' => $data['kode'] === 'BLTDD' ? ['ktp', 'kk', 'sktm'] : ['ktp', 'kk'],
                ]
            );

            if ($program->syaratBerkas()->exists()) {
                continue;
            }

            $urutan = 0;
            foreach (self::BERKAS_BAKU as $baku) {
                $wajib = $baku['wajib'] || ($data['kode'] === 'BLTDD' && $baku['nama'] === 'SKTM');
                $program->syaratBerkas()->create(array_merge($baku, ['wajib' => $wajib, 'urutan' => $urutan++]));
            }
        }
    }
}
