# Pengujian SIBANSOS SBD

Tanggal uji: [isi tanggal] · Penguji: [Nama mahasiswa] · Hasil otomatis: `php artisan test --compact` → **121 tes** (75 awal + 46 tambahan: `PengaturanTest`, `CegahGandaTest`, `PerbaikanTest`, `InformasiTest`, `SmokeTest`, tambahan `AuthTest`/`PortalTest`/`PanelTest`). Jalankan di SQLite DAN di MySQL (`sibansos_test`, lihat TAHAP F); kolom Hasil diisi **Berhasil**/**Gagal** manual per baris.

## 1. Login (otomatis: `AuthTest`)

| No | Fitur | Skenario | Input | Output Diharapkan | Hasil |
|---|---|---|---|---|---|
| 1.1 | Login admin | Kredensial benar | admin@sibansos.test / password | Redirect `/panel` + sapaan |  |
| 1.2 | Login petugas | Kredensial benar | petugas1@sibansos.test / password | Redirect `/panel` |  |
| 1.3 | Login masyarakat | Kredensial benar | warga1@sibansos.test / password | Redirect `/` |  |
| 1.4 | Kredensial salah | Sandi keliru | warga1 / salah-sandi | Galat ramah di kolom email |  |
| 1.5 | Brute force | 6x salah beruntun | — | Pesan tunggu … detik |  |
| 1.6 | Registrasi | Data valid | nama/email/sandi 8+ | Akun Masyarakat + otomatis masuk |  |
| 1.7 | Registrasi | Email ganda + sandi pendek | — | Galat `email`, `password` |  |

## 2. Pengajuan (otomatis: `PortalTest`)

| No | Fitur | Skenario | Input | Output Diharapkan | Hasil |
|---|---|---|---|---|---|
| 2.1 | Wizard | Tamu membuka form | — | Redirect `/login` |  |
| 2.2 | Wizard | Data lengkap + KTP/KK | Form valid | Redirect detail + nomor `BS-…` |  |
| 2.3 | Wizard | Kolom wajib kosong | `{}` | Galat semua kolom wajib |  |
| 2.4 | Wizard | NIK 15 angka | nik 15 digit | Galat `nik` |  |
| 2.5 | Berkas | `.txt` → `.pdf` | File teks | Ditolak `berkas.{id}` |  |
| 2.6 | Berkas | > 2 MB | 3000 KB | Ditolak + pesan 2 MB |  |
| 2.7 | Berkas | Foto rumah PDF | rumah.pdf | Ditolak (JPG/PNG saja) |  |
| 2.8 | Kirim | Tanpa centang | Tanpa `pernyataan` | Galat `pernyataan` |  |

## 3. Verifikasi (otomatis: `PanelTest`)

| No | Fitur | Skenario | Input | Output Diharapkan | Hasil |
|---|---|---|---|---|---|
| 3.1 | Ubah status | Setujui dari verifikasi | `disetujui` + catatan | Penerima + riwayat terbentuk |  |
| 3.2 | Ubah status | Lompat diajukan→disetujui | `disetujui` | Galat `ke_status` |  |
| 3.3 | Ubah status | Tolak tanpa catatan | `ditolak`, kosong | Galat `catatan` |  |
| 3.4 | Buka kembali | Admin + catatan | `dalam_verifikasi` | Status kembali |  |
| 3.5 | Buka kembali | Petugas | idem | 403 |  |

## 4. Status & Cek Publik (otomatis: `PortalTest`)

| No | Fitur | Skenario | Input | Output Diharapkan | Hasil |
|---|---|---|---|---|---|
| 4.1 | Cek status | Nomor + 4 digit cocok | — | Linimasa + NIK `****` |  |
| 4.2 | Cek status | 4 digit salah | `0000` | "tidak cocok", tanpa data |  |
| 4.3 | Cek status | 11x salah beruntun | — | "Terlalu banyak percobaan…" |  |
| 4.4 | Pengajuan saya | Milik orang lain | GET id lain | 403 (lihat + bukti) |  |
| 4.5 | Bukti PDF | Milik sendiri | GET bukti | PDF 200 + kop |  |

## 5. Laporan (otomatis: `PanelTest`)

| No | Fitur | Skenario | Input | Output Diharapkan | Hasil |
|---|---|---|---|---|---|
| 5.1 | Filter | Tanggal+program+status | — | Irisan tepat |  |
| 5.2 | Ekspor | PDF + Excel full filter | — | Content-type tepat, isi = filter |  |
| 5.3 | Batas | > 5000 baris | — | Pesan ramah, tanpa unduh |  |
| 5.4 | Cetak | POST cetak | — | 204 + tercatat di log |  |
| 5.5 | Ringkasan | Filter apa pun | — | Total/tingkat = isi tabel |  |

## 6. Pencarian & Filter (otomatis: `PanelTest`)

| No | Fitur | Skenario | Input | Output Diharapkan | Hasil |
|---|---|---|---|---|---|
| 6.1 | Program | `aktif=1 / 0` / kosong | — | Aktif saja / BSL saja / semua |  |
| 6.2 | Program | Cari tanpa hasil | `zzz` | "Tidak ada hasil" + Atur ulang |  |
| 6.3 | Pengajuan | Tab + cari + program | — | Irisan + jumlah tab konsisten |  |
| 6.4 | Pengajuan | Atur ulang | — | Tab bertahan, filter kosong |  |

## 7. Hak Akses (otomatis: `AuthTest`, `PanelTest`)

| No | Fitur | Skenario | Input | Output Diharapkan | Hasil |
|---|---|---|---|---|---|
| 7.1 | Panel | Tamu buka `/panel` | — | Redirect `/login` |  |
| 7.2 | Panel | Warga buka `/panel` | — | 403 |  |
| 7.3 | Pengguna | Petugas buka `/panel/pengguna` | — | 403 |  |
| 7.4 | Program | Petugas tanpa izin | Izin dicabut | 403 GET + POST |  |
| 7.5 | Laporan | Warga buka `/panel/laporan` | — | 403 |  |
| 7.6 | Admin terakhir | Hapus / turunkan | — | Galat ramah, tetap admin |  |
| 7.7 | Berkas | Warga lain unduh | — | 403 |  |

## 8. Tampilan (manual di browser)

- [ ] **360px / 768px / 1280px**: beranda, wizard (indikator "Langkah X dari 4"), tabel→kartu, laporan beku, portal + panel; tanpa overflow horizontal body; target ≥44px.
- [ ] **Tanpa JavaScript** (DevTools → Disable JavaScript): wizard satu form panjang terkirim + galat server; dropdown Hapus → halaman konfirmasi; lipatan filter terbuka; tabel + linimasa + paginasi terbaca.
- [ ] **Kontras** (`npm run cek-kontras`): 36/36 wajib LULUS (2 pasangan larangan terbukti gagal sesuai aturan).
- [ ] **Zoom teks 150% + keyboard Tab**: fokus emas terlihat di semua halaman; modal menutup via Esc dan fokus kembali.

## 9. Informasi bantuan (otomatis: `InformasiTest`)

| No | Fitur | Skenario | Input | Output Diharapkan | Hasil |
|---|---|---|---|---|---|
| 9.1 | CRUD | Petugas tambah/ubah/hapus | Form valid | Redirect + slug unik + soft delete |  |
| 9.2 | Validasi | Berakhir sebelum tayang | tanggal mundur | Galat `tanggal_berakhir` |  |
| 9.3 | Hak akses | Warga buka panel | — | 403 GET + POST + PUT + DELETE |  |
| 9.4 | Portal | Draf + berakhir | — | Tak tampil, detail 404 |  |
| 9.5 | Portal | Terkait program | — | Tampil di detail program + beranda 3 terbaru |  |
| 9.6 | Keamanan | Isi `<script>` | — | Tampil sebagai teks, tercatat di log |  |

## 10. Pencarian data (otomatis + manual)

| No | Fitur | Skenario | Input | Output Diharapkan | Hasil |
|---|---|---|---|---|---|
| 10.1 | Informasi | Filter jenis di `/informasi` | `?jenis=pengumuman` | Hanya jenis itu yang tayang (manual) |  |
| 10.2 | Cek status | Cari nomor + 4 digit | Lihat 4.1–4.3 | Sesuai bab 4 |  |
| 10.3 | Program | Daftar + detail per kode | `SmokeTest` | 200, tanpa 500 |  |

## 11. Pengaturan sistem (otomatis: `PengaturanTest`)

| No | Fitur | Skenario | Input | Output Diharapkan | Hasil |
|---|---|---|---|---|---|
| 11.1 | Hak akses | Buka/simpan | Admin vs Petugas/Masyarakat | OK vs 403 |  |
| 11.2 | Logo | Palsu + asli | `.txt`→`.png`, PNG asli | Ditolak vs tersimpan + kembali bawaan |  |
| 11.3 | SLA | Ubah ambang | 1/2 hari | Penanda ikut berubah |  |
| 11.4 | Registrasi | Ditutup | — | Form tutup + POST ditolak + log |  |

## 12. Perbaikan pengajuan (otomatis: `PerbaikanTest`)

| No | Fitur | Skenario | Input | Output Diharapkan | Hasil |
|---|---|---|---|---|---|
| 12.1 | Kirim | Pemilik + berkas baru | — | `dalam_verifikasi` + riwayat pelaku pemohon + log |  |
| 12.2 | Hak akses | Orang lain / status lain | — | 403 |  |
| 12.3 | Imutabel | Kirim `program_id`/`nik` | — | Diabaikan |  |
| 12.4 | Berkas | Wajib kosong | Tanpa berkas wajib | Galat `berkas.{id}` |  |
| 12.5 | Ganda | Kirim 2x | — | Kedua 403, riwayat 1x |  |
| 12.6 | Versi | Berkas lama | — | Bertanda `diganti_pada`, tetap bisa dibuka |  |

## 13. Cegah ganda (otomatis: `CegahGandaTest`)

| No | Fitur | Skenario | Input | Output Diharapkan | Hasil |
|---|---|---|---|---|---|
| 13.1 | Sama | PKH→PKH | NIK sama | Ditolak + nomor sendiri disebut |  |
| 13.2 | Privasi | Akun beda | NIK sama | Ditolak, nomor lain disembunyikan |  |
| 13.3 | Beda | PKH→BPNT | Tanpa kelompok | Diterima |  |
| 13.4 | Kelompok | BLTDD→BSL | Kelompok `tunai` | Ditolak + nama program |  |
| 13.5 | Ulang | Ditolak→aju ulang | — | Diterima |  |
| 13.6 | Periode | 2026 vs 2027 | — | Diterima |  |

## 14. Konsistensi penerima (otomatis: `PanelTest`)

| No | Fitur | Skenario | Input | Output Diharapkan | Hasil |
|---|---|---|---|---|---|
| 14.1 | Hapus | DELETE langsung | — | 404, data utuh |  |
| 14.2 | Batal | Admin buka kembali | — | Penerima terarsip + riwayat + log |  |
| 14.3 | Basi | Kirim ganda berurutan | — | Galat ramah, riwayat 1x |  |

## 15. Asap semua rute (otomatis: `SmokeTest`)

| No | Fitur | Skenario | Input | Output Diharapkan | Hasil |
|---|---|---|---|---|---|
| 15.1 | Tamu | Semua publik | — | 200; proteksi redirect `/login` |  |
| 15.2 | Masyarakat | Milik vs panel | — | 200 vs 403 |  |
| 15.3 | Petugas | Kerja vs admin | — | 200 vs 403 |  |
| 15.4 | Admin | Semua halaman | — | 200 |  |
