# 03 — Panduan Pengguna SIBANSOS SBD

> Langkah di bawah mengikuti halaman dan rute yang benar-benar ada (`routes/web.php`).
> Di setiap langkah ada penanda `[SCREENSHOT: ...]` — foto layarnya saat Anda
> mempraktikkan panduan ini. Daftar lengkap ada di §5.

## A. Masyarakat (warga)

Akun: `warga1@sibansos.test` / `password` (atau daftar baru di `/register`).

### A1. Mendaftar akun baru

1. Buka `http://localhost:8000/register`.
   [SCREENSHOT: 01-register.png - form registrasi (nama, email, sandi), URL /register, tanpa login]
2. Isi nama, email aktif, dan sandi minimal 8 karakter, lalu kirim.
3. Berhasil → otomatis masuk dan diarahkan ke beranda `/`.

### A2. Masuk dan keluar

1. Buka `/login`, isi email + sandi.
   [SCREENSHOT: 02-login.png - form login, URL /login, tanpa login]
2. Warga yang masuk diarahkan ke `/` (beranda). Keluar lewat tombol Logout
   (POST `/logout`).

### A3. Melihat program bantuan

1. Buka `/program` — daftar program aktif (PKH, BPNT, BLTDD).
   [SCREENSHOT: 03-program-publik.png - daftar program, URL /program, tanpa login]
2. Klik satu program → `/program/PKH` (detail: deskripsi, syarat kelayakan, prosedur).
   [SCREENSHOT: 04-program-detail.png - detail PKH, URL /program/PKH, tanpa login]
3. Program nonaktif (BSL) tidak bisa diajukan — tombol/formulirnya tidak ada.

### A4. Membuat pengajuan (wizard 4 langkah)

Syarat: sudah login. Buka `/pengajuan/buat` (tamu diarahkan ke `/login`).

1. **Langkah 1 — Data diri.** Isi nama, NIK 16 angka, No KK 16 angka,
   tempat + tanggal lahir (usia 17–100), alamat, desa, kecamatan,
   No HP (`08…`/`+62…`), jumlah anggota keluarga, penghasilan, alasan.
   [SCREENSHOT: 05-wizard-langkah1.png - wizard langkah 1 data diri, URL /pengajuan/buat, akun warga1]
2. **Langkah 2 — Pilih program.** Pilih program aktif (mis. PKH).
   [SCREENSHOT: 06-wizard-langkah2.png - wizard langkah 2 pilih program, URL /pengajuan/buat, akun warga1]
3. **Langkah 3 — Unggah berkas.** Kolom berkas muncul sesuai syarat program
   (KTP + KK wajib; SKTM/Foto rumah opsional; Foto rumah hanya JPG/PNG;
   maksimal 2 MB per berkas).
   [SCREENSHOT: 07-wizard-langkah3.png - wizard langkah 3 unggah berkas, URL /pengajuan/buat, akun warga1]
4. **Langkah 4 — Ringkasan + pernyataan.** Periksa ringkasan (NIK tersamarkan),
   centang pernyataan kebenaran data, klik Kirim **sekali saja**.
   [SCREENSHOT: 08-wizard-langkah4.png - ringkasan + centang pernyataan, URL /pengajuan/buat, akun warga1]
5. Berhasil → diarahkan ke detail dengan nomor `BS-TAHUN-KODE-00001`.
   **Catat nomor ini** — dipakai untuk cek status.
   [SCREENSHOT: 09-pengajuan-terkirim.png - detail pengajuan baru + nomor BS, URL /pengajuan-saya/..., akun warga1]

### A5. Memantau pengajuan sendiri

1. Buka `/pengajuan-saya` — daftar pengajuan milik sendiri (paginasi 10).
   [SCREENSHOT: 10-pengajuan-saya.png - daftar pengajuan milik, URL /pengajuan-saya, akun warga1]
2. Klik satu baris → `/pengajuan-saya/{id}` (detail + linimasa riwayat;
   NIK disamarkan).
   [SCREENSHOT: 11-pengajuan-detail.png - detail + linimasa, URL /pengajuan-saya/..., akun warga1]
3. Unduh bukti PDF lewat tombol di halaman detail
   (`/pengajuan-saya/{id}/bukti`, kop + NIK samaran).
   [SCREENSHOT: 12-bukti-pdf.png - file bukti PDF terbuka, URL /pengajuan-saya/.../bukti, akun warga1]

### A6. Cek status publik (tanpa login)

1. Buka `/cek-status`, isi **nomor pengajuan** + **4 digit terakhir NIK**.
   [SCREENSHOT: 13-cek-status-form.png - form cek status, URL /cek-status, tanpa login]
2. Cocok → tampil program, status, dan linimasa (NIK `****`).
   Salah → pesan "tidak cocok" tanpa membocorkan data.
   [SCREENSHOT: 14-cek-status-hasil.png - hasil + linimasa, URL /cek-status, tanpa login]
3. Maksimal 10x per 10 menit per IP — lebih dari itu muncul pesan
   "Terlalu banyak percobaan".

## B. Petugas

Akun: `petugas1@sibansos.test` / `password`.

### B1. Dasbor

1. Masuk → otomatis ke `/panel` (dasbor: ringkasan per status, antrean 8 tertua,
   tren 6 bulan, penanda lewat SLA 7 hari, jumlah program aktif).
   [SCREENSHOT: 15-dashboard.png - dasbor panel, URL /panel, akun petugas1]

### B2. Memverifikasi pengajuan

1. Buka `/panel/pengajuan` — tab **Ditindak** (diajukan + dalam_verifikasi +
   perlu_perbaikan, tertua dulu), tab Semua, dan tab per status; ada cari,
   filter program, sortir kolom, 10/25/50 per halaman.
   [SCREENSHOT: 16-pengajuan-index.png - tabel + tab Ditindak, URL /panel/pengajuan, akun petugas1]
2. Klik baris → `/panel/pengajuan/{id}` (data pemohon + NIK penuh, berkas
   pratinjau, linimasa, tombol status yang diizinkan saja).
   [SCREENSHOT: 17-pengajuan-show.png - detail verifikasi, URL /panel/pengajuan/..., akun petugas1]
3. Ubah status: Diajukan → Dalam Verifikasi → (Perlu Perbaikan / Ditolak /
   Disetujui). Menolak dan meminta perbaikan **wajib** menulis catatan.
   Disetujui → otomatis tercetak di daftar penerima.
   [SCREENSHOT: 18-ubah-status.png - dialog/form ubah status + catatan, URL /panel/pengajuan/..., akun petugas1]
4. Catatan: status final (Disetujui/Ditolak) **tidak bisa** dibuka kembali
   oleh Petugas — hanya Administrator.

### B3. Penerima dan program

1. `/panel/penerima` — daftar penerima (cari + filter program/periode),
   klik untuk detail (`/panel/penerima/{id}`).
   Menghapus penerima tidak menghapus pengajuan asalnya.
   [SCREENSHOT: 19-penerima.png - daftar penerima, URL /panel/penerima, akun petugas1]
2. `/panel/program` — Petugas bisa melihat dan mengelola program
   (sesuai izin `program.kelola`): tambah/ubah termasuk daftar berkas wajib
   per program; program ber-pengajuan tidak bisa dihapus.
   [SCREENSHOT: 20-program-panel.png - daftar program panel, URL /panel/program, akun petugas1]

### B4. Laporan

1. `/panel/laporan` — filter periode (pintas bulan/3 bulan/tahun + tanggal
   `dd/mm/yyyy`), program, status, cari; ringkasan (total, per status,
   tingkat persetujuan, rata-rata lama proses).
   [SCREENSHOT: 21-laporan.png - laporan + ringkasan, URL /panel/laporan, akun petugas1]
2. Unduh PDF (A4 landscape) dan Excel; semua unduhan tercatat di log.
   Batas 5.000 baris — lebih dari itu diminta menyempitkan filter.

## C. Administrator

Akun: `admin@sibansos.test` / `password`. Semua kemampuan Petugas, plus:

### C1. Pengguna

1. `/panel/pengguna` — daftar, tambah, ubah, hapus pengguna + atur peran.
   Tidak bisa menghapus akun sendiri; admin terakhir dilindungi.
   [SCREENSHOT: 22-pengguna.png - daftar pengguna, URL /panel/pengguna, akun admin]

### C2. Peran dan hak akses

1. `/panel/peran` — daftar peran + jumlah pengguna.
2. `/panel/peran/{id}/edit` — centang matriks izin per modul
   (label Indonesia dari `ModulIzin`).
   [SCREENSHOT: 23-peran-edit.png - matriks hak akses, URL /panel/peran/.../edit, akun admin]

### C3. Log aktivitas dan status final

1. `/panel/log` — siapa melakukan apa, kapan, terhadap data apa
   (bisa difilter + dicari).
   [SCREENSHOT: 24-log.png - log aktivitas, URL /panel/log, akun admin]
2. Membuka kembali status final: di detail pengajuan Disetujui/Ditolak,
   hanya Admin yang melihat opsi kembali ke Dalam Verifikasi (wajib catatan).
   Penerima terkait otomatis terarsip dalam transaksi yang sama.
   [SCREENSHOT: 25-buka-kembali.png - opsi buka kembali final, URL /panel/pengajuan/..., akun admin]

## D. Informasi pelayanan (Petugas/Administrator)

Akun: `petugas1@sibansos.test` / `password`.

1. Buka `/panel/informasi` — daftar + filter jenis/status tayang + cari judul;
   badge Terbit/Draf/Berakhir/Terjadwal (ikon + teks).
   [SCREENSHOT: 26-informasi.png - daftar informasi + filter, URL /panel/informasi, akun petugas1]
2. Tambah (`/panel/informasi/create`): judul, isi teks biasa, jenis, program
   terkait (opsional), tanggal tayang/berakhir (dd/mm/yyyy, berakhir ≥ tayang),
   saklar Terbit. Draf tidak tampil di portal.
   [SCREENSHOT: 27-informasi-form.png - form tambah + saklar terbit, URL /panel/informasi/create, akun petugas1]
3. Verifikasi portal: `/informasi` (filter jenis), `/informasi/{slug}`,
   3 terbaru di beranda, bagian Jadwal di detail program terkait.
   [SCREENSHOT: 28-informasi-portal.png - daftar publik, URL /informasi, tanpa login]

## E. Pengaturan (khusus Administrator)

Akun: `admin@sibansos.test` / `password`.

1. Buka `/panel/pengaturan` — 5 tab (Identitas, Penandatangan, Aturan,
   Kontak, Layanan). Petugas/Masyarakat mendapat 403.
   [SCREENSHOT: 29-pengaturan.png - tab identitas + pratinjau logo, URL /panel/pengaturan, akun admin]
2. Aturan: ubah ambang SLA (catatan keputusan hari kalender) + batas MB;
   Kontak: nomor WA (tombol bantuan di footer); Layanan: matikan registrasi
   → `/register` menampilkan pesan penutupan.
   [SCREENSHOT: 30-registrasi-tutup.png - pesan penutupan, URL /register, tanpa login]
3. Setiap simpan tercatat di `/panel/log` (kunci, lama, baru).

## F. Perbaiki pengajuan (Masyarakat, status Perlu Perbaikan)

Akun warga yang pengajuannya diminta perbaikan.

1. `/pengajuan-saya` menampilkan tautan "Perbaiki sekarang →" pada kartu
   berstatus Perlu Perbaikan; halaman detail menampilkan kotak
   "Perlu diperbaiki: lihat catatan petugas" + tombol.
   [SCREENSHOT: 31-perbaiki-daftar.png - tautan perbaiki, URL /pengajuan-saya, akun warga]
2. `/pengajuan-saya/{id}/perbaiki`: baca catatan, ubah data/alasan,
   ganti berkas (pratinjau + Lihat), kirim → kembali `dalam_verifikasi`.
   [SCREENSHOT: 32-perbaiki-form.png - form + catatan, URL /pengajuan-saya/.../perbaiki, akun warga]

## §5. Daftar screenshot yang harus diambil

| No | Nama file | URL | Akun | Kondisi data |
|---|---|---|---|---|
| 01 | 01-register.png | /register | tanpa login | Form kosong |
| 02 | 02-login.png | /login | tanpa login | Form kosong |
| 03 | 03-program-publik.png | /program | tanpa login | Seeder (3 aktif) |
| 04 | 04-program-detail.png | /program/PKH | tanpa login | Program PKH |
| 05 | 05-wizard-langkah1.png | /pengajuan/buat | warga1 | Langkah 1 terisi contoh |
| 06 | 06-wizard-langkah2.png | /pengajuan/buat | warga1 | Langkah 2, PKH dipilih |
| 07 | 07-wizard-langkah3.png | /pengajuan/buat | warga1 | Langkah 3, kolom KTP/KK/SKTM/foto |
| 08 | 08-wizard-langkah4.png | /pengajuan/buat | warga1 | Ringkasan + centang |
| 09 | 09-pengajuan-terkirim.png | /pengajuan-saya/... | warga1 | Baru terkirim, ada nomor BS |
| 10 | 10-pengajuan-saya.png | /pengajuan-saya | warga1 | ≥1 pengajuan |
| 11 | 11-pengajuan-detail.png | /pengajuan-saya/... | warga1 | Ada linimasa ≥1 baris |
| 12 | 12-bukti-pdf.png | /pengajuan-saya/.../bukti | warga1 | PDF terbuka |
| 13 | 13-cek-status-form.png | /cek-status | tanpa login | Form kosong |
| 14 | 14-cek-status-hasil.png | /cek-status | tanpa login | Nomor + 4 digit cocok |
| 15 | 15-dashboard.png | /panel | petugas1 | Seeder 20 pengajuan |
| 16 | 16-pengajuan-index.png | /panel/pengajuan | petugas1 | Tab Ditindak ada isi |
| 17 | 17-pengajuan-show.png | /panel/pengajuan/... | petugas1 | Status Diajukan |
| 18 | 18-ubah-status.png | /panel/pengajuan/... | petugas1 | Form ubah + catatan |
| 19 | 19-penerima.png | /panel/penerima | petugas1 | ≥1 penerima (Disetujui) |
| 20 | 20-program-panel.png | /panel/program | petugas1 | 4 program seeder |
| 21 | 21-laporan.png | /panel/laporan | petugas1 | Filter tahun berjalan |
| 22 | 22-pengguna.png | /panel/pengguna | admin | 7 pengguna seeder |
| 23 | 23-peran-edit.png | /panel/peran/.../edit | admin | Peran Petugas |
| 24 | 24-log.png | /panel/log | admin | Setelah 1–2 aksi |
| 25 | 25-buka-kembali.png | /panel/pengajuan/... | admin | Status Disetujui/Ditolak |
| 26 | 26-informasi.png | /panel/informasi | petugas1 | Seeder 6 informasi |
| 27 | 27-informasi-form.png | /panel/informasi/create | petugas1 | Form + saklar terbit |
| 28 | 28-informasi-portal.png | /informasi | tanpa login | Daftar + filter jenis |
| 29 | 29-pengaturan.png | /panel/pengaturan | admin | Tab identitas + logo |
| 30 | 30-registrasi-tutup.png | /register | tanpa login | Registrasi dimatikan |
| 31 | 31-perbaiki-daftar.png | /pengajuan-saya | warga | Kartu Perlu Perbaikan |
| 32 | 32-perbaiki-form.png | /pengajuan-saya/.../perbaiki | warga | Form + catatan petugas |
