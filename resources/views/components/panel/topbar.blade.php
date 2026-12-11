{{-- Topbar panel: SATU tombol menu yang selalu terlihat (tanpa x-show),
     berperilaku ganda — ciut/lebar di desktop, drawer di mobile. --}}
<header id="panel-topbar" class="sticky top-0 z-20 border-b" style="background-color: var(--permukaan); border-color: var(--garis);">
    <div class="flex min-h-[64px] items-center gap-2 px-4">
        <button
            type="button"
            @click="alihSidebar()"
            :aria-label="typeof labelTombol === 'function' ? labelTombol() : 'Buka menu'"
            :aria-expanded="typeof terbukaTombol === 'function' ? (terbukaTombol() ? 'true' : 'false') : 'false'"
            aria-controls="panel-sidebar"
            aria-label="Buka menu"
            class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded"
            style="color: var(--teks);"
        >
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </button>

        <div class="min-w-0 flex-1">
            @yield('breadcrumb')
        </div>

        <button
            type="button"
            @click="alihTema()"
            :aria-label="typeof gelap === 'boolean' ? (gelap ? 'Beralih ke mode terang' : 'Beralih ke mode gelap') : 'Beralih ke mode gelap'"
            :aria-pressed="typeof gelap === 'boolean' ? (gelap ? 'true' : 'false') : 'false'"
            aria-label="Beralih ke mode gelap"
            class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded border"
            style="border-color: var(--garis); color: var(--teks);"
        >
            <svg class="hanya-terang" width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 13.5A8 8 0 0 1 10.5 4 8 8 0 1 0 20 13.5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
            <svg class="hanya-gelap" width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="4.5" stroke="currentColor" stroke-width="2"/><path d="M12 2v2.5M12 19.5V22M2 12h2.5M19.5 12H22M4.6 4.6l1.8 1.8M17.6 17.6l1.8 1.8M19.4 4.6l-1.8 1.8M6.4 17.6l-1.8 1.8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
        </button>

        <div class="relative">
            <button type="button" @click="menuPengguna = !menuPengguna" @click.outside="menuPengguna = false" class="inline-flex min-h-[44px] items-center gap-2 rounded border px-3" style="border-color: var(--garis); color: var(--teks);" aria-haspopup="menu" :aria-expanded="menuPengguna ? 'true' : 'false'">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-full text-sm font-bold" style="background-color: var(--nila); color: #fff;" aria-hidden="true">{{ mb_substr(auth()->user()->name ?? 'T', 0, 1) }}</span>
                <span class="hidden text-left leading-tight sm:block">
                    <span class="block max-w-[140px] truncate text-sm font-semibold">{{ auth()->user()->name ?? 'Tamu' }}</span>
                    <span class="block text-xs opacity-70">{{ auth()->user()?->getRoleNames()->first() ?? 'Tamu' }}</span>
                </span>
            </button>
            <div x-show="menuPengguna" class="absolute right-0 z-30 mt-2 w-48 rounded border py-1" style="display: none; background-color: var(--permukaan); border-color: var(--garis);" role="menu">
                <p class="px-4 py-2 text-sm leading-tight" style="color: var(--teks);">
                    <span class="block font-semibold">{{ auth()->user()->name ?? 'Tamu' }}</span>
                    <span class="opacity-70">{{ auth()->user()?->getRoleNames()->first() ?? 'Tamu' }}</span>
                </p>
                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit" role="menuitem" class="flex min-h-[44px] w-full items-center px-4 text-left text-[15px]" style="color: var(--teks);">Keluar</button>
                </form>
            </div>
        </div>
    </div>
</header>
