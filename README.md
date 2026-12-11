# SIBANSOS SBD — Sistem Informasi Bantuan Sosial Sumba Barat Daya

![Laravel](https://img.shields.io/badge/Laravel-13.x-FF2D20?style=flat-square&logo=laravel) ![PHP](https://img.shields.io/badge/PHP-%5E8.3-777BB4?style=flat-square&logo=php) ![Lisensi](https://img.shields.io/badge/Lisensi-MIT-green?style=flat-square)

**SIBANSOS SBD** adalah aplikasi web pengajuan bantuan sosial milik **Dinas Sosial Kabupaten Sumba Barat Daya**. Warga dapat mendaftar, mengajukan bantuan ke program yang dibuka (PKH, BPNT, BLT-DD, dan lainnya), mengunggah berkas persyaratan dari HP, lalu memantau status pengajuannya — tanpa harus bolak-balik ke kantor. Petugas dan administrator memverifikasi pengajuan, menetapkan penerima, dan membuat laporan melalui panel di aplikasi yang sama.

<p align="center">
  <img src="docs/tangkapan/s1-beranda.png" alt="Beranda SIBANSOS SBD: hero Ajukan bantuan, kartu Cek status pengajuan, dan angka layanan" width="920">
</p>

## Fitur Utama

### Untuk Warga (Masyarakat)

- **Pengajuan daring 4 langkah** — isi data diri (NIK 16 angka), pilih program, unggah berkas (KTP, KK, dan syarat lain; foto dari HP otomatis diperkecil sebelum dikirim), periksa ringkasan, lalu kirim dan dapatkan nomor pengajuan.
- **Cek status tanpa login** — cukup nomor pengajuan + 4 digit terakhir NIK, langsung tampil linimasa (*timeline*) perjalanan pengajuan beserta catatan petugas.
- **Pengajuan Saya** — daftar pengajuan milik sendiri, detail, unduh **bukti PDF resmi**, dan bagikan nomor pengajuan via **WhatsApp**.
- **Perbaikan berkas** — bila petugas meminta perbaikan, warga melengkapi berkas yang diminta pada pengajuan yang sama (bukan membuat pengajuan baru) lalu mengirim ulang.
- **Informasi & jadwal pelayanan** — pengumuman, jadwal penyaluran, dan panduan resmi dari Dinas Sosial.

### Untuk Petugas & Administrator

- **Dasbor antrean (Meja Kerja Verifikator)** — pengajuan yang perlu ditindak ditampilkan paling atas, lengkap dengan penanda pengajuan yang **melewati batas SLA**.
- **Verifikasi & keputusan** — periksa data pemohon dan pratinjau berkas, lalu setujui / minta perbaikan / tolak. Status final hanya bisa dibuka kembali oleh Administrator.
- **Penanda kemungkinan ganda** — sistem menandai pengajuan yang berpotensi ganda untuk ditinjau petugas, dan **menolak otomatis** pengajuan kedua dengan NIK yang sama pada program/kelompok bantuan yang sama dalam periode yang sama.
- **Penerima otomatis** — pengajuan yang disetujui otomatis masuk daftar penerima bantuan; tidak diinput manual.
- **Kelola program & syarat berkas** — termasuk periode, kelompok bantuan, dan daftar berkas wajib per program.
- **Laporan pimpinan** — saring per periode/program/status, lalu unduh **PDF**, **Excel**, atau **cetak**. Setiap unduhan tercatat di log.
- **Pengguna, peran & hak akses** — atur akun petugas dan izin per peran (Spatie Permission).
- **Log aktivitas** — jejak audit siapa melakukan apa dan kapan.
- **Pengaturan dinamis** — nama instansi, logo, penandatangan laporan, ambang SLA, batas ukuran berkas, nomor bantuan, dan saklar pendaftaran — berlaku langsung ke portal dan PDF.

### Keamanan & Privasi

- **NIK terenkripsi** di database dan dicocokkan lewat *blind index* (HMAC) — NIK tidak pernah tersimpan sebagai teks biasa dan tidak muncul di log aktivitas.
- NIK tampil **tertentang sebagian** (`************1234`) untuk warga; hanya petugas panel yang melihat NIK penuh.
- Berkas warga disimpan di **penyimpanan privat** dan hanya bisa diunduh oleh yang berhak.
- Login, registrasi, dan pengajuan dibatasi **throttle** (anti brute-force), formulir dilindungi CSRF, dan seluruh perubahan status tercatat di riwayat + log aktivitas.

## Tangkapan Layar

### Portal publik & warga

<p align="center"><b>Daftar program bantuan</b> — status Dibuka/Ditutup dan syarat tiap program</p>
<p align="center"><img src="docs/tangkapan/d-program.png" alt="Daftar program bantuan PKH, BPNT, BLT-DD, BSL" width="860"></p>

<p align="center"><b>Cek Status tanpa login</b> — nomor pengajuan + 4 digit terakhir NIK</p>
<p align="center"><img src="docs/tangkapan/d-cek-status.png" alt="Formulir Lacak pengajuan Anda" width="860"></p>

<p align="center"><b>Pengajuan Saya</b> — status tiap pengajuan dan tombol Perbaiki bila diminta petugas</p>
<p align="center"><img src="docs/tangkapan/d-pengajuan-saya.png" alt="Daftar pengajuan saya milik warga" width="860"></p>

<p align="center"><b>Tampilan HP (responsif)</b></p>
<p align="center"><img src="docs/tangkapan/qa-beranda-360.png" alt="Beranda SIBANSOS SBD di layar HP" width="280"></p>

### Panel petugas & administrator

<p align="center"><b>Dasbor / Meja kerja verifikator</b> — antrean perlu ditindak dan penanda Melewati SLA</p>
<p align="center"><img src="docs/tangkapan/s4-dashboard.png" alt="Dasbor panel petugas: antrean perlu ditindak dan tren 6 bulan" width="860"></p>

<p align="center"><b>Detail verifikasi</b> — data pemohon, pratinjau berkas, penanda kemungkinan ganda, dan aksi ubah status</p>
<p align="center"><img src="docs/tangkapan/s5-detail.png" alt="Detail pengajuan dengan banner kemungkinan ganda dan panel Aksi verifikasi" width="860"></p>

<p align="center"><b>Daftar penerima bantuan</b> — lahir otomatis dari persetujuan</p>
<p align="center"><img src="docs/tangkapan/d-penerima.png" alt="Tabel penerima bantuan per program dan periode" width="860"></p>

<p align="center"><b>Laporan Pengajuan</b> — saringan periode/program/status dan ekspor PDF/Excel/Cetak</p>
<p align="center"><img src="docs/tangkapan/s6-laporan.png" alt="Halaman laporan dengan ringkasan jumlah per status" width="860"></p>

## Alur Singkat

**Warga:** Daftar akun → isi formulir 4 langkah → unggah berkas → kirim & simpan nomor pengajuan → pantau di Cek Status / Pengajuan Saya → lengkapi perbaikan bila diminta → terima keputusan (disetujui = masuk daftar penerima).

**Petugas:** Buka dasbor antrean → periksa detail & berkas → setujui / minta perbaikan / tolak (selalu dengan catatan) → pantau rekap di Laporan.

## Teknologi

| Komponen | Teknologi |
|---|---|
| Backend | PHP ^8.3, Laravel 13 |
| Frontend | Blade, Tailwind CSS 4, Vite 8, Alpine.js |
| Database | MySQL (produksi) / SQLite (pengembangan) |
| Hak akses | spatie/laravel-permission |
| Log aktivitas | spatie/laravel-activitylog |
| PDF | barryvdh/laravel-dompdf (bukti pengajuan, laporan, panduan) |
| Excel | maatwebsite/excel (ekspor laporan) |
| Pengujian | Pest (121 test) |

## Menjalankan Secara Lokal

Prasyarat: PHP ^8.3, Composer 2, Node.js 20+, dan MySQL 8 bila memakai database MySQL (default `.env.example` memakai SQLite sehingga bisa langsung dicoba).

```bash
git clone https://github.com/niktechme/SIBANSOS-SBD-.git sibansos
cd sibansos

composer install
npm install

cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate

php artisan migrate:fresh --seed
php artisan storage:link
npm run build

php artisan serve
# Buka http://localhost:8000
```

> Untuk MySQL, sesuaikan `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env` (contoh lengkap ada di `.env.production.example`). **Jangan mengganti `APP_KEY` setelah data terisi** — NIK terenkripsi dan indeks anti-ganda bergantung padanya.

### Akun Demo (dari seeder)

Kata sandi semua akun demo di bawah adalah `password`. Ini hanya untuk pengembangan/demo lokal — ganti sebelum dipakai sungguhan.

| Email | Peran | Nama |
|---|---|---|
| `admin@sibansos.test` | Administrator | Administrator |
| `petugas1@sibansos.test` | Petugas | Petugas Satu |
| `petugas2@sibansos.test` | Petugas | Petugas Dua |
| `warga1@sibansos.test` | Masyarakat | Marta Lodok |
| `warga2@sibansos.test` | Masyarakat | Yohanis Malo |
| `warga3@sibansos.test` | Masyarakat | Maria Deta |
| `warga4@sibansos.test` | Masyarakat | Petrus Kaka |

Seeder juga membuat 4 program contoh (PKH, BPNT, BLT-DD aktif; BSL nonaktif) dan 20 pengajuan contoh di berbagai status.

### Perintah Berguna

```bash
php artisan test          # menjalankan seluruh test suite
php artisan demo:pdf      # membuat ulang docs/demo-sibansos-awam.pdf
php artisan panduan:pdf   # membuat ulang docs/panduan-sibansos-sbd.pdf
```

## Struktur Folder

```
app/                  Controller, Model, Request, Policy, Service (CegahGanda), Support
config/               Konfigurasi aplikasi
database/             Migrasi, factory, dan seeder
docs/                 Dokumentasi lengkap + tangkapan layar (docs/tangkapan)
resources/views/      Blade: portal/ (publik+warga), panel/ (petugas/admin), panduan/ (PDF)
routes/web.php        Seluruh rute web
tests/                Test suite Pest (Feature & Unit)
```

## Dokumentasi Lengkap

Folder [`docs/`](docs/) berisi dokumentasi Bahasa Indonesia yang lebih mendalam:

- [`docs/01-menjalankan-aplikasi.md`](docs/01-menjalankan-aplikasi.md) — instalasi langkah demi langkah, akun demo, dan solusi masalah umum
- [`docs/02-arsitektur.md`](docs/02-arsitektur.md) — arsitektur, ERD, alur status, peran & izin, keamanan
- [`docs/03-panduan-pengguna.md`](docs/03-panduan-pengguna.md) — panduan pengguna per peran
- [`docs/demo-sibansos-awam.pdf`](docs/demo-sibansos-awam.pdf) — panduan demo awam (PDF, dengan tangkapan layar)
- [`docs/panduan-sibansos-sbd.pdf`](docs/panduan-sibansos-sbd.pdf) — panduan pengguna lengkap (PDF)
- [`docs/04-bahan-skripsi.md`](docs/04-bahan-skripsi.md), [`docs/05-persiapan-sidang.md`](docs/05-persiapan-sidang.md), [`docs/07-kesesuaian-proposal.md`](docs/07-kesesuaian-proposal.md), [`docs/pengujian.md`](docs/pengujian.md) — bahan akademik & pengujian

## Lisensi

MIT — lihat `composer.json`.
