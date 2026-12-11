# 05 — Persiapan Sidang SIBANSOS SBD

> Jawaban singkat dan jujur, tiap butir merujuk file/fitur di kode.
> Hafalkan lokasinya — penguji menilai Anda bisa menunjukkan, bukan menghafal.

## 1. 30 pertanyaan penguji + jawaban

1. **Kenapa tanpa Filament/Livewire?**
   Keputusan membangun dengan Blade + Alpine saja: `composer.json`/`package.json`
   tidak memuat keduanya; `resources/js/app.js` hanya Alpine + 2 modul lokal.
   Dampak jujur: tiap aksi = reload halaman, tanpa reaktivitas server-side.

2. **Bagaimana NIK diamankan?**
   Tiga lapis: (a) kolom `nik` cast `encrypted` (`Pengajuan.php`) — di DB
   terbaca sandi tanpa `APP_KEY`; (b) tampil selalu samaran `************1234`
   via `NikHelper::samarkan()` di semua view portal + ekspor Excel;
   (c) cek publik hanya memakai `nik_terakhir` (4 digit) + `hash_equals`.

3. **Siapa mengatur berkas wajib untuk program baru?**
   Petugas/Admin berizin `program.kelola` lewat `/panel/program/create`
   (`ProgramController@simpanBerkas` → tabel `syarat_berkas`: nama, wajib,
   jenis dokumen/gambar, urutan). Form warga otomatis mengikuti
   (`PengajuanStoreRequest::barisBerkas()`).

4. **Petugas salah menolak — apa yang terjadi pada data?**
   Data tidak hilang: status jadi `Ditolak` + baris `riwayat_statuses`
   (dari, ke, pelaku, catatan) + entri `activity_log`. Hanya Administrator
   yang bisa membuka kembali ke `Dalam Verifikasi` (wajib catatan) —
   `UbahStatusRequest`. Jadi kesalahan bisa dikoreksi dan terlacak.

5. **Kenapa tidak ada modul pencairan dana?**
   Jujur: belum ada. Skema DB berhenti di `penerima_bantuans` (siapa penerima,
   periode, penetap). Tidak ada tabel jadwal/realisasi/pencairan di
   `database/migrations/`. Cocok sebagai saran pengembangan.

6. **Kenapa tidak ada integrasi DTKS/dukcapil?**
   Jujur: tidak ada HTTP client/API ke layanan eksternal di `app/`; NIK hanya
   divalidasi format 16 digit, bukan diverifikasi ke dukcapil. Verifikasi
   kebenaran dilakukan manual oleh petugas (catatan verifikasi).

7. **Bagaimana mencegah satu orang mengajukan ganda?**
   Ada pencegahan otomatis berbasis NIK: kolom `nik_hash` menyimpan
   HMAC-SHA256 NIK (kunci turunan APP_KEY, `NikHelper::indeks`) sehingga cek
   tidak perlu mendekripsi massal; satu NIK hanya boleh satu pengajuan aktif
   per program per periode, program se-`kelompok_bantuan` saling meniadakan
   pada periode tumpang tindih, status ditolak boleh mengajukan ulang.
   Penegakan tunggal di `PengajuanPublikController@store` dalam transaksi
   terkunci (`CegahGanda::bentrok(..., kunci: true)`), pesan menyebut nomor
   hanya bila milik sendiri, percobaan ditolak tercatat di log tanpa NIK.
   Diuji 11 kasus (`CegahGandaTest`). Keputusan model: blind index dipilih
   agar NIK tetap terenkripsi dan tetap bisa dicari kesamaannya.

8. **Bagaimana SLA dihitung — hari kalender atau kerja?**
   Hari kalender (termasuk Sabtu/Minggu/libur): `diffInDays` di komponen
   `panel/sla` dan rata-rata laporan (`LaporanController::ringkasan`).
   Ambang default dari `config/sibansos.php` (peringatan 3, terlambat 7) dan
   bisa diubah Admin di `/panel/pengaturan` tab Aturan (`AmbangSla::peringatan()/
   terlambat()` membaca pengaturan) — keputusan kalender tertulis di halaman itu.

9. **Bagaimana nomor pengajuan dijamin unik saat submit bersamaan?**
   `NomorPengajuan::tetapkan()`: transaksi + `lockForUpdate()` + kolom `nomor`
   unique + `retry(5)`. Format `BS-TAHUN-KODE-URUT5`, urutan reset per program
   per tahun. Diuji `NomorPengajuanTest` (termasuk "pembuatan cepat beruntun").

10. **Apa beda `riwayat_statuses` dan `activity_log`?**
    Riwayat = linimasa resmi per pengajuan (dari/ke/pelaku/catatan, tampil ke
    warga). Log = audit umum semua aksi (login, kelola program/pengguna/peran,
    unduh laporan) untuk Admin di `/panel/log`. Perubahan status menulis
    keduanya (`PengajuanController@ubahStatus`).

11. **Siapa boleh melihat NIK penuh?**
    Hanya Petugas/Administrator di `panel/pengajuan/show` (`$pengajuan->nik`
    langsung). Warga melihat samaran di `/pengajuan-saya`, bukti PDF, dan hasil
    cek status. Ekspor Excel: samaran, kecuali diunduh Administrator (`nikPenuh`
    + tercatat di log) — `LaporanPengajuanExport`, `LaporanController@excel`.

12. **Berkas warga disimpan di mana? Mengapa aman?**
    Disk privat `berkas` → `storage/app/private/berkas` (`config/filesystems.php`,
    `visibility: private`). Tidak ada URL publik; unduh hanya lewat
    `GET /berkas/{berkas}` (grup `auth`) + Policy pemilik/petugas
    (`BerkasController@unduh`).

13. **Validasi unggahan apa saja?**
    Per syarat program: gambar-saja → `mimes:jpg,jpeg,png`, lainnya →
    `+pdf`; selalu `file` + `max:2048` (2 MB). Wajib/opsional ikut kolom
    `syarat_berkas.wajib` (`PengajuanStoreRequest::rules()`). File teks yang
    diganti ekstensi `.pdf` tetap ditolak karena pemeriksaan MIME server.

14. **Rate limiting di mana saja?**
    Cek status: 10x/IP/10 menit (`CekStatusController`, `RateLimiter`).
    Simpan pengajuan: `throttle:10,1`; login/register: `throttle:5,1`
    (`routes/web.php`); `LoginRequest` juga 5x + pesan tunggu … detik.

15. **Peran dan izin diatur bagaimana?**
    Spatie Permission: 9 izin (`PeranSeeder::IZIN`), 3 peran (Admin semua;
    Petugas 6; Masyarakat tanpa izin). Diubah dari UI `/panel/peran`
    (`PeranController@update` + `ModulIzin`). Rute dikunci `role` + `permission`,
    data dikunci 5 Policy (`AppServiceProvider::boot`).

16. **Bisakah warga mengintip pengajuan orang lain?**
    Tidak. `PengajuanPolicy::view` = kelola ATAU pemilik; `lihat` dan `bukti`
    memanggil `$this->authorize('view', ...)`. Diuji: GET id orang lain → 403
    (`PortalTest`, `AuthTest`).

17. **Bisakah Petugas menghapus/mengubah penerima seenaknya?**
    Tidak bisa dua-duanya. Membuat/mengubah lewat Policy selalu `false`
    (`PenerimaBantuanPolicy`) — penerima hanya lahir dari persetujuan.
    Hapus langsung tidak lagi ada (rute `penerima.destroy` dihapus):
    pembatalan dilakukan Administrator dengan membuka kembali pengajuan final
    (catatan wajib), dan penerima terkait terarsip otomatis dalam transaksi
    yang sama (`PengajuanController@ubahStatus`). Riwayat + log mencatatnya.

18. **Mengapa status final terkunci untuk Petugas?**
    Mencegah keputusan berubah tanpa jejak akuntabilitas lebih tinggi:
    `TransisiStatus::dari(Ditolak/Disetujui) = []`, dan `UbahStatusRequest`
    hanya mengizinkan Administrator membuka ke `dalam_verifikasi`.

19. **Program ber-pengajuan bisa dihapus?**
    Tidak. `ProgramController@destroy` menolak bila `pengajuans()->exists()`
    + FK `restrictOnDelete`. Hapus program juga soft-delete; syarat berkasnya
    ikut terhapus permanen bila dihapus dari form (`simpanBerkas`).

20. **Laporan 5.000 baris — kenapa dibatasi?**
    `LaporanController::BATAS_EKSPOR = 5000`: di atas itu PDF/Excel tidak
    diunduh, pengguna diminta menyempitkan filter (pesan ramah). Mencegah
    kehabisan memori/timeout saat sidang demo.

21. **Basis data apa? Tabel apa saja?**
    MySQL (`sibansos_db`). Inti: `users`, `programs`, `syarat_berkas`,
    `pengajuans`, `berkas_pengajuans`, `riwayat_statuses`, `penerima_bantuans`
    + Spatie (`roles`, `permissions`, …) + `activity_log` + bawaan
    (`sessions`, `cache`, `jobs`). Detail: docs/02 §2–§3.

22. **Bagaimana tabel panel menangani data banyak?**
    Server-side: trait `InteraksiTabel` (`?cari=&sortir=` whitelist
    `&arah=&per_halaman=10|25|50`) + `paginate()->withQueryString()`.
    Tiap cari/sortir = request baru; tanpa DataTables JS.

23. **Pengujian apa yang sudah ada?**
    121 tes Pest (`docs/pengujian.md`, 15 bab): `AuthTest` (14), `PortalTest` (18),
    `PanelTest` (37), `BasisDataTest` (7), `NomorPengajuanTest` (3),
    `DesignTest` (3), `PengaturanTest` (8), `CegahGandaTest` (10),
    `PerbaikanTest` (6), `InformasiTest` (8), `SmokeTest` (5), Example (2).
    Bab tampilan (§8) masih checklist manual — belum dieksekusi.
    Hasil SQLite vs MySQL (`sibansos_test`) dilaporkan terpisah; yang menentukan
    sidang adalah run MySQL.

24. **Notifikasi ke warga (email/SMS/WA) ada?**
    Jujur: tidak ada notifikasi otomatis. Yang ada hanya tombol bagikan di
    halaman detail dan pesan "simpan nomor" setelah submit. Warga memantau
    mandiri via `/pengajuan-saya` atau `/cek-status`.

25. **Kalau diminta penguji: tunjukkan satu baris kode paling penting?**
    `PengajuanController@ubahStatus`: kunci baris + cek transisi dari status
    segar + update + riwayat + sinkron penerima + log — semua dalam satu
    transaksi makna "keputusan" dalam sistem ini.

26. **Bagaimana alur Perlu Perbaikan tidak jalan buntu?**
    Pemilik melihat catatan petugas di `/pengajuan-saya/{id}` lalu membuka
    `/pengajuan-saya/{id}/perbaiki`: boleh ubah data diri/alasan + ganti/tambah
    berkas (validasi sama dengan wizard); berkas lama dipertahankan bertanda
    `diganti_pada` + tautan `syarat_berkas_id`. Kirim → `dalam_verifikasi`,
    riwayat pelaku = pemohon berisi ringkasan ("Perbaikan oleh pemohon: ...").
    Hanya pemilik + status itu (403 selainnya); program/NIK/nomor tak tersentuh;
    aturan ganda tetap berlaku (`PerbaikiRequest`, `kirimPerbaikan`).

27. **Konfigurasi sistem dikelola di mana?**
    `/panel/pengaturan` khusus Administrator (izin `pengaturan.kelola`): 5 tab
    (identitas + logo, penandatangan, ambang SLA + batas MB, kontak WA, saklar
    registrasi). Helper `pengaturan('kunci', default)` + cache yang dibersihkan
    tiap simpan; config file hanya default. Berlaku ke header/footer/login/
    sidebar/judul/kop + tanda tangan PDF laporan dan bukti/SLA/unggah/WA/
    registrasi. Tiap perubahan tercatat (kunci, lama, baru).

28. **Hasil tes MySQL vs SQLite?**
    Jujur: suite ditulis agar lolos di keduanya (tidak ada SQL khusus driver),
    tetapi yang menentukan adalah run MySQL di `sibansos_test` (collation
    `utf8mb4_unicode_ci`, `lockForUpdate` benar-benar mengunci — di SQLite
    no-op). Perintahnya ada di TAHAP F; laporkan kedua angka apa adanya,
    termasuk bila MySQL menemukan perbedaan.

## 2. Fitur paling pantas didemokan (urutan 10 menit)

| Menit | Adegan | Akun | Yang ditunjukkan |
|---|---|---|---|
| 0–1 | Beranda + program publik | tanpa login | `/`, `/program/PKH` (syarat + prosedur) |
| 1–3 | Wizard kirim pengajuan | warga1 | `/pengajuan/buat` 4 langkah → nomor `BS-…` |
| 3–4 | Cek status publik | tanpa login | `/cek-status`: cocok → linimasa; salah → pesan ramah |
| 4–6 | Verifikasi | petugas1 | `/panel` dasbor (antrean + SLA) → detail → Dalam Verifikasi → Disetujui + catatan |
| 6–7 | Bukti + penerima | warga1 + petugas1 | Unduh bukti PDF; `/panel/penerima` bertambah 1 |
| 7–8 | Laporan | petugas1 | `/panel/laporan` filter + ringkasan + unduh Excel |
| 8–9 | Peran + log | admin | `/panel/peran` matriks; `/panel/log` entri "status … menjadi …" |
| 9–10 | Keamanan NIK | semua | NIK samaran di portal vs penuh di panel; sebut enkripsi + disk privat |

Cadangan bila demo macet: tunjukkan hasil `php artisan test --compact`
(121 tes) dan screenshot §3.

## 3. Batasan dan saran pengembangan (jujur, untuk bab penutup)

**Batasan (hal yang belum ada — terverifikasi tidak ada di kode):**

1. Tidak ada modul pencairan/penyaluran dana (DB berhenti di penetapan penerima).
2. Tidak ada integrasi DTKS, dukcapil, atau API eksternal apa pun.
3. Tidak ada notifikasi otomatis (email/SMS/WhatsApp/push).
4. Checklist tampilan manual (§8 `pengujian.md`: responsif, tanpa-JS, kontras,
   keyboard) belum dieksekusi/dicentang.
5. Klaim MySQL menunggu run `php artisan test --compact` di `sibansos_test`.

**Saran pengembangan (satu per batasan):**

1. Modul pencairan: tabel `penyaluran` (penerima, jadwal, realisasi, bukti serah).
2. Integrasi DTKS/dukcapil untuk validasi NIK (cek ganda NIK sudah otomatis).
3. Notifikasi status via email/WA gateway + pencatatan di log.
4. Eksekusi dan paraf checklist §8 (tiga viewport, tanpa-JS, kontras, keyboard).
5. Pipeline CI yang menjalankan Pest di MySQL sebelum sidang ulang.
