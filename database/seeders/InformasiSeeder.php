<?php

namespace Database\Seeders;

use App\Models\InformasiPelayanan;
use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class InformasiSeeder extends Seeder
{
    public function run(): void
    {
        $petugas = User::where('email', 'petugas1@sibansos.test')->first()
            ?? User::role('Petugas')->first()
            ?? User::firstOrFail();
        $pkh = Program::where('kode', 'PKH')->first();
        $bpnt = Program::where('kode', 'BPNT')->first();
        $bltdd = Program::where('kode', 'BLTDD')->first();

        $daftar = [
            [
                'judul' => 'Pendaftaran PKH periode berjalan dibuka',
                'isi' => "Dinas Sosial Kabupaten Sumba Barat Daya membuka pendaftaran Program Keluarga Harapan untuk periode berjalan.\n\nWarga yang memiliki komponen PKH (ibu hamil, balita, anak sekolah, lansia, atau disabilitas) dapat mengajukan lewat halaman Pengajuan. Pantau status pengajuan memakai nomor pengajuan dan 4 digit terakhir NIK.",
                'jenis' => InformasiPelayanan::JENIS_PENGUMUMAN,
                'program_id' => $pkh?->id,
                'tayang' => now()->subDays(10)->toDateString(),
                'berakhir' => now()->addDays(60)->toDateString(),
                'terbit' => true,
            ],
            [
                'judul' => 'Jadwal pelayanan loket Dinas Sosial',
                'isi' => "Loket pelayanan administrasi buka Senin sampai Kamis pukul 08.00–14.00 WITA dan Jumat pukul 08.00–11.00 WITA.\n\nKhusus pengajuan bantuan sosial, warga diimbau mengajukan dari HP agar tidak perlu antre. Berkas yang kurang jelas akan diminta perbaikan lewat status pengajuan.",
                'jenis' => InformasiPelayanan::JENIS_JADWAL_PELAYANAN,
                'program_id' => null,
                'tayang' => now()->subDays(30)->toDateString(),
                'berakhir' => null,
                'terbit' => true,
            ],
            [
                'judul' => 'Jadwal penyaluran BPNT bulan berjalan',
                'isi' => "Penyaluran Bantuan Pangan Non Tunai dilaksanakan bertahap per kecamatan mulai minggu kedua bulan berjalan.\n\nPenerima yang ditetapkan dapat memantau namanya di papan informasi kantor desa masing-masing. Bawa KTP asli saat pengambilan.",
                'jenis' => InformasiPelayanan::JENIS_JADWAL_PENYALURAN,
                'program_id' => $bpnt?->id,
                'tayang' => now()->subDays(5)->toDateString(),
                'berakhir' => now()->addDays(20)->toDateString(),
                'terbit' => true,
            ],
            [
                'judul' => 'Libur layanan memperingati Hari Sumpah Pemuda',
                'isi' => "Sehubungan dengan peringatan Hari Sumpah Pemuda, loket pelayanan tutup selama dua hari.\n\nPengajuan daring tetap dapat dikirim dan akan diverifikasi pada hari kerja berikutnya.",
                'jenis' => InformasiPelayanan::JENIS_LIBUR,
                'program_id' => null,
                'tayang' => now()->subDays(40)->toDateString(),
                'berakhir' => now()->subDays(5)->toDateString(),
                'terbit' => true,
            ],
            [
                'judul' => 'Panduan mengajukan bantuan dari HP',
                'isi' => "Siapkan KTP, Kartu Keluarga, dan foto berkas yang terang sebelum mulai.\n\nIsi data diri dengan teliti, pilih program yang sesuai, unggah berkas maksimal 2 MB per berkas, lalu centang pernyataan dan kirim. Simpan nomor pengajuan untuk memantau status.",
                'jenis' => InformasiPelayanan::JENIS_PANDUAN,
                'program_id' => null,
                'tayang' => now()->subDays(20)->toDateString(),
                'berakhir' => null,
                'terbit' => true,
            ],
            [
                'judul' => 'Rencana penyaluran BLT-DD tahap berikutnya (draf)',
                'isi' => 'Draf internal: jadwal penyaluran BLT Dana Desa tahap berikutnya menunggu musyawarah desa. Belum untuk diumumkan.',
                'jenis' => InformasiPelayanan::JENIS_PENGUMUMAN,
                'program_id' => $bltdd?->id,
                'tayang' => now()->addDays(7)->toDateString(),
                'berakhir' => null,
                'terbit' => false,
            ],
        ];

        foreach ($daftar as $data) {
            InformasiPelayanan::firstOrCreate(
                ['slug' => Str::slug($data['judul'])],
                [
                    'judul' => $data['judul'],
                    'isi' => $data['isi'],
                    'jenis' => $data['jenis'],
                    'program_id' => $data['program_id'],
                    'tanggal_tayang' => $data['tayang'],
                    'tanggal_berakhir' => $data['berakhir'],
                    'diterbitkan' => $data['terbit'],
                    'dibuat_oleh' => $petugas->id,
                ]
            );
        }
    }
}
