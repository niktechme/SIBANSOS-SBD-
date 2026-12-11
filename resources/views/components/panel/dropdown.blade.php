{{-- Dropdown aksi panel: menu di-teleport ke body + posisi fixed dari tombol,
     sehingga tidak terpotong wadah overflow-x dan tidak menimpa baris lain.
     Menutup via klik-di-luar / Esc / scroll / resize; membuka ke atas bila
     ruang bawah tidak cukup. Lebar menu w-44 = 176px (sinkron dengan JS). --}}
@props(['label' => 'Aksi'])

<div
    x-data="{
        buka: false,
        gaya: {},
        bukaMenu() {
            const r = this.$refs.tombol.getBoundingClientRect();
            const lebar = 176;
            const kiri = Math.max(8, Math.min(r.right - lebar, window.innerWidth - lebar - 8));
            this.gaya = { left: kiri + 'px', top: (r.bottom + 4) + 'px' };
            this.buka = true;
            this.$nextTick(() => {
                const m = this.$refs.menu.getBoundingClientRect();
                if (m.bottom > window.innerHeight - 8) {
                    this.gaya = { left: kiri + 'px', top: Math.max(8, r.top - m.height - 4) + 'px' };
                }
            });
        },
        tutup() { this.buka = false; }
    }"
    @keydown.escape.window="tutup()"
    @resize.window="tutup()"
    x-init="document.addEventListener('scroll', () => tutup(), true)"
    class="relative inline-block"
>
    <button
        type="button"
        x-ref="tombol"
        @click="buka ? tutup() : bukaMenu()"
        :aria-expanded="buka ? 'true' : 'false'"
        aria-haspopup="menu"
        class="inline-flex min-h-[44px] items-center gap-1 rounded border px-3 py-2 text-sm font-semibold whitespace-nowrap"
        style="border-color: var(--garis); color: var(--teks); border-radius: var(--radius);"
    >
        {{ $label }}
        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m4 6 4 4 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
    <template x-teleport="body">
        <div
            x-show="buka"
            x-ref="menu"
            :style="gaya"
            @click.outside="tutup()"
            class="fixed z-50 w-44 py-1"
            style="display: none; background-color: var(--permukaan); border: 2px solid var(--garis); border-radius: var(--radius);"
            role="menu"
        >
            {{ $slot }}
        </div>
    </template>
</div>
