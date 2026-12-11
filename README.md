# SIBANSOS SBD — Sistem Informasi Bantuan Sosial Sumba Barat Daya

Aplikasi web untuk pengajuan bantuan sosial secara daring di Kabupaten Sumba Barat Daya:
warga membuat akun, memilih program bantuan, mengisi formulir + mengunggah berkas,
memantau status lewat nomor pengajuan, sedangkan Petugas/Administrator memverifikasi
pengajuan, menetapkan penerima, dan mencetak laporan.penga

Dokumentasi lengkap ada di folder `docs/` (Bahasa Indonesia, untuk mahasiswa skripsi):

- `docs/01-menjalankan-aplikasi.md` — instalasi, akun demo, masalah umum
- `docs/02-arsitektur.md` — struktur, ERD, alur status, peran, keamanan
- `docs/03-panduan-pengguna.md` — panduan per peran + daftar 25 screenshot
- `docs/04-bahan-skripsi.md` — modul, diagram UML, kebutuhan, Black Box
- `docs/05-persiapan-sidang.md` — 25 Q&A, demo 10 menit, batasan
- `docs/06-ekspor.md` — PDF/DOCX + render Mermaid

## Fitur (sesuai `routes/web.php` yang ada)

Portal publik (tanpa login):

- Beranda `/` (`beranda`)
- Daftar program `/program` dan detail `/program/{kode}` (`program.index`, `program.show`)
- Cek status publik `/cek-status` GET + POST (`cek-status.show`, `cek-status.lookup`)

Akun (registrasi/login):

- `/register`, `/login`, `/logout` (`register`, `login`, `logout`)

Warga yang sudah login (`auth`):

- Buat pengajuan `/pengajuan/buat` + simpan `/pengajuan` (`pengajuan.buat`, `pengajuan.simpan`)
- Daftar pengajuan sendiri `/pengajuan-saya` (`pengajuan.milik`)
- Detail `/pengajuan-saya/{pengajuan}` (`pengajuan.lihat`)
- Unduh bukti `/pengajuan-saya/{pengajuan}/bukti` (`pengajuan.bukti`)
- Unduh berkas `/berkas/{berkas}` (`berkas.unduh`)

Panel Petugas/Administrator (`/panel`, middleware `auth` + `role:Administrator|Petugas`):

- Dasbor `/panel` (`panel.dashboard`), konfirmasi hapus (`panel.konfirmasi-hapus`)
- Program CRUD (`panel.program.*`, izin `program.kelola`)
- Pengajuan: daftar, detail, ubah status (PATCH), hapus (`panel.pengajuan.*`, izin `pengajuan.kelola`)
- Penerima: daftar, detail, hapus (`panel.penerima.*`, izin `penerima.kelola`)
- Pengguna CRUD (`panel.pengguna.*`, izin `pengguna.kelola`)
- Peran: daftar, edit, update (`panel.peran.*`, izin `peran.kelola`)
- Log aktivitas (`panel.log.index`, izin `log.lihat`)
- Laporan: tampil, PDF, Excel, cetak (`panel.laporan.*`, izin `laporan.lihat`)

## Stack dan versi terpasang (terverifikasi)

Diambil dari `php artisan about`, `composer.lock`, `package.json`, `php -v`, `node -v`:

- PHP **8.4.26** (`php -v`, `about`)
- Laravel Framework **v13.36.0** (`about`, `composer.lock`)
- Database: **MySQL** — `DB_DATABASE=sibansos_db`, host `127.0.0.1:3306` (file `.env`); driver lain: session `database`, cache `database`, queue `database`, mail `log`, broadcast `log`
- Timezone **Asia/Makassar**, locale **id** (`php artisan about`, `config/app.php`, `.env`)
- `spatie/laravel-permission` **8.3.0**, `spatie/laravel-activitylog` **5.1.1**, `barryvdh/laravel-dompdf` **v3.1.2**, `maatwebsite/excel` **4.0.4**, `laravel/tinker` **v3.0.2** (`composer.lock`)
- Node **v24.21.0**, npm **11.19.0** (hasil `node -v` / `npm -v` di mesin ini)
- `vite` **^8.0.0**, `laravel-vite-plugin` **^3.1**, `tailwindcss` **^4.0.0** + `@tailwindcss/vite` **^4.0.0** (`package.json`, `vite.config.js`)
- `alpinejs` **^3.17.4** (`package.json`)
- Testing: `pestphp/pest` **v5.3.2** (`composer.lock`)
- APP_URL default `http://localhost:8000` (`.env`, `.env.example`)

## Menjalankan cepat (ringkas)

Butuh: PHP 8.3+, Composer 2, Node 24 + npm 11, MySQL 8, Git.

```bash
git clone <url-repo> sibansos
cd sibansos
composer install
npm install
cp .env.example .env   # di Windows: copy .env.example .env
php artisan key:generate
# buat database MySQL: sibansos_db (lihat docs/01)
php artisan migrate:fresh --seed
php artisan storage:link
npm run build
php artisan serve
```

Buka `http://localhost:8000`. Akun demo kata sandi semua `password` —
lihat tabel di `docs/01-menjalankan-aplikasi.md`.

## Catatan kamera-database

- `php artisan migrate:status` di mesin dokumentasi GAGAL dengan `SQLSTATE[HY000] [2002] Connection refused`
  karena MySQL `127.0.0.1:3306` tidak berjalan saat dokumen ditulis. Ini masalah lingkungan, bukan bug kode.
- `php artisan about` melaporkan `public/storage .. NOT LINKED` — jalankan `php artisan storage:link`.
