/*
 * Pratinjau tanggal dd/mm/yyyy -> "15 Okt 2026" (dipakai komponen panel/tanggal).
 * Tanpa JS, pratinjau dirender server. Bulan disingkat ala Indonesia.
 */
window.pratinjauTanggal = function (nilai) {
    const cocok = (nilai || '').match(/^(\d{2})\/(\d{2})\/(\d{4})$/);
    if (!cocok) {
        return '—';
    }
    const h = parseInt(cocok[1], 10);
    const b = parseInt(cocok[2], 10);
    const t = parseInt(cocok[3], 10);
    const namaBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    const d = new Date(t, b - 1, h);
    if (d.getFullYear() !== t || d.getMonth() !== b - 1 || d.getDate() !== h) {
        return 'Tanggal tidak valid';
    }

    return h + ' ' + namaBulan[b - 1] + ' ' + t;
};

/*
 * SIBANSOS SBD — state sidebar panel (Alpine).
 * Satu tombol topbar, dua perilaku: di desktop (>=1024px) menciutkan/
 * melebarkan sidebar, di mobile membuka/menutup drawer. State ciut
 * disimpan di localStorage; class pra-render di <head> mencegah kedip.
 */
window.panelSidebar = function () {
    const mq = window.matchMedia('(min-width: 1024px)');

    return {
        drawer: false,
        ciut: document.documentElement.classList.contains('sidebar-ciut'),
        desktop: mq.matches,
        menuPengguna: false,
        gelap: document.documentElement.classList.contains('dark'),

        init() {
            const selaras = (e) => {
                this.desktop = e.matches;
                if (e.matches) {
                    this.drawer = false;
                }
            };
            if (typeof mq.addEventListener === 'function') {
                mq.addEventListener('change', selaras);
            }
        },

        alihSidebar() {
            if (this.desktop) {
                this.ciut = !this.ciut;
                document.documentElement.classList.toggle('sidebar-ciut', this.ciut);
                try {
                    localStorage.setItem('sibansos-sidebar', this.ciut ? 'ciut' : 'lebar');
                } catch (e) {
                    // Perangkat mode privat: state hanya sesi ini.
                }
            } else {
                this.drawer = !this.drawer;
            }
        },

        labelTombol() {            if (this.desktop) {
                return this.ciut ? 'Perluas menu' : 'Ciutkan menu';
            }

            return this.drawer ? 'Tutup menu' : 'Buka menu';
        },

        terbukaTombol() {
            return this.desktop ? !this.ciut : this.drawer;
        },

        alihTema() {
            this.gelap = !this.gelap;
            document.documentElement.classList.toggle('dark', this.gelap);
            try {
                localStorage.setItem('sibansos-tema', this.gelap ? 'gelap' : 'terang');
            } catch (e) {
                // Perangkat mode privat: tema hanya sesi ini.
            }
        },
    };
};
