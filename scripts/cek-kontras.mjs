/*
 * SIBANSOS SBD — pemeriksa kontras WCAG 2.x (luminansi relatif).
 * Jalankan: node scripts/cek-kontras.mjs
 * Syarat: teks biasa >= 4,5:1, teks besar/ikon >= 3:1.
 * Keluar dengan kode 1 bila ada pasangan teks biasa yang gagal.
 */

function luminansi(heksa) {
    const h = heksa.replace('#', '');
    const kanal = [0, 2, 4]
        .map((i) => parseInt(h.substring(i, i + 2), 16) / 255)
        .map((v) => (v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4)));
    return 0.2126 * kanal[0] + 0.7152 * kanal[1] + 0.0722 * kanal[2];
}

function rasio(a, b) {
    const l1 = luminansi(a);
    const l2 = luminansi(b);
    return (Math.max(l1, l2) + 0.05) / (Math.min(l1, l2) + 0.05);
}

// [nama, warna teks, warna latar, wajib AA teks biasa?]
const pasangan = [
    // Mode terang
    ['Nila di Kapas (judul/latar)', '#1B2A49', '#F6EFE3', true],
    ['Arang di Kapas (teks isi)', '#1E1A17', '#F6EFE3', true],
    ['Redup di Kapas', '#5C554A', '#F6EFE3', true],
    ['Putih di Mengkudu (tombol utama)', '#FFFFFF', '#A23B2A', true],
    ['Mengkudu di Kapas (tautan)', '#A23B2A', '#F6EFE3', true],
    ['Badge Diajukan', '#1B2A49', '#E4E8F0', true],
    ['Badge Perlu Perbaikan', '#6B3F08', '#F3DFC0', true],
    ['Badge Dalam Verifikasi', '#1E1A17', '#C48A2C', true],
    ['Badge Disetujui', '#FFFFFF', '#3F6B4E', true],
    ['Badge Ditolak', '#7A2418', '#F4D9D4', true],
    // Header tabel panel (warna diatur di CSS, bukan inline, agar .dark berlaku)
    ['Header tabel terang', '#F6EFE3', '#1B2A49', true],
    ['Header tabel gelap', '#F1E9DA', '#0B111E', true],
    // Tab aktif panel
    ['Tab aktif terang', '#A23B2A', '#F6EFE3', true],
    ['Tab aktif gelap', '#D9705C', '#0F1624', true],
    // Tombol kecil baris aksi tabel panel
    ['Tombol Ubah terang', '#1B2A49', '#FFFDF8', true],
    ['Tombol Ubah gelap', '#C9D4EE', '#18223A', true],
    ['Tombol Hapus terang', '#7A2418', '#FFFDF8', true],
    ['Tombol Hapus gelap', '#F6CFC8', '#18223A', true],
    // Segmented aktif panel
    ['Segmen aktif terang', '#F6EFE3', '#1B2A49', true],
    ['Segmen aktif gelap', '#0B111E', '#C9D4EE', true],
    // Mode gelap
    ['[gelap] Isi di Latar', '#F1E9DA', '#0F1624', true],
    ['[gelap] Redup di Latar', '#B9B2A3', '#0F1624', true],
    ['[gelap] Isi di Kartu', '#F1E9DA', '#18223A', true],
    ['[gelap] Teks tombol utama di #D9705C', '#0B111E', '#D9705C', true],
    ['[gelap] Badge Diajukan', '#D5DDF2', '#1B2A49', true],
    ['[gelap] Badge Perlu Perbaikan', '#F3DFC0', '#3A2708', true],
    ['[gelap] Badge Verifikasi', '#1E1A17', '#E0A83E', true],
    ['[gelap] Badge Disetujui', '#FFFFFF', '#2F6B45', true],
    ['[gelap] Badge Ditolak', '#F6CFC8', '#4A140C', true],
    // Kolom form mode gelap
    ['[gelap] Teks input di latar input', '#F1E9DA', '#131C30', true],
    ['[gelap] Placeholder di latar input', '#B9B2A3', '#131C30', true],
    ['[gelap] Cincin fokus di latar input', '#E0A83E', '#131C30', true],
    // Sakelar (kenop di atas rel, dua mode)
    ['Sakelar nyala terang (kenop di rel)', '#FFFFFF', '#A23B2A', true],
    ['Sakelar mati terang (kenop di rel)', '#FFFFFF', '#5C554A', true],
    ['[gelap] Sakelar nyala (kenop di rel)', '#0B111E', '#D9705C', true],
    ['[gelap] Sakelar mati (kenop di rel)', '#0B111E', '#B9B2A3', true],
    // Pasangan terlarang (dokumentasi, tidak diwajibkan lulus)
    ['[LARANGAN] Emas sebagai teks di Kapas', '#C48A2C', '#F6EFE3', false],
    ['[LARANGAN] Putih di #D9705C (tombol gelap)', '#FFFFFF', '#D9705C', false],
];

let gagal = 0;
console.log('Pasangan'.padEnd(44) + 'Rasio      Hasil');
for (const [nama, teks, latar, wajib] of pasangan) {
    const r = rasio(teks, latar);
    const lulus = r >= 4.5;
    const status = lulus ? 'LULUS' : wajib ? 'GAGAL' : 'gagal sesuai aturan (dilarang dipakai)';
    if (!lulus && wajib) {
        gagal += 1;
    }
    console.log(nama.padEnd(44) + r.toFixed(2) + ':1    ' + status);
}

if (gagal > 0) {
    console.error(`\n${gagal} pasangan GAGAL. Perbaiki nilai heksa di resources/css/tokens.css.`);
    process.exit(1);
}
console.log('\nSemua pasangan wajib LULUS WCAG AA.');
