# 07 — Kesesuaian dengan Proposal SIBANSOS SBD

> Dipetakan dari naskah arahan fase (8 modul, 3 aktor, batasan) ke fitur nyata
> (`routes/web.php` + class). Status: **Ada** (lengkap), **Sebagian**,
> **Belum**. Baris bertanda [?] memakai penomoran proposal yang tidak ada di
> repo — cocokan dengan naskah proposal cetak bila nomornya bergeser.

## 1. Aktor (proposal 3.6.1)

| Aktor | Peran di kode | Status |
|---|---|---|
| Masyarakat | Role `Masyarakat` (tanpa izin khusus; Policy pemilik) | Ada |
| Petugas/Admin | Role `Petugas` + `Administrator` (izin kelola/verifikasi) | Ada |
| Administrator sistem | Role `Administrator` (semua izin + `pengaturan.kelola`) | Ada |

## 2. Modul (proposal 3.6.2)

| Modul | Fitur nyata | Rute | Status |
|---|---|---|---|
| 1. Autentikasi & akun | Login 3 peran, register, anti brute-force | `/login`, `/register` | Ada |
| 2. Program bantuan | CRUD + syarat berkas + kelompok | `/program*`, `/panel/program*` | Ada |
| 3. Pengajuan | Wizard, cegah ganda, perbaikan, bukti | `/pengajuan*` | Ada |
| 4. Verifikasi & status | Transisi terkunci, cek publik | `/panel/pengajuan*`, `/cek-status` | Ada |
| 5. Penerima | Turunan persetujuan, arsip via buka-kembali | `/panel/penerima*` | Ada |
| 6. Informasi pelayanan | CRUD + tayang publik + jadwal program | `/informasi*`, `/panel/informasi*` | Ada |
| 7. Laporan | Filter, ringkasan, PDF/Excel/cetak | `/panel/laporan*` | Ada |
| 8. Administrasi | Pengguna, peran, pengaturan, log | `/panel/pengguna*`, `/panel/peran*`, `/panel/pengaturan`, `/panel/log` | Ada |

## 3. Batasan (proposal 5–14)

| Batasan | Penanganan | Status |
|---|---|---|
| Tanpa pencairan dana | DB berhenti di `penerima_bantuans`; tidak ada tabel penyaluran | Ada (dipatuhi) |
| Tanpa integrasi pusat (DTKS/dukcapil) | Tanpa HTTP client eksternal; NIK hanya format + cek ganda internal | Ada (dipatuhi) |
| Batasan 7–14 [?] | Tidak ada salinan naskahnya di repo — bandingkan manual dengan dokumen cetak; hal yang diketahui belum ada: notifikasi otomatis | Sebagian |

## 4. Indikator (proposal 3.8.1 dan 3.8.2)

| Indikator | Bukti | Status |
|---|---|---|
| 3.8.1 Transparansi (informasi + jadwal publik) | `/informasi`, 3 terbaru di beranda, jadwal di detail program, cek status publik + linimasa | Ada |
| 3.8.2 [?] Akuntabilitas (dugaan: jejak audit) | `riwayat_statuses` per perubahan + `activity_log` semua aksi + `/panel/log` | Ada |

## 5. Fitur yang diuji (proposal 3.7)

| Fitur | Bukti uji | Status |
|---|---|---|
| Seluruh alur pengajuan–verifikasi–penerima | `PortalTest`, `PanelTest`, `PerbaikanTest`, `CegahGandaTest` | Ada |
| Pengaturan & informasi | `PengaturanTest`, `InformasiTest` | Ada |
| Asap semua rute × 4 peran | `SmokeTest` | Ada |
| MySQL `sibansos_test` | Perintah di TAHAP F; hasil menunggu run manual | Sebagian |
