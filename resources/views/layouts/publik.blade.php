<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ pengaturan('app.nama', 'SIBANSOS SBD') }} — Sistem Informasi Bantuan Sosial Kabupaten Sumba Barat Daya.">
    <title>@yield('title', pengaturan('app.nama', 'SIBANSOS SBD'))</title>
    <link rel="preload" href="/fonts/plus-jakarta-sans-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen" style="background-color: var(--latar); color: var(--teks);">
    <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:px-4 focus:py-2 focus:rounded" style="background-color: var(--nila); color: #fff;">Lewati ke konten utama</a>

    @php
        $tautanPublik = [
            ['label' => 'Program', 'href' => '/program', 'aktif' => request()->routeIs('program.*')],
            ['label' => 'Informasi', 'href' => '/informasi', 'aktif' => request()->routeIs('informasi.*')],
            ['label' => 'Cek Status', 'href' => '/cek-status', 'aktif' => request()->routeIs('cek-status.*')],
        ];
        if (auth()->check()) {
            $tautanPublik[] = ['label' => 'Pengajuan Saya', 'href' => '/pengajuan-saya', 'aktif' => request()->routeIs('pengajuan.*')];
        }
    @endphp
    <header style="background-color: var(--nila); color: #f6efe3;">
        <div class="mx-auto max-w-5xl px-4">
            <div class="flex min-h-[64px] items-center justify-between gap-4 py-3">
                <a href="/" class="flex min-h-[44px] items-center gap-3">
                    @if (\App\Support\Pengaturan::logoUrl())
                        <img src="{{ \App\Support\Pengaturan::logoUrl() }}" alt="Logo {{ pengaturan('app.nama', 'SIBANSOS SBD') }}" class="h-10 w-10 rounded object-contain" style="background-color: var(--emas-lontar); border-radius: var(--radius);">
                    @else
                        <img src="{{ asset(\App\Support\Pengaturan::LOGO_BAWAAN) }}" alt="Lambang Kabupaten Sumba Barat Daya" class="h-10 w-10 rounded object-contain" style="background-color: #ffffff; border-radius: var(--radius);">
                    @endif
                    <span>
                        <span class="font-judul block text-lg leading-tight font-semibold">{{ pengaturan('app.nama', 'SIBANSOS SBD') }}</span>
                        <span class="block text-xs leading-tight opacity-90">{{ pengaturan('instansi.nama', 'Dinas Sosial Kab. Sumba Barat Daya') }}</span>
                    </span>
                </a>
                <nav aria-label="Navigasi utama" class="hidden items-center gap-1 text-sm md:flex">
                    @foreach ($tautanPublik as $tautan)
                        <a
                            href="{{ $tautan['href'] }}"
                            @if ($tautan['aktif']) aria-current="page" @endif
                            class="min-h-[44px] inline-flex items-center rounded px-3 underline-offset-4 hover:underline {{ $tautan['aktif'] ? 'font-bold underline' : '' }}"
                        >{{ $tautan['label'] }}</a>
                    @endforeach
                    @auth
                        <span class="hidden max-w-[10rem] truncate text-sm opacity-80 lg:inline">{{ auth()->user()->name }}</span>
                        <form method="POST" action="/logout" class="inline">
                            @csrf
                            <button type="submit" class="min-h-[44px] inline-flex items-center rounded px-4 font-semibold" style="background-color: var(--mengkudu); color: #fff;">Keluar</button>
                        </form>
                    @else
                        @if (pengaturan('registrasi.buka', true))
                        <a href="/register" class="min-h-[44px] inline-flex items-center rounded px-3 underline-offset-4 hover:underline">Daftar</a>
                        @endif
                        <a href="/login" class="min-h-[44px] inline-flex items-center rounded px-4 font-semibold" style="background-color: var(--mengkudu); color: #fff;">Masuk</a>
                    @endauth
                </nav>
                <details class="md:hidden">
                    <summary class="inline-flex min-h-[44px] min-w-[44px] cursor-pointer items-center justify-center rounded" aria-label="Buka menu navigasi" style="color: #f6efe3;">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </summary>
                    <nav aria-label="Navigasi utama seluler" class="flex flex-col gap-1 pb-3 text-sm">
                        @foreach ($tautanPublik as $tautan)
                            <a
                                href="{{ $tautan['href'] }}"
                                @if ($tautan['aktif']) aria-current="page" @endif
                                class="inline-flex min-h-[44px] items-center rounded px-3 underline-offset-4 hover:underline {{ $tautan['aktif'] ? 'font-bold underline' : '' }}"
                            >{{ $tautan['label'] }}</a>
                        @endforeach
                        @auth
                            <span class="px-3 text-sm opacity-80">{{ auth()->user()->name }}</span>
                            <form method="POST" action="/logout">
                                @csrf
                                <button type="submit" class="inline-flex min-h-[44px] items-center rounded px-4 font-semibold" style="background-color: var(--mengkudu); color: #fff;">Keluar</button>
                            </form>
                        @else
                            @if (pengaturan('registrasi.buka', true))
                            <a href="/register" class="inline-flex min-h-[44px] items-center rounded px-3 underline-offset-4 hover:underline">Daftar akun baru</a>
                            @endif
                            <a href="/login" class="inline-flex min-h-[44px] items-center rounded px-4 font-semibold" style="background-color: var(--mengkudu); color: #fff;">Masuk</a>
                        @endauth
                    </nav>
                </details>
            </div>
        </div>
        <div aria-hidden="true" style="background-color: var(--emas-lontar);">
            <div class="mx-auto max-w-5xl px-4 py-1 text-[#1e1a17]">
                @include('components.ui.motif', ['nama' => 'belah-ketupat'])
            </div>
        </div>
    </header>

    <main id="konten" class="mx-auto w-full max-w-5xl px-4 py-8">
        @if (session('sukses'))
            <x-ui.alert jenis="sukses" :pesan="session('sukses')" />
        @endif
        @if (session('galat'))
            <x-ui.alert jenis="galat" :pesan="session('galat')" />
        @endif
        @yield('konten')
    </main>

    <footer style="background-color: var(--nila); color: #f6efe3;">
        <div aria-hidden="true" class="overflow-hidden" style="background-color: var(--emas-lontar); color: #1e1a17;">
            <div class="mx-auto max-w-5xl px-4 py-1">
                @include('components.ui.motif', ['nama' => 'zigzag'])
            </div>
        </div>
        <div class="mx-auto max-w-5xl px-4 py-6 text-sm">
            <p class="font-semibold">{{ pengaturan('app.nama', 'SIBANSOS SBD') }} — {{ pengaturan('instansi.nama', 'Dinas Sosial Kabupaten Sumba Barat Daya') }}</p>
            <p class="mt-1 opacity-80">Sistem Informasi Bantuan Sosial untuk transparansi dan akuntabilitas pelayanan.</p>
            <nav aria-label="Tautan footer" class="mt-3 flex flex-wrap gap-x-4 gap-y-2">
                <a href="/program" class="inline-flex min-h-[44px] items-center underline underline-offset-4">Program</a>
                <a href="/informasi" class="inline-flex min-h-[44px] items-center underline underline-offset-4">Informasi</a>
                <a href="/cek-status" class="inline-flex min-h-[44px] items-center underline underline-offset-4">Cek Status</a>
            </nav>
            @if (pengaturan('instansi.alamat') || pengaturan('instansi.telepon') || pengaturan('instansi.email'))
                <p class="mt-2 opacity-80">{{ implode(' · ', array_filter([pengaturan('instansi.alamat'), pengaturan('instansi.telepon'), pengaturan('instansi.email')])) }}</p>
            @endif
            @if (\App\Support\Pengaturan::wa() || pengaturan('bantuan.telepon'))
                <p class="mt-3 flex flex-wrap gap-2">
                    @if (\App\Support\Pengaturan::wa())
                        <a href="{{ \App\Support\Pengaturan::wa() }}" target="_blank" rel="noopener" class="inline-flex min-h-[44px] items-center gap-2 rounded px-4 py-2 font-semibold" style="background-color: var(--mengkudu); color: #fff; border-radius: var(--radius);">Butuh bantuan? Hubungi via WhatsApp</a>
                    @endif
                    @if (pengaturan('bantuan.telepon'))
                        <a href="tel:{{ preg_replace('/[^0-9+]/', '', (string) pengaturan('bantuan.telepon')) }}" class="inline-flex min-h-[44px] items-center rounded border-2 px-4 py-2 font-semibold" style="border-color: #f6efe3; color: #f6efe3; border-radius: var(--radius);">Telp {{ pengaturan('bantuan.telepon') }}</a>
                    @endif
                </p>
            @endif
        </div>
    </footer>
</body>
</html>
