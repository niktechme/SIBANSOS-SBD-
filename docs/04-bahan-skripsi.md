# 04 — Bahan Skripsi SIBANSOS SBD

> Sumber: `routes/web.php`, controller/request/policy/enum yang dirujuk,
> `docs/pengujian.md` (121 tes: 75 awal + 46 tambahan; menunggu verifikasi
> `php artisan test --compact` di mesin ber-DB — SQLite dulu, lalu MySQL
> `sibansos_test`), dan file tes `tests/Feature/*`.

## 1. Pemetaan 8 modul proposal ke fitur nyata

| Modul | Fitur nyata | Rute | Class utama | Status |
|---|---|---|---|---|
| 1. Autentikasi & akun | Login 3 peran, register Masyarakat, brute-force block, profil peran | `/login`, `/register`, `/logout` | `LoginController`, `RegisterController`, `LoginRequest`, `ArahPeran` | Lengkap |
| 2. Program bantuan | CRUD + berkas wajib per program, kelompok bantuan, daftar publik | `/program*`, `/panel/program*` | `ProgramController`, `ProgramPublikController`, `ProgramRequest` | Lengkap |
| 3. Pengajuan | Wizard 4 langkah, cegah ganda (blind index), perbaiki (`perlu_perbaikan`→`dalam_verifikasi`), bukti PDF | `/pengajuan/buat`, `POST /pengajuan`, `/pengajuan-saya*` | `PengajuanPublikController`, `PengajuanStoreRequest`, `PerbaikiRequest`, `CegahGanda`, `NikHelper` | Lengkap |
| 4. Verifikasi & status | Ubah status bertahap + kunci baris, catatan wajib, buka-kembali final khusus Admin, cek publik + rate limit | `/panel/pengajuan*`, `/cek-status` | `PengajuanController`, `UbahStatusRequest`, `TransisiStatus`, `CekStatusController` | Lengkap |
| 5. Penerima | Terbentuk dari persetujuan, batal hanya via buka-kembali (arsip otomatis), daftar + filter | `/panel/penerima*` | `PenerimaController`, `PenerimaBantuanPolicy` | Lengkap |
| 6. Informasi pelayanan | CRUD + filter + status tayang, daftar/filter publik, 3 terbaru di beranda, jadwal di detail program | `/informasi*`, `/panel/informasi*` | `InformasiController`, `InformasiPublikController`, `InformasiRequest` | Lengkap |
| 7. Laporan | Filter periode/program/status, ringkasan, PDF + Excel + cetak tercatat, batas 5.000 | `/panel/laporan*` | `LaporanController`, `LaporanPengajuanExport` | Lengkap |
| 8. Administrasi | Pengguna (anti-hapus-diri), peran + matriks izin, pengaturan 5 tab, log aktivitas, tabel server-side | `/panel/pengguna*`, `/panel/peran*`, `/panel/pengaturan`, `/panel/log` | `PenggunaController`, `PeranController`, `PengaturanController`, `LogController`, `InteraksiTabel` | Lengkap |

Yang **belum ada** (jujur, untuk bab penutup): pencairan/disbursement dana,
integrasi DTKS/dukcapil, notifikasi email/SMS/WhatsApp otomatis (yang ada hanya
tombol bagikan di halaman detail), dan pendaftaran petugas oleh publik.

## 2. Use case diagram (Mermaid)

```mermaid
flowchart LR
    subgraph Aktor
        T([Tamu])
        W([Masyarakat])
        P([Petugas])
        A([Administrator])
    end
    subgraph Sistem["SIBANSOS SBD"]
        UC1([Lihat program])
        UC2([Cek status publik])
        UC3([Daftar / Masuk])
        UC4([Buat pengajuan])
        UC5([Pantau + unduh bukti])
        UC13([Perbaiki pengajuan])
        UC14([Lihat informasi])
        UC6([Verifikasi pengajuan])
        UC7([Lihat penerima])
        UC8([Kelola program + berkas])
        UC15([Kelola informasi])
        UC9([Laporan PDF/Excel])
        UC10([Kelola pengguna])
        UC11([Kelola peran])
        UC16([Kelola pengaturan])
        UC12([Lihat log])
    end
    W --|> T
    P --|> W
    A --|> P
    T --> UC1
    T --> UC2
    T --> UC3
    T --> UC14
    W --> UC4
    W --> UC5
    W --> UC13
    P --> UC6
    P --> UC7
    P --> UC8
    P --> UC15
    P --> UC9
    A --> UC10
    A --> UC11
    A --> UC16
    A --> UC12
    UC4 -.->|include| UC3
    UC6 -.->|include| UC12
    UC9 -.->|include| UC12
```

Aktor memakai relasi generalisasi (`--|>` dibaca "mewarisi"): Masyarakat bisa
semua yang bisa Tamu, Petugas bisa semua yang bisa Masyarakat (kebijakan
`create`/`view` mengizinkan pemegang `pengajuan.kelola`), Administrator bisa
semuanya. Node oval = use case; panah putus-putus = `include`.

## 3. Activity / flowchart pengajuan sampai keputusan

```mermaid
flowchart TD
    MULAI([Warga login]) --> BUKA[Buka /pengajuan/buat]
    BUKA --> L1[Langkah 1: data diri]
    L1 --> L2[Langkah 2: pilih program aktif]
    L2 --> L3[Langkah 3: unggah berkas sesuai syarat]
    L3 --> L4[Langkah 4: ringkasan + centang pernyataan]
    L4 --> VALID{Validasi server lolos?}
    VALID -- Tidak --> L1
    VALID -- Ya --> SIMPAN[Simpan: nomor BS + berkas privat + riwayat 'diajukan' + log]
    SIMPAN --> PANTAU[Warga pantau via /pengajuan-saya atau /cek-status]
    PANTAU --> VERIF{Petugas: Diajukan → Dalam Verifikasi}
    VERIF --> PUTUS{Keputusan}
    PUTUS -- "Lengkap & layak" --> SETUJU[Disetujui + baris penerima_bantuans]
    PUTUS -- "Berkas kurang" --> PERBAIKI[Perlu Perbaikan + catatan wajib]
    PUTUS -- "Tidak layak" --> TOLAK[Ditolak + catatan wajib]
    PERBAIKI --> KIRIMPERBAIKAN[Pemohon kirim perbaikan: ubah data/ganti berkas → Dalam Verifikasi, riwayat pelaku pemohon]
    KIRIMPERBAIKAN --> VERIF
    SETUJU --> SELESAI([Selesai: tercatat riwayat + log])
    TOLAK --> SELESAI
    SETUJU -.-> BUKAULANG{Hanya Admin boleh buka kembali final → Dalam Verifikasi}
    TOLAK -.-> BUKAULANG
    BUKAULANG -.-> VERIF
```

Setiap panah status menulis satu baris `riwayat_statuses` + satu entri
`activity_log` (`PengajuanController@ubahStatus`).

## 4. Sequence diagram cek status publik

```mermaid
sequenceDiagram
    actor T as Tamu
    participant V as View cek-status
    participant R as CekStatusRequest (validasi)
    participant C as CekStatusController@lookup
    participant RL as RateLimiter (10/IP/10 mnt)
    participant DB as pengajuans
    T->>V: isi nomor + 4 digit NIK
    V->>R: POST /cek-status
    R-->>C: nomor ≤30 char, nik_akhir 4 digit
    C->>RL: tooManyAttempts?
    alt terlalu sering
        RL-->>V: tampil terlaluSering
    else boleh
        C->>DB: cari where nomor = ?
        alt tidak ketemu / 4 digit salah (hash_equals)
            DB-->>V: tampil tidakKetemu (tanpa data)
        else cocok
            DB-->>V: cek-status-hasil + linimasa, NIK ****
        end
    end
```

## 5. Class diagram model Eloquent beserta relasi

```mermaid
classDiagram
    User "1" --> "*" Pengajuan : membuat
    User "1" --> "*" RiwayatStatus : mencatat
    User "1" --> "*" PenerimaBantuan : menetapkan
    User "1" --> "*" InformasiPelayanan : menulis
    Program "1" --> "*" SyaratBerkas : mensyaratkan
    Program "1" --> "*" Pengajuan : dituju
    Program "1" --> "*" PenerimaBantuan : disalurkan
    Program "1" --> "*" InformasiPelayanan : diumumkan
    Pengajuan "1" --> "*" BerkasPengajuan : melampirkan
    Pengajuan "1" --> "*" RiwayatStatus : mencatat
    Pengajuan "1" --> "0..1" PenerimaBantuan : menjadi
    SyaratBerkas "1" --> "*" BerkasPengajuan : dipenuhi
    Pengajuan --> StatusPengajuan : berstatus
    RiwayatStatus --> StatusPengajuan : dari/ke
    Pengaturan : +get(kunci, default)
    CegahGanda : +bentrok(program, hash)
    NikHelper : +indeks(nik)

    class User {
        +name
        +email
    }
    class Program {
        +kode
        +is_aktif
        +kelompok_bantuan
    }
    class Pengajuan {
        +nomor
        +nik_encrypted
        +nik_hash
        +status
    }
    class StatusPengajuan {
        <<enumeration>>
        diajukan
        perlu_perbaikan
        dalam_verifikasi
        ditolak
        disetujui
    }
```

> Catatan skripsi: diagram UML resmi (use case, activity, sequence, class di
> atas) sebaiknya digambar ulang yang rapi di draw.io/StarUML mengikuti
> kaidah kampus (aktor boneka, garis hidup/aktivasi, visibilitas atribut);
> versi Mermaid di sini adalah sumber kebenaran isi yang terverifikasi dari kode.

## 5. Kebutuhan fungsional (sesuai aplikasi)

1. Sistem wajib menyediakan registrasi warga dan login 3 peran (F1 —
   `RegisterController`, `LoginController`).
2. Sistem wajib menampilkan program aktif + detail syarat dan prosedur (F2 —
   `ProgramPublikController`).
3. Warga login wajib bisa mengajukan via wizard dengan validasi 16-digit
   NIK/KK, HP Indonesia, usia 17–100, berkas MIME + 2 MB, pernyataan wajib (F3 —
   `PengajuanStoreRequest`).
4. Sistem wajib memberi nomor unik `BS-TAHUN-KODE-URUT5` per pengajuan (F4 —
   `NomorPengajuan`).
5. Publik wajib bisa cek status dengan nomor + 4 digit NIK, dibatasi
   10x/10 menit/IP (F5 — `CekStatusController`).
6. Pemohon wajib bisa melihat miliknya + mengunduh bukti PDF; tidak bisa
   melihat milik orang lain (F6 — `PengajuanPublikController@lihat`,
   `BuktiController`, Policy).
7. Petugas berizin wajib bisa memverifikasi bertahap dengan catatan wajib
   untuk tolak/perbaikan (F7 — `UbahStatusRequest`, `TransisiStatus`).
8. Persetujuan wajib otomatis membentuk data penerima 1-ke-1 (F8 —
   `PengajuanController@ubahStatus`).
9. Hanya Administrator yang boleh membuka kembali status final (F9 —
   `UbahStatusRequest::authorize`).
10. Panel wajib menyediakan dasbor antrean + SLA 7 hari, kelola program +
    berkas wajib, kelola penerima, laporan filter + PDF/Excel + cetak tercatat,
    kelola pengguna (anti-hapus-diri/admin-terakhir), kelola peran, dan log
    aktivitas (F10 — `DashboardController`, `ProgramController`,
    `PenerimaController`, `LaporanController`, `PenggunaController`,
    `PeranController`, `LogController`).
11. NIK wajib terenkripsi di DB dan tersamarkan di semua tampilan publik
    (F11 — cast `encrypted`, `NikHelper`).
12. Berkas wajib tersimpan privat dan hanya diunduh lewat rute terotorisasi
    (F12 — disk `berkas`, `BerkasController`).
13. Satu NIK hanya boleh satu pengajuan aktif per program per periode; program
    sekelompok_bantuan saling meniadakan pada periode tumpang tindih; status
    ditolak boleh mengajukan ulang; penegakan atomik dalam transaksi terkunci
    dengan pesan privasi (nomor hanya untuk milik sendiri) + log tanpa NIK
    (F13 — `CegahGanda`, `NikHelper::indeks`, `PengajuanPublikController@store`).
14. Informasi pelayanan wajib bisa dikelola (draf/terbit/berakhir) dan tampil
    di portal, beranda, dan detail program terkait; isi dirender escape
    (F14 — `InformasiController`, `InformasiPublikController`).
15. Pemilik pengajuan `perlu_perbaikan` wajib bisa mengirim perbaikan (data +
    berkas berversi) sehingga status kembali `dalam_verifikasi` dengan riwayat
    pelaku pemohon (F15 — `PerbaikiRequest`, `pengajuan.kirim-perbaikan`).
16. Administrator wajib bisa mengatur identitas, penandatangan, ambang SLA,
    batas unggah, kontak, dan saklar registrasi; perubahan tercatat di log
    (F16 — `PengaturanController`, helper `pengaturan()`).
17. Status `Disetujui` wajib selalu berpasangan dengan baris penerima;
    pembatalan hanya via buka-kembali oleh Administrator yang mengarsipkan
    penerima dalam transaksi yang sama (F17 — `PengajuanController@ubahStatus`).

## 6. Kebutuhan non-fungsional (sesuai aplikasi)

1. Keamanan: enkripsi NIK, samaran NIK, disk privat, Policy + permission,
   rate limit, validasi MIME, proteksi admin-terakhir (lihat docs/02 §6).
2. Keterjejakan: tiap perubahan status + unduhan laporan tercatat di
   `riwayat_statuses` dan `activity_log`.
3. Ketersediaan progresif: tanpa JavaScript semua alur inti tetap terkirim
   (`DesignTest` + `pengujian.md` §8; wizard jadi satu form panjang).
4. Kinerja: tabel server-side + paginasi 10/25/50 (`InteraksiTabel`); ekspor
   dibatasi 5.000 baris (`LaporanController::BATAS_EKSPOR`).
5. Keterbacaan: Bahasa Indonesia di seluruh UI, label izin (`ModulIzin`),
   pesan validasi khusus per kolom.
6. Portabilitas: PHP ^8.3, MySQL, build Vite; demo HP via LAN (§7 docs/01).
7. Keterujian: 121 tes Pest (75 awal + 46 tambahan; menunggu verifikasi
   `php artisan test --compact` di mesin ber-DB — SQLite dulu, lalu MySQL).

## 7. Kerangka Black Box Testing (diisi dari tes otomatis)

Status otomatis: 75/75 hijau per `docs/pengujian.md` versi awal + 46 tes tambahan
(`PengaturanTest`, `CegahGandaTest`, `PerbaikanTest`, `InformasiTest`,
`SmokeTest`, tambahan `AuthTest`/`PortalTest`/`PanelTest`) — total 121,
menunggu verifikasi di mesin ber-DB. Kolom Hasil diisi manual
saat sidang (√ lolos / × gagal + tanggal).

| No | Fitur | Skenario | Input | Output Diharapkan | Hasil |
|---|---|---|---|---|---|
| 1.1 | Login admin | Kredensial benar (`AuthTest`) | admin@sibansos.test / password | Redirect `/panel` + sapaan | ☐ |
| 1.4 | Login | Sandi keliru (`AuthTest`) | warga1 / salah-sandi | Galat ramah di kolom email | ☐ |
| 1.5 | Login | 6x salah beruntun (`AuthTest`) | — | Pesan tunggu … detik | ☐ |
| 1.6 | Registrasi | Data valid (`AuthTest`) | nama/email/sandi 8+ | Akun Masyarakat + otomatis masuk | ☐ |
| 2.2 | Wizard | Lengkap + KTP/KK (`PortalTest`) | Form valid | Redirect detail + nomor `BS-…` | ☐ |
| 2.4 | Wizard | NIK 15 angka (`PortalTest`) | nik 15 digit | Galat `nik` | ☐ |
| 2.5 | Berkas | `.txt`→`.pdf` (`PortalTest`) | File teks | Ditolak `berkas.{id}` | ☐ |
| 2.6 | Berkas | > 2 MB (`PortalTest`) | 3000 KB | Ditolak + pesan 2 MB | ☐ |
| 3.1 | Verifikasi | Setujui (`PanelTest`) | `disetujui` + catatan | Penerima + riwayat terbentuk | ☐ |
| 3.2 | Verifikasi | Lompat tahap (`PanelTest`) | `disetujui` dari diajukan | Galat `ke_status` | ☐ |
| 3.4/3.5 | Buka kembali | Admin vs Petugas (`PanelTest`) | `dalam_verifikasi` | Admin bisa / Petugas 403 | ☐ |
| 4.1 | Cek status | Cocok (`PortalTest`) | Nomor + 4 digit benar | Linimasa + NIK `****` | ☐ |
| 4.3 | Cek status | 11x salah (`PortalTest`) | — | "Terlalu banyak percobaan…" | ☐ |
| 4.5 | Bukti PDF | Milik sendiri (`PortalTest`) | GET bukti | PDF 200 + kop | ☐ |
| 5.2 | Laporan | PDF + Excel (`PanelTest`) | Filter penuh | Content-type tepat, isi = filter | ☐ |
| 5.3 | Laporan | > 5000 baris (`PanelTest`) | — | Pesan ramah, tanpa unduh | ☐ |
| 7.2 | Hak akses | Warga buka `/panel` (`AuthTest`) | — | 403 | ☐ |
| 7.6 | Admin terakhir | Hapus/turunkan (`PanelTest`) | — | Galat ramah, tetap admin | ☐ |
| 9.1 | Cegah ganda | PKH→PKH akun sama (`CegahGandaTest`) | NIK sama, program sama | Galat `program_id` + nomor sendiri disebut, 1 tersimpan | ☐ |
| 9.2 | Cegah ganda | Akun beda NIK sama (`CegahGandaTest`) | NIK sama, program sama | Ditolak, nomor akun lain TIDAK disebut | ☐ |
| 9.3 | Cegah ganda | PKH→BPNT (`CegahGandaTest`) | Tanpa kelompok | Keduanya tersimpan | ☐ |
| 9.4 | Cegah ganda | BLTDD→BSL sekelompok (`CegahGandaTest`) | Kelompok `tunai` | Ditolak + nama program sejenis | ☐ |
| 9.5 | Cegah ganda | Ditolak→aju ulang (`CegahGandaTest`) | Status ditolak dulu | Diterima | ☐ |
| 9.6 | Cegah ganda | Periode beda (`CegahGandaTest`) | PKH 2026 vs 2027 | Diterima | ☐ |

Rincian lengkap ada di `docs/pengujian.md` (15 bab, 121 baris) — salin tabel itu
ke lampiran skripsi dan tambahkan kolom Hasil + Tanggal Uji + Paraf.
