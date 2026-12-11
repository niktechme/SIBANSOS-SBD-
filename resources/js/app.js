/* SIBANSOS SBD — titik masuk JS publik. Ringan: hanya Alpine.js. */
import Alpine from 'alpinejs';
import './panel-sidebar';
import './wizard';
import './perbaikan';

window.Alpine = Alpine;
Alpine.start();

// Perangkat sentuh: pastikan kolom yang difokuskan tidak tertutup keyboard.
if (window.matchMedia('(pointer: coarse)').matches) {
    document.addEventListener('focusin', (e) => {
        const el = e.target;
        if (el instanceof HTMLElement && /^(INPUT|TEXTAREA|SELECT)$/.test(el.tagName)) {
            el.scrollIntoView({ block: 'center' });
        }
    });
}
