{{-- Layout panel Petugas/Admin: sidebar + topbar komponen, mode gelap, breadcrumb, flash. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Panel kerja SIBANSOS SBD — Dinas Sosial Kabupaten Sumba Barat Daya.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel') — {{ pengaturan('app.nama', 'SIBANSOS SBD') }}</title>
    <link rel="preload" href="/fonts/plus-jakarta-sans-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
    <script>
        try {
            var t = localStorage.getItem('sibansos-tema');
            if (t === 'gelap' || (!t && matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
            if (localStorage.getItem('sibansos-sidebar') === 'ciut') {
                document.documentElement.classList.add('sidebar-ciut');
            }
        } catch (e) {}
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="background-color: var(--latar); color: var(--teks);">
    <a href="#konten-panel" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-[60] focus:px-4 focus:py-2 focus:rounded" style="background-color: var(--mengkudu); color: #fff;">Lewati ke konten utama</a>

    <div x-data="panelSidebar()" @keydown.escape.window="drawer = false; menuPengguna = false">
        <div x-show="drawer" @click="drawer = false" class="fixed inset-0 z-30 bg-black/50 lg:hidden" style="display: none;" aria-hidden="true"></div>

        <x-panel.sidebar :aktif="trim($__env->yieldContent('menu-aktif', 'dashboard'))" />

        <div id="panel-wrap" class="transition-all">
            <x-panel.topbar />

            <main id="konten-panel" class="mx-auto w-full max-w-6xl px-4 py-6">
                @if (session('sukses'))
                    <x-ui.alert jenis="sukses" :pesan="session('sukses')" />
                @endif
                @if (session('galat'))
                    <x-ui.alert jenis="galat" :pesan="session('galat')" />
                @endif
                @yield('konten')
            </main>
        </div>
    </div>
</body>
</html>
