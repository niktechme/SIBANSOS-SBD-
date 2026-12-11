# 01 — Menjalankan Aplikasi SIBANSOS SBD

> Untuk mahasiswa: bagian ini berisi cara menghidupkan aplikasi dari nol sampai bisa dibuka
> di browser. Semua perintah dan akun di bawah diambil dari file kode yang benar-benar ada.

## 1. Deskripsi singkat

SIBANSOS SBD (nama aplikasi di `.env`: `APP_NAME="SIBANSOS SBD"`) adalah aplikasi web
pengajuan bantuan sosial Kabupaten Sumba Barat Daya. Warga mendaftar, mengajukan bantuan
ke program (mis. PKH, BPNT, BLT-DD), mengunggah berkas syarat, lalu memantau status
dengan nomor pengajuan. Petugas/Administrator memverifikasi di panel `/panel`
(dasbor, program, pengajuan, penerima, pengguna, peran, log, laporan).

Sumber kebenaran: `routes/web.php` (51 rute, lihat `php artisan route:list`),
`database/seeders/*`, `composer.json`, `package.json`, `vite.config.js`, `.env`.

## 2. Fitur yang benar-benar ada

| Kelompok | Halaman / aksi | Rute |
|---|---|---|
| Publik | Beranda | `GET /` (`beranda`) |
| Publik | Daftar program, detail per kode | `GET /program`, `GET /program/{program:kode}` |
| Publik | Cek status (form + hasil) | `GET /cek-status`, `POST /cek-status` |
| Akun | Registrasi, login, logout | `GET/POST /register`, `GET/POST /login`, `POST /logout` |
| Warga login | Buat + simpan pengajuan | `GET /pengajuan/buat`, `POST /pengajuan` |
| Warga login | Pengajuan saya + detail | `GET /pengajuan-saya`, `GET /pengajuan-saya/{pengajuan}` |
| Warga login | Unduh bukti (PDF), unduh berkas | `GET /pengajuan-saya/{pengajuan}/bukti`, `GET /berkas/{berkas}` |
| Panel | Dasbor, konfirmasi hapus | `GET /panel`, `GET /panel/konfirmasi-hapus` |
| Panel | Program (tambah/ubah/hapus) | `panel/program.*` |
| Panel | Pengajuan (daftar/detail/ubah status/hapus) | `panel/pengajuan.*` |
| Panel | Penerima (daftar/detail/hapus) | `panel/penerima.*` |
| Panel | Pengguna (tambah/ubah/hapus) | `panel/pengguna.*` |
| Panel | Peran (daftar/ubah) | `panel/peran.*` |
| Panel | Log aktivitas | `GET /panel/log` |
| Panel | Laporan (tampil/PDF/Excel/cetak) | `panel/laporan.*` |

Program contoh dari seeder (`database/seeders/ProgramSeeder.php`): `PKH`, `BPNT`,
`BLTDD` (aktif) dan `BSL` (nonaktif — pendaftaran 2026 ditutup).

## 3. Stack dan versi terpasang

| Komponen | Versi / nilai | Dari mana |
|---|---|---|
| PHP | 8.4.26 | `php -v`, `php artisan about` |
| Laravel | 13.36.0 | `about`, `composer.lock` |
| MySQL | database `sibansos_db` di `127.0.0.1:3306` | `.env` (`DB_CONNECTION=mysql`) |
| Timezone / locale | `Asia/Makassar` / `id` | `about`, `.env` |
| spatie/laravel-permission | 8.3.0 | `composer.lock`, `about` |
| spatie/laravel-activitylog | 5.1.1 | `composer.lock` |
| barryvdh/laravel-dompdf | v3.1.2 | `composer.lock` (bukti PDF + laporan PDF) |
| maatwebsite/excel | 4.0.4 | `composer.lock` (laporan Excel) |
| Node / npm | v24.21.0 / 11.19.0 | `node -v`, `npm -v` (mesin penulis) |
| Vite / laravel-vite-plugin | ^8.0.0 / ^3.1 | `package.json` |
| Tailwind CSS / plugin Vite | ^4.0.0 / ^4.0.0 | `package.json`, `vite.config.js` |
| Alpine.js | ^3.17.4 | `package.json` |
| Pest | v5.3.2 | `composer.lock` |
| APP_URL | `http://localhost:8000` | `.env` |

Syarat di `composer.json`: `"php": "^8.3"`.

## 4. Kebutuhan sistem

- OS: Windows 10/11, Linux, atau macOS.
- PHP **8.3 atau 8.4** + ekstensi umum Laravel (mbstring, openssl, pdo_mysql, fileinfo, gd).
  Cek: `php -v` dan `php -m`.
- **Composer 2** (`composer -V`). Catatan: di mesin penulis perintah `composer`
  tidak tersedia sehingga versi Composer tidak bisa dipastikan dari kode.
- **Node 24 + npm 11** (atau minimal Node 20). Cek: `node -v`, `npm -v`.
- **MySQL 8** berjalan dan bisa diakses (bukan SQLite — `.env` proyek memakai MySQL).
- Git.
- Port `8000` bebas.

## 5. Instalasi berurutan

> Urutan ini mengikuti permintaan tugas dan cocok dengan isi repo.
> Jalankan dari folder proyek.

### Langkah 0 — Clone dan masuk folder

```bash
git clone <url-repo-anda> sibansos
cd sibansos
```

Ganti `<url-repo-anda>` dengan URL Git repo Anda.

### Langkah 1 — Install dependensi PHP

```bash
composer install
```

### Langkah 2 — Install dependensi JS

```bash
npm install
```

### Langkah 3 — Salin `.env`

```bash
cp .env.example .env
# Windows (CMD): copy .env.example .env
```

Perhatian: `.env.example` bawaannya `DB_CONNECTION=sqlite`, sedangkan `.env` proyek
memakai MySQL (`DB_CONNECTION=mysql`, `DB_DATABASE=sibansos_db`). Setelah menyalin,
ubah isi `.env` menjadi MySQL seperti contoh di bawah.

### Langkah 4 — Generate key

```bash
php artisan key:generate
```

### Langkah 5 — Buat database MySQL

Buat database dan user sesuai `.env`:

```sql
CREATE DATABASE sibansos_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'dbuser'@'127.0.0.1' IDENTIFIED BY 'dbuser';
GRANT ALL PRIVILEGES ON sibansos_db.* TO 'dbuser'@'127.0.0.1';
FLUSH PRIVILEGES;
```

Atau versi localhost (pilih salah satu yang cocok dengan MySQL Anda):

```sql
CREATE USER IF NOT EXISTS 'dbuser'@'localhost' IDENTIFIED BY 'dbuser';
GRANT ALL PRIVILEGES ON sibansos_db.* TO 'dbuser'@'localhost';
```

Isi `.env` yang dipakai proyek (`DB_HOST=127.0.0.1`, `DB_PORT=3306`,
`DB_DATABASE=sibansos_db`, `DB_USERNAME=dbuser`, `DB_PASSWORD=dbuser`).
Sesuaikan bila MySQL Anda memakai user `root` tanpa kata sandi.

### Langkah 6 — Migrasi + seeder

```bash
php artisan migrate:fresh --seed
```

Perintah ini menjalankan 15 file di `database/migrations/` (users, cache, jobs,
permission, activity_log, programs, pengajuans, berkas, riwayat_status,
penerima_bantuan, syarat_berkas, dsb.) lalu `DatabaseSeeder`
(`PeranSeeder` → `PenggunaSeeder` → `ProgramSeeder` → `PengajuanSeeder`).

### Langkah 7 — Storage link (bila perlu)

```bash
php artisan storage:link
```

Wajib bila `php artisan about` menulis `public/storage .. NOT LINKED`
(kondisi saat dokumen ini ditulis: **NOT LINKED**). Tanpa ini, berkas publik
yang disajikan lewat `storage` tidak bisa diakses.

### Langkah 8 — Build aset frontend

```bash
npm run build
```

Tanpa ini halaman bisa error `Unable to locate file in Vite manifest`
karena `public/build/manifest.json` belum ada. Untuk coding harian boleh
pakai `npm run dev` sebagai ganti `build`.

### Langkah 9 — Jalankan server

```bash
php artisan serve
```

Buka `http://localhost:8000` (sesuai `APP_URL` di `.env`).

## 6. Menjalankan dari HP lewat jaringan lokal (satu Wi-Fi)

1. Pastikan laptop dan HP tersambung ke **Wi-Fi yang sama**.
2. Cari IP laptop, mis. `192.168.1.10`:
   - Windows: `ipconfig` → lihat IPv4.
   - Linux/macOS: `ip addr` atau `ifconfig`.
3. Jalankan Laravel agar mau diakses dari luar laptop:

   ```bash
   php artisan serve --host=0.0.0.0 --port=8000
   ```

4. Di HP, buka browser ke `http://192.168.1.10:8000` (ganti dengan IP laptop).
5. Bila tidak bisa dibuka: izinkan port 8000 di firewall laptop,
   matikan VPN/proxy, dan pastikan `APP_URL` tidak menghalangi (untuk demo lokal
   cukup pakai IP di atas).
6. Mode dev Vite (`npm run dev`) hanya listen di laptop; untuk demo HP
   jalankan `npm run build` dulu supaya aset terbaca tanpa dev-server.

## 7. Tabel akun demo (dari seeder)

Sumber: `database/seeders/PenggunaSeeder.php` (kata sandi di-hash otomatis oleh
model; teks mentahnya `password`) dan `PeranSeeder.php` (peran + izin).
Setelah `migrate:fresh --seed`, akun ini selalu sama:

| Email | Kata sandi | Peran | Nama |
|---|---|---|---|
| `admin@sibansos.test` | `password` | Administrator | Administrator |
| `petugas1@sibansos.test` | `password` | Petugas | Petugas Satu |
| `petugas2@sibansos.test` | `password` | Petugas | Petugas Dua |
| `warga1@sibansos.test` | `password` | Masyarakat | Marta Lodok |
| `warga2@sibansos.test` | `password` | Masyarakat | Yohanis Malo |
| `warga3@sibansos.test` | `password` | Masyarakat | Maria Deta |
| `warga4@sibansos.test` | `password` | Masyarakat | Petrus Kaka |

Data contoh lain: 4 program (`ProgramSeeder.php`) dan 20 pengajuan contoh
tersebar di status Diajukan / DalamVerifikasi / PerluPerbaikan / Disetujui /
Ditolak (`PengajuanSeeder.php`).

## 8. Masalah umum dan solusinya

| Gejala | Penyebab (terverifikasi) | Solusi |
|---|---|---|
| `SQLSTATE[HY000] [2002] Connection refused` saat `migrate` / `migrate:status` | MySQL tidak jalan atau host/user salah (dialami saat menulis dokumen: MySQL `127.0.0.1:3306` mati) | Nyalakan MySQL; cek `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` di `.env`; tes `mysql -h 127.0.0.1 -u dbuser -p sibansos_db` |
| `public/storage .. NOT LINKED` (`php artisan about`) | Belum `storage:link` | `php artisan storage:link` |
| `Unable to locate file in Vite manifest` / halaman tanpa CSS | Belum `npm run build` | `npm run build` (atau `npm run dev` saat coding) |
| `No application encryption key has been specified` | `.env` belum ada / belum `key:generate` | `cp .env.example .env && php artisan key:generate` |
| Login demo gagal | Belum seeding atau salah ketik | `php artisan migrate:fresh --seed`, lalu pakai tabel akun §7 persis (huruf kecil) |
| `419 Page Expired` saat submit | Sesi kadaluarsa / cache config lama | Refresh halaman, `php artisan config:clear`, pastikan tabel `sessions` ada (hasil migrasi) |
| `429 Too Many Requests` saat login/register/cek | Kena throttle: login/register `throttle:5,1`, simpan pengajuan `throttle:10,1` (`routes/web.php`) | Tunggu 1 menit, ulangi pelan-pelan |
| HP tidak bisa buka server laptop | Serve hanya listen `127.0.0.1` atau firewall menutup | `php artisan serve --host=0.0.0.0 --port=8000` + buka port 8000 |
| `composer` tidak dikenal | Composer belum terinstal (terjadi di mesin penulis) | Install Composer 2 dari getcomposer.org, lalu `composer install` ulang |
| Kolom tabel kurang setelah pull terbaru | Migrasi baru belum jalan | `php artisan migrate` (atau `migrate:fresh --seed` untuk data demo) |
