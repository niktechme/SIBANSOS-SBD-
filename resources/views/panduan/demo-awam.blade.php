{{-- Demo SIBANSOS SBD untuk orang awam (dompdf-safe, tangkapan di docs/tangkapan). --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Demo SIBANSOS SBD untuk Semua</title>
    <style>
        @page { size: A4; margin: 1.8cm; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; color: #1e1a17; line-height: 1.6; }
        .kop { text-align: center; margin-bottom: 4px; }
        .kop h1 { font-size: 24px; color: #1b2a49; margin: 0; }
        .kop p { margin: 2px 0 0; font-size: 12px; }
        .motif { border-top: 1px solid #c48a2c; border-bottom: 3px double #c48a2c; height: 4px; margin: 8px 0 12px; }
        h2 { font-size: 16px; color: #1b2a49; margin: 18px 0 6px; border-bottom: 1px solid #ddd2bd; padding-bottom: 4px; }
        p { margin: 4px 0; }
        table { width: 100%; border-collapse: collapse; margin: 6px 0; }
        th, td { text-align: left; padding: 6px 8px; border: 1px solid #ddd2bd; vertical-align: top; font-size: 11.5px; }
        th { background: #1b2a49; color: #f6efe3; }
        .langkah td.nomor { width: 44px; text-align: center; font-size: 20px; font-weight: bold; color: #ffffff; background: #a23b2a; }
        .info { background: #e4e8f0; border-left: 4px solid #1b2a49; padding: 8px 10px; margin: 8px 0; font-size: 11.5px; }
        .tip { background: #f6efe3; border-left: 4px solid #c48a2c; padding: 8px 10px; margin: 8px 0; font-size: 11.5px; }
        h2, h3 { page-break-after: avoid; }
        .gambar { page-break-inside: avoid; margin: 8px 0 14px; text-align: center; }
        .gambar-judul { font-size: 12px; color: #1b2a49; margin: 0 0 4px; }
        .gambar-bingkai { margin: 0; }
        .gambar img { width: 100%; max-width: 100%; height: auto; border: 1px solid #ddd2bd; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>SIBANSOS SBD</h1>
        <p><b>Panduan demo untuk semua orang</b> — Sistem Informasi Bantuan Sosial,<br>Dinas Sosial Kabupaten Sumba Barat Daya</p>
    </div>
    <div class="motif"></div>

    <h2>1. Ini aplikasi apa, sih?</h2>
    <p>Bayangkan <b>kantor Dinas Sosial yang pindah ke dalam HP</b>. Warga tidak perlu bolak-balik ke kantor untuk mengurus bantuan: cukup daftar, isi formulir, foto berkas, kirim — lalu pantau hasilnya dari rumah. Petugas memeriksa dan memutuskan lewat aplikasi yang sama. Semua tercatat rapi.</p>

    <h2>2. Siapa saja yang pakai?</h2>
    <table>
        <tr><th>Siapa</th><th>Kerjanya apa</th></tr>
        <tr><td><b>Warga (Masyarakat)</b></td><td>Mendaftar, mengajukan bantuan, melihat hasilnya sendiri.</td></tr>
        <tr><td><b>Petugas</b></td><td>Memeriksa berkas, meminta perbaikan, menyetujui atau menolak, membuat laporan.</td></tr>
        <tr><td><b>Administrator</b></td><td>Mengatur akun, hak akses, dan pengaturan sistem.</td></tr>
    </table>

    <h2>3. Alur warga: dari daftar sampai keputusan</h2>
    <table class="langkah">
        <tr><td class="nomor">1</td><td><b>Daftar akun.</b> Isi nama, email, dan sandi. Sekali saja, gratis.</td></tr>
        <tr><td class="nomor">2</td><td><b>Isi formulir.</b> Data diri (NIK 16 angka), pilih program bantuan yang dibuka, lalu foto/upload KTP dan KK dari HP.</td></tr>
        <tr><td class="nomor">3</td><td><b>Kirim.</b> Periksa ringkasan, centang pernyataan jujur, tekan Kirim. Langsung dapat <b>nomor pengajuan</b> (contoh: BS-2026-PKH-00001) — simpan baik-baik.</td></tr>
        <tr><td class="nomor">4</td><td><b>Pantau.</b> Masukkan nomor + 4 angka terakhir NIK di halaman Cek Status. Tidak perlu login, tidak perlu ke kantor.</td></tr>
        <tr><td class="nomor">5</td><td><b>Terima keputusan.</b> Disetujui (masuk daftar penerima), diminta perbaikan (lengkapi lalu kirim ulang), atau ditolak (beserta alasannya).</td></tr>
    </table>
    <div class="tip">Kalau diminta perbaikan, jangan buat pengajuan baru — buka pengajuan lama, tekan <b>Perbaiki</b>, lengkapi yang diminta petugas, kirim ulang.</div>

    <h2>4. Alur petugas: dari antrean sampai laporan</h2>
    <table class="langkah">
        <tr><td class="nomor">1</td><td><b>Lihat antrean.</b> Dasbor menampilkan pengajuan yang menunggu di kartu <b>Antrean perlu ditindak</b>, termasuk yang melewati batas SLA (ditandai <b>Melewati SLA</b>).</td></tr>
        <tr><td class="nomor">2</td><td><b>Periksa.</b> Buka detail: data pemohon, pratinjau berkas, dan riwayat. Satu orang tidak bisa mengajukan dua kali untuk program yang sama — sistem menolak otomatis.</td></tr>
        <tr><td class="nomor">3</td><td><b>Putuskan.</b> Minta perbaikan, setujui, atau tolak — selalu disertai catatan. Yang disetujui otomatis masuk daftar penerima.</td></tr>
        <tr><td class="nomor">4</td><td><b>Laporkan.</b> Saring periode/program/status, unduh PDF atau Excel untuk pimpinan.</td></tr>
    </table>

    <h2>5. Arti status (kata sederhana)</h2>
    <table>
        <tr><th>Status</th><th>Artinya</th></tr>
        <tr><td>Diajukan</td><td>Berkas baru masuk, menunggu diperiksa.</td></tr>
        <tr><td>Dalam Verifikasi</td><td>Sedang diperiksa petugas.</td></tr>
        <tr><td>Perlu Perbaikan</td><td>Ada yang kurang — lengkapi sesuai catatan, lalu kirim ulang.</td></tr>
        <tr><td>Disetujui</td><td>Lolos — masuk daftar penerima bantuan.</td></tr>
        <tr><td>Ditolak</td><td>Belum lolos, beserta alasannya. Boleh mengajukan lagi nanti.</td></tr>
    </table>

    <h2>6. Fitur penting yang bisa dicoba saat demo</h2>
    <table>
        <tr><th>Fitur</th><th>Cara coba (1 menit)</th></tr>
        <tr><td>Cek Status</td><td>Buka Cek Status, masukkan nomor + 4 digit NIK → linimasa muncul.</td></tr>
        <tr><td>Bukti PDF</td><td>Di detail pengajuan, tekan "Simpan sebagai PDF".</td></tr>
        <tr><td>Informasi &amp; Jadwal</td><td>Buka halaman Informasi; lihat jadwal di detail program.</td></tr>
        <tr><td>Tolak ganda</td><td>Ajukan program yang sama 2x dengan NIK sama → ditolak ramah.</td></tr>
        <tr><td>Privasi NIK</td><td>NIK selalu tampil bertanda bintang (************1234), kecuali untuk petugas.</td></tr>
    </table>
    <div class="info">Demo macet? Tenang — semua kegiatan tercatat otomatis (riwayat + log), jadi bisa ditelusuri dan diulang dari titik terakhir.</div>

    <h2>7. Tur halaman: tiap layar untuk apa, isi di mana</h2>
    <p>Ikuti urutan ini saat demo. Setiap layar menjelaskan: <b>untuk apa</b> + <b>isi/klik di mana</b>.</p>

    <h3>7.1 Beranda (halaman depan)</h3>
    <p><b>Untuk apa:</b> pintu masuk semua orang — ada tombol <b>Ajukan bantuan</b>, kartu <b>Cek status pengajuan</b>, angka layanan, daftar program, dan info terbaru.</p>
    <p><b>Isi di mana:</b> kolom <i>Nomor pengajuan</i> + <i>4 digit NIK</i> lalu tekan <b>Lacak</b> untuk coba tanpa daftar.</p>
    @include('panduan.gambar', ['file' => 's1-beranda.png', 'judul' => 'Gambar — Beranda', 'cara' => 'Sudah tersedia di docs/tangkapan/s1-beranda.png.'])

    <h3>7.2 Program (daftar bantuan)</h3>
    <p><b>Untuk apa:</b> melihat bantuan apa saja yang dibuka, syaratnya, dan berkas yang harus disiapkan.</p>
    <p><b>Klik di mana:</b> menu <b>Program</b> → klik satu program → baca syarat → tombol <b>Ajukan program ini</b>.</p>
    @include('panduan.gambar', ['file' => 'd-program.png', 'judul' => 'Gambar — Daftar program', 'cara' => 'Buka /program di browser 1280px, simpan sebagai docs/tangkapan/d-program.png, jalankan ulang php artisan demo:pdf.'])

    <h3>7.3 Daftar &amp; Masuk (akun)</h3>
    <p><b>Untuk apa:</b> membuat akun warga (sekali saja) dan masuk.</p>
    <p><b>Isi di mana:</b> <b>Daftar</b>: nama + email + sandi (min. 8). <b>Masuk</b>: email + sandi. Salah 5x → tunggu sebentar (anti bobol).</p>
    @include('panduan.gambar', ['file' => 'd-login.png', 'judul' => 'Gambar — Halaman masuk', 'cara' => 'Buka /login di browser 1280px tanpa login, simpan sebagai docs/tangkapan/d-login.png, jalankan ulang php artisan demo:pdf.'])

    <h3>7.4 Formulir pengajuan (4 langkah)</h3>
    <p><b>Untuk apa:</b> mengirim permohonan + berkas.</p>
    <p><b>Isi di mana:</b> Langkah 1 data diri (NIK 16 angka) → Langkah 2 pilih program → Langkah 3 <b>Pilih berkas</b> sampai "Siap dikirim" (KTP &amp; KK wajib) → Langkah 4 periksa + centang + <b>Kirim</b> → catat nomor BS-nya.</p>
    @include('panduan.gambar', ['file' => 's2-wizard.png', 'judul' => 'Gambar — Formulir langkah 3', 'cara' => 'Sudah tersedia di docs/tangkapan/s2-wizard.png.'])

    <h3>7.5 Cek Status + linimasa (tanpa login)</h3>
    <p><b>Untuk apa:</b> melihat hasil tanpa akun dan tanpa ke kantor.</p>
    <p><b>Isi di mana:</b> halaman Cek Status → nomor pengajuan + 4 digit terakhir NIK → muncul garis waktu (linimasa) berisi tiap perubahan + catatan petugas. NIK selalu bertanda bintang.</p>
    @include('panduan.gambar', ['file' => 'd-cek-status.png', 'judul' => 'Gambar — Form cek status', 'cara' => 'Buka /cek-status di browser 1280px, simpan sebagai docs/tangkapan/d-cek-status.png, jalankan ulang php artisan demo:pdf.'])
    @include('panduan.gambar', ['file' => 's3-linimasa.png', 'judul' => 'Gambar — Linimasa hasil', 'cara' => 'Sudah tersedia di docs/tangkapan/s3-linimasa.png.'])

    <h3>7.6 Pengajuan Saya + bukti (harus login)</h3>
    <p><b>Untuk apa:</b> daftar milik sendiri, detail tiap pengajuan, unduh bukti PDF, dan tombol <b>Perbaiki</b> bila diminta petugas.</p>
    <p><b>Klik di mana:</b> menu <b>Pengajuan Saya</b> → klik nomor → tombol <b>Simpan sebagai PDF</b> / <b>Bagikan via WhatsApp</b>.</p>
    @include('panduan.gambar', ['file' => 'd-pengajuan-saya.png', 'judul' => 'Gambar — Pengajuan saya', 'cara' => 'Masuk sebagai warga1@sibansos.test, buka /pengajuan-saya di browser 1280px, simpan sebagai docs/tangkapan/d-pengajuan-saya.png, jalankan ulang php artisan demo:pdf.'])

    <h3>7.7 Informasi &amp; Jadwal</h3>
    <p><b>Untuk apa:</b> membaca pengumuman, jadwal pelayanan/penyaluran, dan panduan — termasuk jadwal khusus tiap program di halaman detailnya.</p>
    <p><b>Klik di mana:</b> menu <b>Informasi</b> → saring jenis → buka satu informasi.</p>
    @include('panduan.gambar', ['file' => 'd-informasi.png', 'judul' => 'Gambar — Informasi', 'cara' => 'Buka /informasi di browser 1280px, simpan sebagai docs/tangkapan/d-informasi.png, jalankan ulang php artisan demo:pdf.'])

    <h2>8. Tur halaman petugas &amp; admin (di balik layar)</h2>
    <p>Bagian ini khusus yang login sebagai petugas/admin di <b>/panel</b>. Pola tiap halaman sama: <b>saring/cari → buka → putuskan → tercatat otomatis</b>.</p>

    <h3>8.1 Dashboard (meja kerja)</h3>
    <p><b>Untuk apa:</b> melihat antrean yang menunggu, yang melewati SLA, dan angka ringkas.</p>
    <p><b>Klik di mana:</b> menu <b>Dashboard</b> → klik angka/baris antrean untuk lompat ke detail.</p>
    @include('panduan.gambar', ['file' => 's4-dashboard.png', 'judul' => 'Gambar — Dashboard panel', 'cara' => 'Sudah tersedia di docs/tangkapan/s4-dashboard.png.'])

    <h3>8.2 Pengajuan + verifikasi (pekerjaan utama)</h3>
    <p><b>Untuk apa:</b> memeriksa satu pengajuan: data + NIK penuh + pratinjau berkas + penanda ganda.</p>
    <p><b>Isi di mana:</b> menu <b>Pengajuan</b> → tab <b>Ditindak</b> → buka baris → pilih status baru + tulis catatan → <b>Simpan</b>. Menolak/perbaikan wajib ada catatan.</p>
    @include('panduan.gambar', ['file' => 's5-detail.png', 'judul' => 'Gambar — Detail verifikasi', 'cara' => 'Sudah tersedia di docs/tangkapan/s5-detail.png.'])

    <h3>8.3 Penerima (hasil keputusan)</h3>
    <p><b>Untuk apa:</b> daftar warga yang lolos, bisa disaring per program/periode.</p>
    <p><b>Klik di mana:</b> menu <b>Penerima</b> → isi saringan → buka detail. Data ini lahir otomatis dari persetujuan, tidak diketik manual.</p>
    @include('panduan.gambar', ['file' => 'd-penerima.png', 'judul' => 'Gambar — Daftar penerima', 'cara' => 'Masuk sebagai petugas1@sibansos.test, buka /panel/penerima di browser 1280px, simpan sebagai docs/tangkapan/d-penerima.png, jalankan ulang php artisan demo:pdf.'])

    <h3>8.4 Program (kelola bantuan + syarat berkas)</h3>
    <p><b>Untuk apa:</b> menambah/menutup program dan mengatur berkas wajib tiap program + kelompoknya.</p>
    <p><b>Isi di mana:</b> menu <b>Program</b> → <b>Tambah</b>: kode program, nama program, deskripsi, syarat kelayakan, prosedur, tanggal mulai–selesai, kelompok bantuan (opsional), daftar berkas (nama + wajib + jenis + keterangan) → <b>Simpan</b>. Program yang sudah ada pengajuan tidak bisa dihapus.</p>
    @include('panduan.gambar', ['file' => 'd-program-panel.png', 'judul' => 'Gambar — Form program', 'cara' => 'Masuk sebagai petugas1@sibansos.test, buka /panel/program/create di browser 1280px, simpan sebagai docs/tangkapan/d-program-panel.png, jalankan ulang php artisan demo:pdf.'])

    <h3>8.5 Informasi (pengumuman &amp; jadwal)</h3>
    <p><b>Untuk apa:</b> menulis info yang tampil di portal (termasuk jadwal di halaman program).</p>
    <p><b>Isi di mana:</b> menu <b>Informasi</b> → <b>Tambah</b>: judul, isi teks, jenis, program terkait (boleh kosong), tanggal tayang–berakhir, saklar <b>Terbit</b> → <b>Simpan</b>. Draf tidak tampil di publik.</p>
    @include('panduan.gambar', ['file' => 'd-informasi-panel.png', 'judul' => 'Gambar — Form informasi', 'cara' => 'Masuk sebagai petugas1@sibansos.test, buka /panel/informasi/create di browser 1280px, simpan sebagai docs/tangkapan/d-informasi-panel.png, jalankan ulang php artisan demo:pdf.'])

    <h3>8.6 Laporan (rekap + unduh)</h3>
    <p><b>Untuk apa:</b> angka untuk pimpinan + unduhan PDF/Excel.</p>
    <p><b>Isi di mana:</b> menu <b>Laporan</b> → pilih pintasan (Bulan ini / 3 bulan terakhir / Tahun ini) atau isi rentang tanggal → program + status → <b>Tampilkan</b> → unduh <b>Ekspor PDF/Excel</b> atau <b>Cetak</b>. Semua unduhan tercatat.</p>
    @include('panduan.gambar', ['file' => 's6-laporan.png', 'judul' => 'Gambar — Laporan', 'cara' => 'Sudah tersedia di docs/tangkapan/s6-laporan.png.'])

    <h3>8.7 Pengguna &amp; Peran (khusus admin)</h3>
    <p><b>Untuk apa:</b> menambah akun petugas, mencentang hak akses tiap peran.</p>
    <p><b>Isi di mana:</b> menu <b>Pengguna</b> → <b>Tambah</b> (nama + email + sandi + peran); menu <b>Peran</b> → <b>Atur hak akses</b> → centang → <b>Simpan</b>. Akun sendiri tak bisa dihapus.</p>
    @include('panduan.gambar', ['file' => 'd-pengguna.png', 'judul' => 'Gambar — Daftar pengguna', 'cara' => 'Masuk sebagai admin@sibansos.test, buka /panel/pengguna di browser 1280px, simpan sebagai docs/tangkapan/d-pengguna.png, jalankan ulang php artisan demo:pdf.'])
    @include('panduan.gambar', ['file' => 's7-peran.png', 'judul' => 'Gambar — Matriks peran', 'cara' => 'Sudah tersedia di docs/tangkapan/s7-peran.png.'])

    <h3>8.8 Pengaturan (khusus admin)</h3>
    <p><b>Untuk apa:</b> nama aplikasi/dinas, logo, penandatangan laporan, ambang SLA, batas berkas, nomor WA bantuan, saklar pendaftaran.</p>
    <p><b>Isi di mana:</b> menu <b>Pengaturan</b> → pindah tab → isi → <b>Simpan</b>. Berlaku langsung ke portal + PDF.</p>
    @include('panduan.gambar', ['file' => 'd-pengaturan.png', 'judul' => 'Gambar — Pengaturan', 'cara' => 'Masuk sebagai admin@sibansos.test, buka /panel/pengaturan di browser 1280px, simpan sebagai docs/tangkapan/d-pengaturan.png, jalankan ulang php artisan demo:pdf.'])

    <h3>8.9 Log aktivitas (khusus admin)</h3>
    <p><b>Untuk apa:</b> melihat siapa melakukan apa dan kapan (jejak audit).</p>
    <p><b>Isi di mana:</b> menu <b>Log Aktivitas</b> → ketik pencarian → hasil tersaring.</p>
    @include('panduan.gambar', ['file' => 'd-log.png', 'judul' => 'Gambar — Log aktivitas', 'cara' => 'Masuk sebagai admin@sibansos.test, buka /panel/log di browser 1280px, simpan sebagai docs/tangkapan/d-log.png, jalankan ulang php artisan demo:pdf.'])

    <h2>9. Tanya jawab singkat</h2>
    <p><b>Apakah data saya aman?</b> Ya. NIK disimpan terenkripsi, berkas tersimpan di ruang privat, dan setiap perubahan tercatat siapa pelakunya.</p>
    <p><b>Harus ke kantor?</b> Tidak, selama berkas jelas. Petugas hanya menghubungi bila perlu survei lapangan.</p>
    <p><b>Salah isi, bagaimana?</b> Selama belum diputuskan, petugas bisa meminta perbaikan; Anda lengkapi dari HP.</p>
    <p><b>Bisa untuk HP kentang?</b> Bisa. Halaman tetap jalan tanpa JavaScript dan foto otomatis dikecilkan sebelum dikirim.</p>

</body>
</html>
