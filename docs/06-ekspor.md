# 06 — Ekspor Dokumen ke PDF / DOCX dan Gambar Mermaid

> Dokumen sumber: `README.md` + `docs/01-*.md` … `docs/05-*.md`.
> Skripsi butuh SATU PDF dan SATU DOCX + diagram sebagai gambar.

## 1. Gabung menjadi satu PDF (pandoc + LaTeX)

Install sekali:

```bash
# Ubuntu/Debian
sudo apt install pandoc texlive-xetex texlive-lang-other texlive-fonts-recommended
# Windows: unduh installer di pandoc.org, plus MiKTeX (https://miktex.org)
pandoc --version
```

Perintah gabung (dari akar proyek):

```bash
pandoc README.md docs/01-menjalankan-aplikasi.md docs/02-arsitektur.md \
  docs/03-panduan-pengguna.md docs/04-bahan-skripsi.md docs/05-persiapan-sidang.md \
  -o SIBANSOS-SBD-dokumentasi.pdf --pdf-engine=xelatex \
  -V mainfont="DejaVu Sans" -V monofont="DejaVu Sans Mono" \
  --toc --number-sections -V lang=id
```

Hasil: `SIBANSOS-SBD-dokumentasi.pdf` (daftar isi + nomor bab otomatis).

## 2. Gabung menjadi satu DOCX (untuk diedit di Word)

```bash
pandoc README.md docs/01-menjalankan-aplikasi.md docs/02-arsitektur.md \
  docs/03-panduan-pengguna.md docs/04-bahan-skripsi.md docs/05-persiapan-sidang.md \
  -o SIBANSOS-SBD-dokumentasi.docx --toc --number-sections
```

Buka di Word/LibreOffice → atur cover, header NIM/nama, dan nomor halaman
sesuai template kampus. Blok kode Mermaid mentah di DOCX perlu diganti gambar
(lihat §4).

## 3. Alternatif tanpa pandoc (VS Code)

1. Install ekstensi **Markdown PDF** atau **Markdown All in One** + **Marp**.
2. Buka tiap file → `Ctrl+Shift+P` → *Markdown PDF: Export (pdf)*.
3. Gabung PDF dengan PDFtk:
   `pdftk 1.pdf 2.pdf 3.pdf 4.pdf 5.pdf 6.pdf cat output gabungan.pdf`
   (atau lewat situs kampus/Adobe Acrobat).

## 4. Render diagram Mermaid menjadi gambar

Diagram ada di `docs/02-arsitektur.md` (ERD + stateDiagram) dan
`docs/04-bahan-skripsi.md` (use case + activity + sequence).

**Cara cepat (tanpa install):**

1. Buka <https://mermaid.live>.
2. Salin isi blok antara \`\`\`mermaid dan \`\`\` dari dokumen.
3. Tempel → pilih **PNG** atau **SVG** → *Download*.
4. Tempel gambar ke skripsi (beri nomor + judul gambar sesuai aturan kampus).

**Cara CLI (banyak diagram sekaligus):**

```bash
npm install -g @mermaid-js/mermaid-cli
mmdc -i docs/diagram-erd.mmd -o gambar-erd.png -b white
mmdc -i docs/diagram-status.mmd -o gambar-status.png -b white
```

Untuk itu, salin tiap blok Mermaid ke file `.mmd` tersendiri dulu
(mis. `diagram-erd.mmd`), lalu render satu per satu.

**Cara VS Code:** ekstensi *Markdown Preview Mermaid Support* menampilkan
diagram di pratinjau → klik kanan → simpan sebagai gambar (tergantung ekstensi).

## 5. Checklist sebelum cetak

- [ ] Semua `☐` di tabel Black Box (`docs/04` §7) sudah diisi √/× + tanggal.
- [ ] 25 screenshot (`docs/03` §5) sudah difoto dan diberi nomor gambar.
- [ ] Blok Mermaid sudah diganti gambar PNG/SVG (tidak ditempel sebagai kode).
- [ ] PDF lolos cek plagiarisme kampus; DOCX mengikuti template (font, margin).
