# 08 — Alur Tiap Fitur: kegunaan, isian, dari–ke mana

> Pendamping operasional `docs/03`. Per fitur: **kegunaan** (untuk apa),
> **isian** (apa yang diisi/diklik), **alur** (halaman → aksi → halaman),
> **aturan main** (siapa boleh, apa yang dicatat).

## 1. Daftar akun (`/register`)

- Kegunaan: membuat akun Masyarakat agar bisa mengajukan.
- Isian: nama, email unik, kata sandi min 8 + konfirmasi.
- Alur: `/register` (isi) → POST → otomatis masuk → `/`.
- Aturan: bila registrasi ditutup Admin → halaman pesan penutupan; kiriman ditolak ramah. Tercatat di log (`mendaftar`).

## 2. Masuk (`/login`)

- Kegunaan: masuk sesuai peran.
- Isian: email + kata sandi (5x salah → tunggu … detik).
- Alur: `/login` → POST → staf ke `/panel`, warga ke `/` (atau URL sejalur yang tadi dituju).
- Aturan: intended basi lintas peran diabaikan; refresh saat login kembali ke dasbor peran.

## 3. Program (`/program`, `/program/{kode}`)

- Kegunaan: melihat bantuan yang dibuka + syarat + berkas + prosedur.
- Isian: tidak ada (baca). Tombol "Ajukan program ini" → wizard terisi program.
- Alur: `/` → `/program` → `/program/PKH`.
- Aturan: hanya program aktif yang bisa diajukan; nonaktif (BSL) hanya dibaca.

## 4. Wizard pengajuan (`/pengajuan/buat`, 4 langkah, login wajib)

- Kegunaan: mengirim permohonan bantuan + berkas.
- Isian: (1) data diri + NIK/KK 16 digit + HP + alamat; (2) program aktif (yang bentrok nonaktif + alasan); (3) berkas per syarat (JPG/PNG/PDF ≤ batas MB, foto dikecilkan); (4) ringkasan + centang pernyataan.
- Alur: langkah 1→2→3→4 → POST `/pengajuan` → detail + nomor `BS-TAHUN-KODE-00001`.
- Aturan: NIK terenkripsi + indeks buta; ganda (program sama/sekelompok seperiode) ditolak ramah; kirim dobel tertahan; tercatat riwayat `diajukan` + log.

## 5. Pengajuan Saya + bukti (`/pengajuan-saya*`)

- Kegunaan: memantau milik sendiri + unduh bukti PDF.
- Isian: tidak ada. Kartu Perlu Perbaikan bertautan ke form perbaiki.
- Alur: `/pengajuan-saya` → detail (linimasa) → bukti PDF.
- Aturan: hanya milik sendiri (403 selainnya); NIK samaran.

## 6. Perbaiki (`/pengajuan-saya/{id}/perbaiki`, status Perlu Perbaikan)

- Kegunaan: melengkapi yang diminta petugas.
- Isian: ubah data/alasan + unggah ulang kolom yang diminta (berkas lama tetap berlaku).
- Alur: baca catatan → ubah → Kirim perbaikan (aktif setelah ada perubahan) → `dalam_verifikasi`.
- Aturan: hanya pemilik + status itu; program/NIK/nomor tak tersentuh; berkas lama jadi versi (`diganti_pada`); riwayat pelaku pemohon + log.

## 7. Cek status publik (`/cek-status`, tanpa login)

- Kegunaan: lacak tanpa akun.
- Isian: nomor pengajuan + 4 digit terakhir NIK (10x/10 mnt per IP).
- Alur: form → hasil (status + linimasa + catatan) atau "tidak cocok" tanpa data.
- Aturan: tanpa data sensitif (NIK samaran).

## 8. Verifikasi (`/panel/pengajuan`, Petugas/Admin)

- Kegunaan: memproses antrean (tab Ditindak) sampai keputusan.
- Isian: pilih status berikut yang sah + catatan (wajib untuk tolak/perbaikan/buka-kembali).
- Alur: daftar → detail (data + NIK penuh + berkas + penanda ganda) → ubah → riwayat + log; Disetujui → baris penerima.
- Aturan: terkunci baris anti-timpa (pesan "muat ulang" bila basi); final hanya dibuka Admin → penerima terarsip otomatis.

## 9. Penerima (`/panel/penerima`)

- Kegunaan: melihat yang ditetapkan + filter program/periode.
- Isian: cari/filter saja — tanpa tambah/ubah/hapus langsung.
- Alur: daftar → detail (pengajuan asal + penetap).
- Aturan: lahir & batal hanya lewat keputusan pengajuan (sinkron selalu).

## 10. Informasi (`/informasi`, `/panel/informasi`)

- Kegunaan: pengumuman/jadwal/panduan; publik membaca, petugas mengelola.
- Isian (panel): judul, isi teks, jenis, program terkait (opsional), tayang–berakhir, saklar Terbit.
- Alur panel: daftar (filter/cari) → tambah/ubah → portal; portal: daftar (filter jenis) → detail → terkait program.
- Aturan: hanya terbit + dalam rentang yang tampil; draf/berakhir 404; isi di-escape.

## 11. Laporan (`/panel/laporan`)

- Kegunaan: rekap + unduh + cetak.
- Isian: pintasan periode / tanggal dd/mm/yyyy, program, status, cari.
- Alur: filter → ringkasan (total, tingkat, rata hari) → tabel → PDF/Excel/cetak.
- Aturan: batas 5.000 baris; semua unduhan tercatat di log; NIK samaran (penuh hanya Excel oleh Admin).

## 12. Pengguna & Peran (`/panel/pengguna`, `/panel/peran`, Admin)

- Kegunaan: kelola akun + matriks izin.
- Isian: nama/email/sandi/peran; centang izin per modul.
- Aturan: tak bisa hapus diri sendiri / admin terakhir; tercatat di log.

## 13. Pengaturan (`/panel/pengaturan`, Admin)

- Kegunaan: identitas + logo, penandatangan, ambang SLA (hari kalender) + batas MB, kontak WA, saklar registrasi.
- Alur: tab → simpan → berlaku langsung ke portal/panel/PDF + log (kunci, lama, baru).

## 14. Log (`/panel/log`, Admin)

- Kegunaan: audit siapa-apa-kapan (cari + sortir + paginasi). Tanpa isian selain filter.
