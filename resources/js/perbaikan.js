/*
 * SIBANSOS SBD — form perbaikan pengajuan (satu layar, tanpa langkah).
 * Cermin state berkas wizard (infoBerkas/pratinjau/statusBerkas + modal)
 * agar komponen kartu-berkas bisa dipakai ulang apa adanya.
 * Kirim tertahan sampai ada perubahan (kotor) dan anti dobel-klik.
 */
window.perbaikanPengajuan = function (namaDok, maksMb) {
    return {
        infoBerkas: {},
        pratinjau: {},
        statusBerkas: {},
        pratinjauBesar: null,
        modalUrl: null,
        pemicuPratinjau: null,
        namaDok: namaDok || {},
        maksMb: parseFloat(maksMb || '2'),
        kotor: false,
        mengirim: false,

        init() {
            this.$root.addEventListener('input', () => {
                this.kotor = true;
            });
            this.$root.addEventListener('change', () => {
                this.kotor = true;
            });
            window.addEventListener('pagehide', () => this.lepasSemua());
        },

        sebelumKirim() {
            this.mengirim = true;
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

        async berkasDipilih(event, kunci, bolehPdf) {
            const input = event.target;
            const file = input.files && input.files[0];
            if (!file) {
                return;
            }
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
            if (file.size > this.maksMb * 1024 * 1024) {
                this.statusBerkas[kunci] = { tahap: 'gagal', teks: 'Terlalu besar (' + this.ukuranTeks(file.size) + '), maksimal ' + String(this.maksMb).replace('.', ',') + ' MB.' };
                input.value = '';
                this.lepas(kunci);
                delete this.infoBerkas[kunci];
                delete this.pratinjau[kunci];
                return;
            }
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
