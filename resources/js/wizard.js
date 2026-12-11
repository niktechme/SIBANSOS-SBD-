/*
 * SIBANSOS SBD — wizard pengajuan (progressive enhancement).
 * Tanpa JS: satu form panjang 4 fieldset, validasi di server.
 * Dengan Alpine: selangkah per layar, galat inline per langkah, dan kompres
 * gambar via Canvas (tanpa pustaka). Validasi akhir SELALU di server.
 * Isian teks dipulihkan server (old input) saat validasi gagal.
 */
window.wizardPengajuan = function (awal, dokumenSemua, bentrokProgram, namaDok) {
    return {
        langkah: 1,
        programDipilih: '',
        fields: awal || {},
        dokumen: dokumenSemua || {},
        bentrok: bentrokProgram || {},
        namaDok: namaDok || {},
        pratinjauBesar: null,
        modalUrl: null,
        pemicuPratinjau: null,
        infoBerkas: {},
        pratinjau: {},
        statusBerkas: {},
        galatLangkah: [],
        ringkasanProgram: '',
        setuju: false,
        mengirim: false,

        init() {
            const langkahAwal = parseInt(this.$root.dataset.langkahAwal || '1', 10);
            if (langkahAwal >= 1 && langkahAwal <= 4) {
                this.langkah = langkahAwal;
            }
            this.programDipilih = this.$root.querySelector('#f-program_id')?.value || '';
            this.perbaruiDokumen();
            this.$root.addEventListener('input', (e) => this.bersihkanGalat(e.target));
            this.$root.addEventListener('change', (e) => this.bersihkanGalat(e.target));
            window.addEventListener('pagehide', () => this.lepasSemua());
            this.$root.querySelectorAll('.ribuan').forEach((el) => {
                el.addEventListener('blur', () => {
                    const angka = (el.value || '').replace(/\D/g, '');
                    if (angka !== '') {
                        el.value = angka.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                    }
                });
                el.addEventListener('focus', () => {
                    el.value = (el.value || '').replace(/\D/g, '');
                });
            });
        },

        ke(n) {
            this.langkah = n;
            this.galatLangkah = [];
            const gerak = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            window.scrollTo({ top: 0, behavior: gerak ? 'auto' : 'smooth' });
        },

        namaLangkah() {
            return ['', 'Data diri', 'Pilih program', 'Unggah berkas', 'Tinjau dan kirim'][this.langkah] || '';
        },

        sebelumKirim() {
            this.$root.querySelectorAll('.ribuan').forEach((el) => {
                el.value = (el.value || '').replace(/\D/g, '');
            });
            this.mengirim = true;
        },

        pesanUntuk(el) {
            if (el.dataset.pesan && !el.validity.valid) {
                return el.dataset.pesan;
            }
            if (el.validity.valueMissing) {
                return 'Kolom ini wajib diisi.';
            }
            if (el.validity.typeMismatch || el.validity.patternMismatch) {
                return 'Format isian ini belum tepat.';
            }
            if (el.validity.rangeUnderflow || el.validity.rangeOverflow) {
                return 'Nilai di luar batas yang diizinkan.';
            }

            return 'Isian ini belum valid.';
        },

        tandaiGalat(el, pesan) {
            el.setAttribute('aria-invalid', 'true');
            let id = el.getAttribute('aria-describedby');
            if (!id || !document.getElementById(id)) {
                id = el.id + '-galat';
                el.setAttribute('aria-describedby', id);
            }
            let wadah = document.getElementById(id);
            if (!wadah) {
                wadah = document.createElement('p');
                wadah.id = id;
                wadah.className = 'mt-1 text-sm font-semibold';
                wadah.style.color = 'var(--mengkudu)';
                el.closest('div').appendChild(wadah);
            }
            wadah.textContent = pesan;
        },

        bersihkanGalat(el) {
            if (!el || !el.removeAttribute) {
                return;
            }
            el.removeAttribute('aria-invalid');
            const id = el.getAttribute('aria-describedby');
            if (id && id.endsWith('-galat')) {
                const wadah = document.getElementById(id);
                if (wadah && wadah.textContent) {
                    wadah.textContent = '';
                }
            }
        },

        periksaLangkah() {
            const fs = this.$root.querySelector('[data-langkah="' + this.langkah + '"]');
            const galat = [];
            if (fs) {
                fs.querySelectorAll('[required]').forEach((el) => {
                    if (el.type === 'file') {
                        const kunci = el.dataset.berkas;
                        // Fokus diarahkan ke label tombol yang terlihat (input disembunyikan).
                        const label = document.getElementById('pilih-' + kunci) || el;
                        if (!el.files || el.files.length === 0) {
                            const pesan = el.dataset.pesan || 'Berkas wajib dipilih.';
                            this.tandaiGalat(el, pesan);
                            galat.push({ el: label, pesan });
                        } else if (this.statusBerkas[kunci]?.tahap === 'gagal') {
                            const pesan = this.statusBerkas[kunci]?.teks || 'Berkas ini bermasalah, pilih ulang.';
                            this.tandaiGalat(el, pesan);
                            galat.push({ el: label, pesan });
                        }
                        return;
                    }
                    if (el.type === 'checkbox') {
                        if (!el.checked) {
                            const pesan = el.dataset.pesan || 'Wajib dicentang.';
                            this.tandaiGalat(el, pesan);
                            galat.push({ el, pesan });
                        }
                        return;
                    }
                    if (!el.checkValidity()) {
                        const pesan = this.pesanUntuk(el);
                        this.tandaiGalat(el, pesan);
                        galat.push({ el, pesan });
                    }
                });
            }
            this.galatLangkah = galat;
            if (this.langkah === 2 && this.programDipilih !== '' && this.bentrok[this.programDipilih]) {
                const pilih = this.$root.querySelector('#f-program_id');
                const pesan = this.bentrok[this.programDipilih];
                this.tandaiGalat(pilih, pesan);
                galat.push({ el: pilih, pesan });
                this.galatLangkah = galat;
            }
            if (this.langkah === 1) {
                this.validasiTanggal(galat);
                this.galatLangkah = galat;
            }
            if (galat.length > 0 && galat[0].el.focus) {
                galat[0].el.focus({ preventScroll: false });
            }

            return galat.length === 0;
        },

        validasiTanggal(galat) {
            const h = parseInt(this.$root.querySelector('#f-lahir-hari')?.value || '0', 10);
            const b = parseInt(this.$root.querySelector('#f-lahir-bulan')?.value || '0', 10);
            const t = parseInt(this.$root.querySelector('#f-lahir-tahun')?.value || '0', 10);
            const el = this.$root.querySelector('#f-lahir-tahun');
            if (!h || !b || !t) {
                return;
            }
            const d = new Date(t, b - 1, h);
            if (d.getFullYear() !== t || d.getMonth() !== b - 1 || d.getDate() !== h) {
                const pesan = 'Tanggal lahir tidak valid, periksa kembali.';
                this.tandaiGalat(el, pesan);
                galat.push({ el, pesan });

                return;
            }
            let usia = new Date().getFullYear() - t;
            const m = new Date().getMonth() - (b - 1);
            if (m < 0 || (m === 0 && new Date().getDate() < h)) {
                usia -= 1;
            }
            if (usia < 17 || usia > 100) {
                const pesan = 'Umumnya pemohon berusia 17 sampai 100 tahun.';
                this.tandaiGalat(el, pesan);
                galat.push({ el, pesan });
            }
        },

        lanjut(n) {
            if (!this.periksaLangkah()) {
                return;
            }
            if (n === 4) {
                const pilih = this.$root.querySelector('#f-program_id');
                if (pilih && pilih.selectedIndex >= 0) {
                    this.ringkasanProgram = pilih.options[pilih.selectedIndex].text;
                }
            }
            this.perbaruiDokumen();
            this.ke(n);
        },

        kembali(n) {
            this.perbaruiDokumen();
            this.ke(n);
        },

        samarkan(nik) {
            const t = (nik || '').replace(/\D/g, '');
            if (t.length <= 4) {
                return t;
            }

            return '*'.repeat(t.length - 4) + t.slice(-4);
        },

        perbaruiDokumen() {
            const pilih = this.$root.querySelector('#f-program_id');
            const pid = pilih ? pilih.value : '';
            const peta = this.dokumen[pid] || [];
            const wajib = {};
            peta.forEach((d) => {
                wajib[String(d.id)] = !!d.wajib;
            });
            this.$root.querySelectorAll('[data-grup-berkas]').forEach((grup) => {
                const cocok = pid === '' || String(grup.dataset.grupBerkas) === String(pid);
                grup.style.display = cocok ? '' : 'none';
                grup.querySelectorAll('input[type="file"]').forEach((input) => {
                    const kunci = input.dataset.berkas;
                    if (!cocok) {
                        input.value = '';
                        input.removeAttribute('required');
                        this.lepas(kunci);
                        delete this.infoBerkas[kunci];
                        delete this.pratinjau[kunci];
                        delete this.statusBerkas[kunci];
                        this.bersihkanGalat(input);

                        return;
                    }
                    if (wajib[kunci]) {
                        input.setAttribute('required', 'required');
                    } else {
                        input.removeAttribute('required');
                    }
                    const bintang = document.getElementById('wajib-' + kunci);
                    if (bintang) {
                        bintang.style.display = wajib[kunci] ? '' : 'none';
                    }
                });
            });
        },

        ukuranTeks(byte) {
            if (byte < 1024) {
                return byte + ' B';
            }
            if (byte < 1048576) {
                return Math.round(byte / 1024) + ' KB';
            }

            return (byte / 1048576).toFixed(1).replace('.', ',') + ' MB';
        },

        hapusBerkas(kunci, idInput) {
            const input = document.getElementById(idInput);
            if (input) {
                input.value = '';
            }
            this.lepas(kunci);
            delete this.infoBerkas[kunci];
            delete this.pratinjau[kunci];
            delete this.statusBerkas[kunci];
            const tombol = document.getElementById('pilih-' + kunci);
            if (tombol) {
                tombol.focus();
            }
        },

        lepas(kunci) {
            const url = this.pratinjau[kunci];
            if (url) {
                try {
                    URL.revokeObjectURL(url);
                } catch (e) {
                    // Abaikan.
                }
            }
        },

        lepasSemua() {
            Object.keys(this.pratinjau).forEach((kunci) => this.lepas(kunci));
            if (this.modalUrl) {
                try {
                    URL.revokeObjectURL(this.modalUrl);
                } catch (e) {
                    // Abaikan.
                }
                this.modalUrl = null;
            }
        },

        bukaPratinjau(kunci) {
            const input = document.getElementById('f-berkas-' + kunci);
            const file = input?.files?.[0];
            if (!file) {
                return;
            }
            if (this.modalUrl) {
                try {
                    URL.revokeObjectURL(this.modalUrl);
                } catch (e) {
                    // Abaikan.
                }
            }
            this.modalUrl = URL.createObjectURL(file);
            this.pratinjauBesar = { url: this.modalUrl, nama: file.name, gambar: file.type.startsWith('image/') };
            this.pemicuPratinjau = document.activeElement;
            this.$nextTick(() => document.getElementById('tutup-pratinjau')?.focus());
        },

        tutupPratinjau() {
            if (this.modalUrl) {
                try {
                    URL.revokeObjectURL(this.modalUrl);
                } catch (e) {
                    // Abaikan.
                }
                this.modalUrl = null;
            }
            this.pratinjauBesar = null;
            if (this.pemicuPratinjau?.focus) {
                this.pemicuPratinjau.focus();
                this.pemicuPratinjau = null;
            }
        },

        namaDuplikat(kunci) {
            const a = this.infoBerkas[kunci];
            if (!a) {
                return '';
            }
            for (const [k, b] of Object.entries(this.infoBerkas)) {
                if (k !== String(kunci) && b && b.nama === a.nama && b.ukuranByte === a.ukuranByte) {
                    return this.namaDok[k] || ('kolom ' + k);
                }
            }

            return '';
        },

        wajibHilang() {
            const daftar = (this.dokumen[this.programDipilih] || []).filter((d) => d.wajib);

            return daftar
                .filter((d) => !(this.infoBerkas[d.id] && this.statusBerkas[d.id]?.tahap === 'siap'))
                .map((d) => d.nama || ('Dokumen ' + d.id));
        },

        async berkasDipilih(event, kunci, bolehPdf) {
            const input = event.target;
            const file = input.files && input.files[0];
            if (!file) {
                return;
            }
            const maksMB = parseFloat(this.$root.dataset.maksMb || '2');
            const namaOk = bolehPdf
                ? /\.(jpe?g|png|pdf)$/i.test(file.name)
                : /\.(jpe?g|png)$/i.test(file.name);
            if (!namaOk) {
                this.statusBerkas[kunci] = { tahap: 'gagal', teks: 'Jenis berkas tidak didukung.' };
                input.value = '';
                this.lepas(kunci);
                delete this.infoBerkas[kunci];
                delete this.pratinjau[kunci];
                return;
            }
            if (file.size > maksMB * 1024 * 1024) {
                this.statusBerkas[kunci] = { tahap: 'gagal', teks: 'Terlalu besar (' + this.ukuranTeks(file.size) + '), maksimal ' + String(maksMB).replace('.', ',') + ' MB.' };
                input.value = '';
                this.lepas(kunci);
                delete this.infoBerkas[kunci];
                delete this.pratinjau[kunci];
                return;
            }
            this.bersihkanGalat(input);
            this.lepas(kunci);
            this.statusBerkas[kunci] = { tahap: 'memproses', teks: 'Memproses…' };
            this.infoBerkas[kunci] = { nama: file.name, ukuran: this.ukuranTeks(file.size), ukuranByte: file.size, gambar: file.type.startsWith('image/'), dimampatkan: false, asal: this.ukuranTeks(file.size) };
            this.pratinjau[kunci] = file.type.startsWith('image/') ? URL.createObjectURL(file) : null;
            if (!file.type.startsWith('image/')) {
                this.statusBerkas[kunci] = { tahap: 'siap', teks: 'Siap dikirim.' };
                return;
            }
            try {
                const kecil = await this.mampatkan(file);
                this.lepas(kunci);
                const dt = new DataTransfer();
                dt.items.add(kecil);
                input.files = dt.files;
                this.infoBerkas[kunci] = { nama: kecil.name, ukuran: this.ukuranTeks(kecil.size), ukuranByte: kecil.size, gambar: true, dimampatkan: true, asal: this.ukuranTeks(file.size) };
                this.pratinjau[kunci] = URL.createObjectURL(kecil);
                this.statusBerkas[kunci] = { tahap: 'siap', teks: 'Siap dikirim.' };
            } catch (e) {
                this.statusBerkas[kunci] = { tahap: 'siap', teks: 'Siap dikirim (berkas asli).' };
            }
        },

        mampatkan(file) {
            return new Promise((selesai, gagal) => {
                const img = new Image();
                img.onload = () => {
                    try {
                        const batas = 1280;
                        const skala = Math.min(1, batas / Math.max(img.width, img.height));
                        const w = Math.max(1, Math.round(img.width * skala));
                        const h = Math.max(1, Math.round(img.height * skala));
                        const kanvas = document.createElement('canvas');
                        kanvas.width = w;
                        kanvas.height = h;
                        kanvas.getContext('2d').drawImage(img, 0, 0, w, h);
                        kanvas.toBlob((blob) => {
                            if (!blob) {
                                gagal(new Error('gagal'));
                                return;
                            }
                            selesai(new File([blob], file.name.replace(/\.[^.]+$/, '') + '.jpg', { type: 'image/jpeg' }));
                        }, 'image/jpeg', 0.75);
                    } catch (e) {
                        gagal(e);
                    }
                };
                img.onerror = gagal;
                img.src = URL.createObjectURL(file);
            });
        },
    };
};
