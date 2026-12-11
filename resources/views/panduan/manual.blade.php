{{-- Panduan pengguna SIBANSOS SBD (dompdf-safe). Kotak [SCREENSHOT n] diganti
     tangkapan layar asli sesuai keterangannya sebelum dibagikan. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Panduan Pengguna SIBANSOS SBD</title>
    <style>
        @page { size: A4; margin: 1.8cm; }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 11.5px; color: #1e1a17; line-height: 1.55; }
        .kop { text-align: center; margin-bottom: 4px; }
        .kop h1 { font-size: 22px; color: #1b2a49; margin: 0; }
        .kop p { margin: 2px 0 0; font-size: 11px; }
        .motif { border-top: 1px solid #c48a2c; border-bottom: 3px double #c48a2c; height: 4px; margin: 8px 0 12px; }
        h2 { font-size: 15px; color: #1b2a49; margin: 18px 0 6px; border-bottom: 1px solid #ddd2bd; padding-bottom: 4px; }
        h3 { font-size: 12.5px; color: #1b2a49; margin: 12px 0 4px; }
        ol, ul { margin: 4px 0; padding-left: 20px; }
        li { margin-bottom: 3px; }
        table { width: 100%; border-collapse: collapse; margin: 6px 0; }
        th, td { text-align: left; padding: 5px 7px; border: 1px solid #ddd2bd; vertical-align: top; font-size: 11px; }
        th { background: #1b2a49; color: #f6efe3; }
        .ss { border: 2px dashed #c48a2c; background: #f6efe3; padding: 18px 12px; text-align: center; margin: 8px 0; }
        .ss b { display: block; font-size: 12px; color: #1b2a49; margin-bottom: 4px; }
        .ss span { font-size: 10px; }
        .info { background: #e4e8f0; border-left: 4px solid #1b2a49; padding: 8px 10px; margin: 8px 0; font-size: 11px; }
        .pagenum:before { content: counter(page); }
        .pagecount:before { content: counter(pages); }
        .kaki { font-size: 9px; margin-top: 12px; text-align: center; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>PANDUAN PENGGUNA SIBANSOS SBD</h1>
        <p>Sistem Informasi Bantuan Sosial — Dinas Sosial Kabupaten Sumba Barat Daya</p>
    </div>
    <div class="motif"></div>

    <h2>1. Pengenalan</h2>
    <p>SIBANSOS SBD dipakai untuk mengajukan bantuan sosial, memverifikasinya, dan memantau statusnya secara transparan. Ada tiga peran:</p>
    <table>
        <tr><th>Peran</th><th>Tugas</th><th>Akun contoh</th></tr>
        <tr><td>Masyarakat</td><td>Mendaftar, mengajukan, memantau milik sendiri</td><td>warga1@sibansos.test</td></tr>
        <tr><td>Petugas</td><td>Verifikasi, kelola program/penerima/laporan</td><td>petugas1@sibansos.test</td></tr>
        <tr><td>Administrator</td><td>Kelola pengguna, peran, dan log</td><td>admin@sibansos.test</td></tr>
    </table>
    <div class="info">Sandi semua akun contoh: <b>password</b>. Ganti setelah instalasi nyata.</div>

    <h2>2. Masyarakat: mengajukan bantuan</h2>
    <h3>2.1 Mendaftar dan masuk</h3>
    <ol>
        <li>Buka halaman utama, klik <b>Daftar</b>, isi nama, email, dan sandi (min. 8 karakter).</li>
        <li>Masuk dengan email dan sandi. Bila lupa, hubungi petugas (tidak ada reset mandiri).</li>
    </ol>
    <div class="ss"><b>@include("panduan.gambar", ["file" => "s1-beranda.png", "judul" => "Gambar 1 — Beranda", "cara" => "Simpan tangkapan sebagai docs/tangkapan/s1-beranda.png lalu jalankan ulang php artisan panduan:pdf."])</div>
    <h3>2.2 Mengisi wizard 4 langkah</h3>
    <ol>
        <li>Klik <b>Ajukan bantuan</b> → <b>Langkah 1</b>: isi data diri (NIK 16 angka, HP diawali 08/+62).</li>
        <li><b>Langkah 2</b>: pilih program yang masih dibuka.</li>
        <li><b>Langkah 3</b>: klik <b>Pilih berkas</b> (KTP dan KK wajib). Foto HP otomatis dikecilkan; perhatikan status "Siap dikirim".</li>
        <li><b>Langkah 4</b>: periksa ringkasan (NIK tersamarkan), centang pernyataan, klik <b>Kirim pengajuan</b> sekali saja.</li>
        <li>Simpan <b>nomor pengajuan</b> (mis. BS-2026-PKH-00001) — bisa dibagikan via WhatsApp atau disimpan sebagai PDF.</li>
    </ol>
    <div class="ss"><b>@include("panduan.gambar", ["file" => "s2-wizard.png", "judul" => "Gambar 2 — Wizard langkah 3", "cara" => "Simpan tangkapan sebagai docs/tangkapan/s2-wizard.png lalu jalankan ulang php artisan panduan:pdf."])</div>
    <h3>2.3 Memantau status</h3>
    <ol>
        <li>Tanpa masuk akun: menu <b>Cek Status</b>, masukkan nomor + 4 digit terakhir NIK.</li>
        <li>Sebagai anggota: menu <b>Pengajuan Saya</b> menampilkan badge status dan linimasa (Diajukan → Dalam Verifikasi → Disetujui/Ditolak) beserta catatan petugas.</li>
        <li>Catatan "Perlu Perbaikan" berarti ada berkas yang harus dilengkapi.</li>
    </ol>
    <div class="ss"><b>@include("panduan.gambar", ["file" => "s3-linimasa.png", "judul" => "Gambar 3 — Linimasa status", "cara" => "Simpan tangkapan sebagai docs/tangkapan/s3-linimasa.png lalu jalankan ulang php artisan panduan:pdf."])</div>

    <h2>3. Petugas: verifikasi dan laporan</h2>
    <h3>3.1 Meja kerja (Dashboard)</h3>
    <p>Kartu <b>Antrean perlu ditindak</b> menampilkan pengajuan tertua di atas; badge <b>Terlambat/Menunggu N hari</b> menandai SLA. Ringkasan per status dan grafik 6 bulan di bawahnya.</p>
    <div class="ss"><b>@include("panduan.gambar", ["file" => "s4-dashboard.png", "judul" => "Gambar 4 — Dashboard panel", "cara" => "Simpan tangkapan sebagai docs/tangkapan/s4-dashboard.png lalu jalankan ulang php artisan panduan:pdf."])</div>
    <h3>3.2 Memverifikasi pengajuan</h3>
    <ol>
        <li>Buka <b>Pengajuan</b> → gunakan tab (Perlu ditindak/Semua/per status) dan filter.</li>
        <li>Klik <b>Verifikasi/Detail</b>: kiri = data + berkas (klik <b>Pratinjau</b> tanpa pindah halaman), kanan = aksi + linimasa.</li>
        <li>Pilih status baru, tulis <b>catatan wajib</b> bila meminta perbaikan/menolak, simpan. Status final (Disetujui/Ditolak) hanya bisa dibuka kembali oleh Administrator.</li>
        <li>Pengajuan yang disetujui otomatis menjadi <b>Penerima</b> — tidak diinput manual.</li>
    </ol>
    <div class="ss"><b>@include("panduan.gambar", ["file" => "s5-detail.png", "judul" => "Gambar 5 — Detail pengajuan", "cara" => "Simpan tangkapan sebagai docs/tangkapan/s5-detail.png lalu jalankan ulang php artisan panduan:pdf."])</div>
    <h3>3.3 Laporan</h3>
    <ol>
        <li>Atur rentang tanggal (ketik dd/mm/yyyy atau pakai pintasan), program, dan status.</li>
        <li>Klik <b>Ekspor PDF/Excel</b> (mengikuti filter, maks. 5.000 baris) atau <b>Cetak</b>. Setiap unduhan tercatat di Log.</li>
    </ol>
    <div class="ss"><b>@include("panduan.gambar", ["file" => "s6-laporan.png", "judul" => "Gambar 6 — Laporan", "cara" => "Simpan tangkapan sebagai docs/tangkapan/s6-laporan.png lalu jalankan ulang php artisan panduan:pdf."])</div>

    <h2>4. Administrator</h2>
    <ol>
        <li><b>Pengguna</b>: tambah/ubah akun dan perannya. Akun sendiri dan Administrator terakhir tidak bisa dihapus/diturunkan.</li>
        <li><b>Peran &amp; Hak Akses</b>: centang izin per modul (program, pengajuan, penerima, laporan, pengguna, peran, log), simpan.</li>
        <li><b>Log Aktivitas</b>: cari aktivitas (masuk, verifikasi, unduhan) beserta pelakunya.</li>
    </ol>
    <div class="ss"><b>@include("panduan.gambar", ["file" => "s7-peran.png", "judul" => "Gambar 7 — Matriks peran", "cara" => "Simpan tangkapan sebagai docs/tangkapan/s7-peran.png lalu jalankan ulang php artisan panduan:pdf."])</div>

    <h2>5. Tanya jawab</h2>
    <table>
        <tr><th>Pertanyaan</th><th>Jawaban</th></tr>
        <tr><td>Lupa nomor pengajuan?</td><td>Masuk akun → Pengajuan Saya, atau hubungi petugas dengan NIK.</td></tr>
        <tr><td>Foto gagal diunggah?</td><td>Maks. 2 MB; JPG/PNG/PDF (foto rumah hanya foto). Kecilkan dulu bila perlu.</td></tr>
        <tr><td>Status tak berubah lama?</td><td>Pantau linimasa; badge "Terlambat" menjadi perhatian petugas.</td></tr>
        <tr><td>Data salah setelah terkirim?</td><td>Tunggu catatan petugas, atau hubungi Dinas Sosial.</td></tr>
    </table>

    <p class="kaki">Panduan SIBANSOS SBD · Halaman <span class="pagenum"></span> dari <span class="pagecount"></span></p>
</body>
</html>
