# 02 — Arsitektur SIBANSOS SBD

> Semua isi diambil dari kode yang ada. Bila suatu alasan tidak tertulis di kode,
> ditulis sebagai "terbaca dari kode", bukan kutipan dokumen desain.

## 1. Struktur folder penting dan fungsinya

| Path | Fungsi (terbaca dari isi file) |
|---|---|
| `routes/web.php` | Satu-satunya definisi rute web (51 rute). Portal publik, grup `auth` warga, grup `panel` (`auth` + `role:Administrator\|Petugas`). |
| `app/Http/Controllers/Portal/` | `BerandaController`, `ProgramPublikController`, `CekStatusController`, `PengajuanPublikController`, `BuktiController` — halaman publik + milik warga. |
| `app/Http/Controllers/Panel/` | `DashboardController`, `ProgramController`, `PengajuanController`, `PenerimaController`, `PenggunaController`, `PeranController`, `LogController`, `LaporanController`, `BerkasController`, `KonfirmasiHapusController` — panel petugas/admin. |
| `app/Http/Controllers/Auth/` | `LoginController`, `RegisterController` — login/logout/register + catatan activity log masuk/keluar/daftar. |
| `app/Http/Requests/` | Validasi: `Portal/PengajuanStoreRequest`, `Portal/CekStatusRequest`, `Auth/LoginRequest`, `Auth/RegisterRequest`, `Panel/UbahStatusRequest`, `Panel/ProgramRequest`, `Panel/PenggunaRequest`, `Panel/PeranRequest`. |
| `app/Models/` | `User`, `Program`, `SyaratBerkas`, `Pengajuan`, `BerkasPengajuan`, `RiwayatStatus`, `PenerimaBantuan` (lihat §2–§3). |
| `app/Enums/` | `StatusPengajuan` — 5 status + label (lihat §4). |
| `app/Policies/` + `app/Providers/AppServiceProvider.php` | `PengajuanPolicy`, `ProgramPolicy`, `BerkasPengajuanPolicy`, `PenerimaBantuanPolicy`, `UserPolicy`, didaftarkan via `Gate::policy()`. |
| `app/Support/` | Helper kecil: `NikHelper`, `TransisiStatus`, `InteraksiTabel` (trait tabel server-side), `ModulIzin`, `NomorPengajuan` ada di `app/Services/`, plus `Tanggal`, `AmbangSla`, `ArahPeran`, `UkuranBerkas`, `NormalisasiTeks`. |
| `app/Services/NomorPengajuan.php` | Pembuat nomor `BS-TAHUN-KODE-URUT5` (dipanggil di `PengajuanPublikController@store`). |
| `app/Exports/LaporanPengajuanExport.php` | Bentuk baris laporan Excel (maatwebsite/excel). |
| `resources/views/portal/` | Blade publik: `beranda`, `program-index`, `program-show`, `cek-status`, `cek-status-hasil`, `pengajuan-buat`, `pengajuan-milik`, `pengajuan-lihat`, `bukti-pdf`. |
| `resources/views/panel/` | Blade panel: `dashboard`, `program/`, `pengajuan/`, `penerima/`, `pengguna/`, `peran/`, `log/`, `laporan/`. |
| `resources/views/layouts/` | `publik.blade.php`, `panel.blade.php` (kerangka). |
| `resources/views/components/` | `ui/*` (badge-status, card, input, linimasa, …) dan `panel/*` (tabel, th-sort, toolbar, paginasi, tabs, modal, …). |
| `resources/js/` | `app.js` (hanya Alpine.js + 2 modul lokal: `panel-sidebar`, `wizard`), tanpa framework SPA. |
| `database/migrations/` | 15 file migrasi (lihat §2–§3). |
| `database/seeders/` | `PeranSeeder`, `PenggunaSeeder`, `ProgramSeeder`, `PengajuanSeeder` (dipanggil `DatabaseSeeder`). |
| `database/factories/` | Factory `User`, `Program`, `SyaratBerkas`, `Pengajuan`, `BerkasPengajuan`, `RiwayatStatus`, `PenerimaBantuan` (dipakai seeder + tes). |
| `config/filesystems.php` | Definisi disk `berkas` privat (lihat §6). |
| `tests/` | Uji Pest (dipakai di Bagian 4). |

Pola yang dipakai: **MVC Laravel klasik + Blade server-render**. Controller tipis,
aturan bisnis di Form Request (`authorize` + `rules`), Support (`TransisiStatus`,
`NikHelper`), dan Policy. Tidak ada `filament/*` atau `livewire/*` di
`composer.json` maupun `package.json`; tidak ada Inertia — murni Blade + Alpine.

## 2. ERD dari migration yang ada

```mermaid
erDiagram
    users ||--o{ pengajuans : "membuat (user_id, nullOnDelete)"
    users ||--o{ riwayat_statuses : "mencatat (user_id)"
    users ||--o{ penerima_bantuans : "menetapkan (ditetapkan_oleh)"
    programs ||--o{ syarat_berkas : "memiliki"
    programs ||--o{ pengajuans : "dituju"
    programs ||--o{ penerima_bantuans : "diterima"
    pengajuans ||--o{ berkas_pengajuans : "melampirkan"
    pengajuans ||--o{ riwayat_statuses : "mencatat"
    pengajuans ||--o| penerima_bantuans : "menjadi (1-1, unik)"
    users }|--|{ roles : "spatie model_has_roles"
    roles }|--|{ permissions : "spatie role_has_permissions"

    users {
        bigint id PK
        string name
        string email UK
        string password
        timestamp email_verified_at
    }
    programs {
        bigint id PK
        string kode UK
        string nama
        text deskripsi
        text syarat_kelayakan
        json dokumen_wajib
        text persyaratan
        text prosedur
        date tanggal_mulai
        date tanggal_selesai
        boolean is_aktif
    }
    syarat_berkas {
        bigint id PK
        bigint program_id FK
        string nama
        boolean wajib
        string jenis_berkas
        int urutan
    }
    pengajuans {
        bigint id PK
        string nomor UK
        bigint user_id FK
        bigint program_id FK
        string nama_lengkap
        text nik_encrypted
        char nik_terakhir
        string no_kk
        text alamat
        string desa
        string kecamatan
        string status
    }
    berkas_pengajuans {
        bigint id PK
        bigint pengajuan_id FK
        string jenis
        string path_privat
        string mime
        int ukuran_byte
    }
    riwayat_statuses {
        bigint id PK
        bigint pengajuan_id FK
        string dari_status
        string ke_status
        bigint user_id FK
        text catatan
    }
    penerima_bantuans {
        bigint id PK
        bigint pengajuan_id UK_FK
        bigint program_id FK
        string periode
        bigint ditetapkan_oleh FK
    }
```

Catatan: kolom `persyaratan` di `programs` dibuat di migrasi awal lalu
**dihapus** oleh `2026_10_14_112719_drop_persyaratan_from_programs_table.php`
(setelah dimigrasi ke `syarat_berkas`). Tabel Spatie (`roles`, `permissions`,
`model_has_roles`, `role_has_permissions`, `model_has_permissions`) berasal dari
`2026_10_14_004356_create_permission_tables.php`; `activity_log` dari
`2026_10_14_004403_create_activity_log_table.php`; `users`/`sessions`/
`password_reset_tokens` dari `0001_01_01_000000_*`; `cache`/`jobs` dari dua
migrasi bawaan Laravel.

## 3. Kamus data singkat per tabel

Tipe di bawah adalah tipe **migration** (`string` = VARCHAR, `text` = TEXT).

### `users` (+ `sessions`, `password_reset_tokens`)

| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | bigint PK | — |
| `name` | string | Nama tampilan (Seeder: nama warga Sumba) |
| `email` | string unique | Login; dipakai demo `*@sibansos.test` |
| `email_verified_at` | timestamp nullable | Tidak dipakai alur verifikasi email (tidak ada MustVerifyEmail di `User.php`) |
| `password` | string (cast `hashed`) | `User.php` — bcrypt |
| `remember_token` | string nullable | Bawaan Laravel |

### `programs`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `kode` | string(10) unique | `PKH`, `BPNT`, `BLTDD`, `BSL`; dipakai di nomor pengajuan |
| `nama` | string(120) | Nama panjang program |
| `deskripsi` | text | Tampil di portal |
| `syarat_kelayakan` | text nullable | Ditambah `..._add_syarat_kelayakan_...` |
| `dokumen_wajib` | json nullable | Warisan lama (`ktp`,`kk`,…) — digantikan `syarat_berkas`, masih diisi seeder |
| `prosedur` | text | Langkah yang tampil di portal |
| `tanggal_mulai/selesai` | date nullable | Seeder: awal–akhir tahun berjalan |
| `is_aktif` | boolean (index) | Hanya aktif yang bisa diajukan (`PengajuanStoreRequest`: `exists ... where is_aktif true`) |
| softDeletes | — | `Program.php` pakai `SoftDeletes` |

### `syarat_berkas`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `program_id` | FK cascadeOnDelete | Milik program; relasi `Program::syaratBerkas()` urut `urutan` |
| `nama` | string(80) | `KTP`, `Kartu Keluarga`, `SKTM`, `Foto rumah` (Seeder `BERKAS_BAKU`) |
| `wajib` | boolean | Menentukan `required/nullable` saat unggah |
| `jenis_berkas` | string(20) | `dokumen_atau_gambar` (JPG/PNG/PDF) atau `gambar_saja` (JPG/PNG); konstanta di `SyaratBerkas.php` |
| `urutan`/`keterangan` | smallint/string nullable | Urutan tampil + catatan |

### `pengajuans`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `nomor` | string(30) unique nullable | Format `BS-TAHUN-KODE-URUT5` (`NomorPengajuan::tetapkan`) |
| `user_id` | FK nullable, nullOnDelete | Pemohon; hapus user → pengajuan yatim (tidak ikut hapus) |
| `program_id` | FK restrictOnDelete | Program yang dituju; program ber-pengajuan tidak bisa dihapus paksa |
| `nama_lengkap` | string(120) | — |
| `nik` | text, cast `encrypted` | **Terenkripsi APP_KEY** (`Pengajuan.php::casts`). Komentar migrasi: "Terenkripsi (cast encrypted)" |
| `nik_terakhir` | char(4), index | 4 digit terakhir plain — **satu-satunya** bagian NIK untuk cek status publik |
| `no_kk` | string(20) nullable | Validasi `digits:16` (wajib diisi saat form) |
| `tempat_lahir`, `tanggal_lahir`, `alamat`, `desa`, `kecamatan`, `no_hp`, `anggota_keluarga`, `penghasilan_bulanan`, `alasan` | campuran | Data pemohon; `tanggal_lahir` cast `date` |
| `status` | string(20), default `diajukan`, index | Cast enum `StatusPengajuan` |
| softDeletes | — | `Pengajuan.php` pakai `SoftDeletes` |

### `berkas_pengajuans`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `pengajuan_id` | FK cascadeOnDelete | Hapus pengajuan → berkas DB ikut hapus |
| `jenis` | string(30) | Nama syarat (`KTP`, …); index gabungan `(pengajuan_id, jenis)` |
| `nama_file` | string(160) | Nama asli unggahan |
| `path` | string(220) | Path relatif di disk privat `berkas` (`{id}/syarat-{syarat_id}.{ext}`) |
| `mime` | string(80) | `getMimeType()` saat simpan |
| `ukuran_byte` | unsigned int | `getSize()` saat simpan |

### `riwayat_statuses`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `pengajuan_id` | FK cascadeOnDelete | — |
| `dari_status` | string(20) nullable | `null` = status awal saat dibuat |
| `ke_status` | string(20) | Keduanya cast enum `StatusPengajuan` (`RiwayatStatus.php`) |
| `user_id` | FK nullable, nullOnDelete | Pelaku: pemohon (baris pertama) atau petugas/admin |
| `catatan` | text nullable | Wajib pada kondisi tertentu (lihat §4) |

### `penerima_bantuans`

| Kolom | Tipe | Keterangan |
|---|---|---|
| `pengajuan_id` | FK unique, cascadeOnDelete | **1 pengajuan → maks 1 baris penerima**. Komentar migrasi: "Turunan pengajuan disetujui, bukan input terpisah" |
| `program_id` | FK restrictOnDelete | — |
| `periode` | string(10) | Tahun, mis. `2026` (`PengajuanController@ubahStatus`, `PengajuanSeeder`) |
| `ditetapkan_oleh` | FK users nullable, nullOnDelete | Petugas/admin yang menyetujui |
| `keterangan` | text nullable | — |
| softDeletes | — | — |

### `activity_log` (Spatie)

| Kolom | Tipe | Keterangan |
|---|---|---|
| `log_name`, `description`, `subject_*` (morph), `event`, `causer_*` (morph), `attribute_changes` (json), `properties` (json) | campuran | Ditulis via `activity()->...->log('...')` di controller (lihat §4–§5) |

## 4. Alur status pengajuan

Sumber: `app/Enums/StatusPengajuan.php` (5 nilai), `app/Support/TransisiStatus.php`
(aturan pindah), `app/Http/Requests/Panel/UbahStatusRequest.php` (siapa boleh +
syarat catatan), `app/Http/Controllers/Panel/PengajuanController@ubahStatus`
(efek samping).

```mermaid
stateDiagram-v2
    [*] --> Diajukan : warga submit (PengajuanPublikController@store)
    Diajukan --> DalamVerifikasi : petugas/admin (izin pengajuan.verifikasi)
    Diajukan --> Ditolak : petugas/admin (wajib catatan)
    DalamVerifikasi --> PerluPerbaikan : petugas/admin (wajib catatan)
    DalamVerifikasi --> Ditolak : petugas/admin (wajib catatan)
    DalamVerifikasi --> Disetujui : petugas/admin → buat penerima_bantuans
    PerluPerbaikan --> DalamVerifikasi : petugas/admin (warga tidak mengubah status; hanya petugas yang memindahkan kembali)
    PerluPerbaikan --> Ditolak : petugas/admin (wajib catatan)
    Disetujui --> DalamVerifikasi : HANYA Administrator (buka kembali, wajib catatan)
    Ditolak --> DalamVerifikasi : HANYA Administrator (buka kembali, wajib catatan)
    Disetujui --> [*]
    Ditolak --> [*]
    note right of Disetujui : Status akhir terkunci;\nTransisiStatus::dari() = []\nUbahStatusRequest izinkan\nAdministrator → dalam_verifikasi
```

### Siapa boleh mengubah

| Aksi | Syarat (kode) |
|---|---|
| Ubah status biasa | `UbahStatusRequest::authorize()` = harus punya izin `pengajuan.verifikasi`. Tujuan harus ada di `TransisiStatus::dari(status_saat_ini)` else `ke_status.in` gagal. |
| Buka kembali final (`disetujui`/`ditolak` → `dalam_verifikasi`) | Hanya `Administrator` (`UbahStatusRequest::authorize()` baris 23–25 + `rules()` baris 36–37). |
| Warga | **Tidak bisa** mengubah status. `PengajuanPolicy::update()` hanya `true` untuk pemilik saat `perlu_perbaikan` (dipakai untuk unggah ulang berkas, bukan ganti status). Tombol status hanya ada di `panel/pengajuan/show`. |
| Pembuatan awal | Warga login (`PengajuanPublikController@store` + `PengajuanStoreRequest::authorize()` via `can('create', Pengajuan)`). Status selalu `Diajukan`. |

### Apa yang tercatat setiap perubahan

1. **`riwayat_statuses`** — satu baris per perubahan (`PengajuanController@ubahStatus` baris 93–99 + `PengajuanPublikController@store` baris 111–117):
   `pengajuan_id`, `dari_status` (null untuk baris pertama), `ke_status`,
   `user_id` pelaku, `catatan` (wajib saat minta perbaikan / menolak / membuka kembali — `UbahStatusRequest::rules()`).
2. **`activity_log`** — `activity()->performedOn($pengajuan)->log('status X menjadi Y')`
   (`PengajuanController` baris 112). Juga: `membuat pengajuan`, `menghapus pengajuan`,
   `membuat/mengubah/menghapus program`, `mengubah daftar berkas program`,
   `membuat/mengubah/menghapus pengguna`, `mengubah hak akses peran`,
   `menghapus penerima`, `masuk/keluar/mendaftar`, unduh/cetak laporan.
   Dibaca di `panel/log` (`LogController`, izin `log.lihat`).
3. **`penerima_bantuans`** — hanya saat menjadi `Disetujui`: `firstOrCreate`
   (`pengajuan_id` unik) dengan `program_id`, `periode` tahun berjalan,
   `ditetapkan_oleh`. Saat `destroy`, penerima ikut dihapus dulu
   (`PengajuanController@destroy`).

## 5. Matriks peran dan izin

Sumber izin: `database/seeders/PeranSeeder.php::IZIN` (9 izin).
Sumber peran: `PeranSeeder::run()` + `PenggunaSeeder.php`.

| Izin | Administrator | Petugas | Masyarakat |
|---|---|---|---|
| `program.kelola` | ✅ | ✅ | — |
| `informasi.kelola` | ✅ | ✅ | — |
| `pengajuan.kelola` | ✅ | ✅ | — |
| `pengajuan.verifikasi` | ✅ | ✅ | — |
| `penerima.kelola` | ✅ | ✅ | — |
| `laporan.lihat` | ✅ | ✅ | — |
| `pengguna.kelola` | ✅ | — | — |
| `peran.kelola` | ✅ | — | — |
| `log.lihat` | ✅ | — | — |

Catatan dari Policy (`app/Policies/*`, terdaftar di `AppServiceProvider::boot`):

- `PengajuanPolicy`: `viewAny` = `pengajuan.kelola` ATAU peran Masyarakat;
  `view` = kelola ATAU pemilik; `create` = kelola ATAU Masyarakat;
  `update` = kelola ATAU (pemilik + status `perlu_perbaikan`); `delete` = hanya kelola.
- `BerkasPengajuanPolicy`: `view` = kelola ATAU pemilik pengajuan;
  `delete` = kelola ATAU boleh-update pengajuan.
- `PenerimaBantuanPolicy`: `viewAny/view` = kelola ATAU Masyarakat/pemilik;
  **`create`/`update` selalu `false`** (penerima hanya lahir dari persetujuan);
  `delete` = hanya kelola.
- `ProgramPolicy`: lihat bebas (publik, `?User` nullable → `true`); tulis/hapus = `program.kelola`.
- `UserPolicy`: semua butuh `pengguna.kelola`; **`delete` menolak hapus diri sendiri** (`$user->id !== $model->id`).
- Rute juga dikunci ganda: `routes/web.php` — grup panel `role:Administrator|Petugas`
  + `permission:...` per modul; `PengajuanController@index/show` memanggil
  `Gate::authorize('pengajuan.kelola')` walau Policy `view` lebih longgar.

Label Indonesia tiap izin ada di `app/Support/ModulIzin.php`
(mis. `pengajuan.verifikasi` → "Verifikasi pengajuan").

## 6. Keamanan — mekanisme dan lokasi persis

| Mekanisme | Lokasi kode | Cara kerja |
|---|---|---|
| Enkripsi NIK saat simpan | `app/Models/Pengajuan.php::casts()` (`'nik' => 'encrypted'`), kolom `nik` text di migrasi pengajuans | NIK dienkripsi dengan `APP_KEY` sebelum ke MySQL; tanpa key yang sama tidak bisa dibaca. |
| Penyamaran NIK saat tampil | `app/Support/NikHelper::samarkan()`; dipakai di `portal/cek-status-hasil.blade.php`, `portal/pengajuan-lihat.blade.php`, `portal/bukti-pdf.blade.php`, `portal/pengajuan-buat.blade.php` (ringkasan wizard), `app/Exports/LaporanPengajuanExport.php` | `************1234` (semua kecuali 4 terakhir jadi `*`). Panel petugas (`panel/pengajuan/show.blade.php` baris 40) menampilkan `$pengajuan->nik` penuh — sesuai komentar `NikHelper`: "NIK penuh hanya untuk Petugas/Administrator". |
| Kolom `nik_terakhir` untuk cek publik | `PengajuanPublikController@store` (`NikHelper::akhir()`), migrasi `nik_terakhir char(4)` + index | Cek status hanya meminta nomor + 4 digit (`CekStatusRequest`: `nomor` max 30, `nik_akhir` `digits:4`), dicocokkan dengan `hash_equals($pengajuan->nik_terakhir, ...)` di `CekStatusController@lookup`. NIK penuh tidak pernah diminta di form publik. |
| Berkas di disk privat | `config/filesystems.php` disk `berkas` (`storage/app/private/berkas`, `visibility private`), `PengajuanPublikController@store` (`$file->storeAs(..., 'berkas')`) | Tidak ada URL publik langsung; komentar config: "HANYA diakses lewat route terotorisasi". |
| Unduh berkas terotorisasi | `app/Http/Controllers/Panel/BerkasController@unduh`, rute `GET /berkas/{berkas}` dalam grup `auth` | `$this->authorize('view', $berkas)` (`BerkasPengajuanPolicy`) + `abort_unless(exists)` + `response()->file(... inline ...)`. |
| Route terkunci | `routes/web.php` | Portal sensitif + `/berkas/*` di `middleware('auth')`; `/panel/*` di `['auth', 'role:Administrator\|Petugas']` + `permission:...` per grup; login/register di `guest`. |
| Policy terdaftar | `app/Providers/AppServiceProvider::boot()` (`Gate::policy(...)` × 5) | Lihat matriks §5. |
| Rate limiting cek status | `app/Http/Controllers/Portal/CekStatusController@lookup` (`RateLimiter::tooManyAttempts('cek-status:'.$ip, 10)` + `hit(..., 600)`) | Maks 10x per IP per 10 menit; lebih → tampil `terlaluSering`. Tambahan: rute `POST /pengajuan` `throttle:10,1`; login/register `throttle:5,1` (`routes/web.php`); `LoginRequest` juga pakai `RateLimiter` 5x. |
| Validasi MIME + ukuran unggahan | `app/Http/Requests/Portal/PengajuanStoreRequest::rules()` | Per baris `syarat_berkas`: gambar-saja → `mimes:jpg,jpeg,png`, selainnya → `mimes:jpg,jpeg,png,pdf`; selalu `file` + `max:2048` (2 MB). Pesan: "bukan hasil ganti nama". Syarat wajib/opsional mengikuti kolom `syarat_berkas.wajib`. |
| Validasi NIK/KK/HP | `PengajuanStoreRequest` | `nik` + `no_kk` = `digits:16`; `no_hp` regex `^(\+62\|0)8[0-9]{7,12}$`; usia 17–100 tahun (`tanggal_lahir` + closure Carbon). |
| Password + sesi | `app/Models/User.php` (`password` cast `hashed`, hidden), migrasi `sessions` (driver `database`), `LoginRequest` | — |
| Audit | `activity()->...` di 8 controller (lihat §4) + tabel `activity_log` | Log dibaca di `panel/log` (pastinya butuh `log.lihat`). |

## 7. Alasan keputusan teknis (terbaca dari kode)

- **Tanpa Filament dan Livewire — Blade + Alpine saja.** `composer.json`/`package.json`
  tidak memuat keduanya; `resources/js/app.js` komentarnya eksplisit:
  "Ringan: hanya Alpine.js." Interaktivitas (wizard pengajuan 4 langkah,
  sidebar panel, dropdown, modal, tabs) memakai atribut `x-data` Alpine di Blade
  (`portal/pengajuan-buat.blade.php`, `layouts/panel.blade.php`,
  `components/panel/*`). Konsekuensi jujur: tiap interaksi butuh reload halaman
  / submit form biasa; tidak ada reaktivitas server-side ala Livewire.
- **Tabel server-side, bukan DataTables JS.** Trait `app/Support/InteraksiTabel.php`
  mendefinisikan kontrak tunggal `?cari=&sortir=&arah=&per_halaman=10|25|50`
  (whitelist kolom sortir + paginasi `paginate()` + `withQueryString()`).
  Dipakai `PengajuanController`, dan komponen `panel/th-sort`, `toolbar`,
  `paginasi`. Konsekuensi: aman dari injeksi kolom sortir, ringan di browser,
  tetapi tiap cari/sortir = request baru.
- **Spatie Permission, bukan kolom `role` manual.** 9 izin string + 3 peran di
  `PeranSeeder`; cek via `can()`/`role` di rute, request, dan policy sehingga
  peran bisa diubah dari UI (`panel/peran`, `PeranController` + `ModulIzin`).
- **Syarat berkas per program (`syarat_berkas`), bukan config statis.**
  Migrasi `create_syarat_berkas_table` + hapus kolom `persyaratan` lama
  menandakan keputusan: tiap program mengatur sendiri daftar berkas wajib +
  jenis (dokumen/gambar). Form warga (`PengajuanStoreRequest::barisBerkas()`)
  dan form program (`ProgramRequest`, `ProgramController`) membaca tabel ini.
- **NIK terenkripsi + kolom `nik_terakhir`.** Kompromi privasi vs fungsi publik:
  enkripsi penuh di DB, tetapi 4 digit dibuka agar cek status tanpa login tetap
  bisa jalan tanpa mendekripsi massal.
- **Penerima turunan, bukan entitas input.** `penerima_bantuans.pengajuan_id`
  unik + `PenerimaBantuanPolicy::create/update = false` berarti penerima hanya
  lahir dari `Disetujui` — mencegah data penerima fiktif tanpa pengajuan.
- **Dompdf + Maatwebsite Excel untuk bukti/laporan.** `BuktiController`,
  `LaporanController`, `LaporanPengajuanExport` — PDF/Excel di-render server-side,
  tanpa layanan pihak ketiga.
