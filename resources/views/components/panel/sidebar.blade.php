{{-- Sidebar panel: struktur dari MenuPanel (kelompok + izin), drawer di mobile,
     ciut/lebar di desktop. Label disembunyikan lewat CSS (.sidebar-ciut) agar
     tetap terbaca tanpa JS; judul kelompok menjadi garis pemisah saat ciut;
     ikon selalu punya title + aria-label. --}}
@props(['aktif' => 'dashboard'])

@php
    $menuKelompok = \App\Support\MenuPanel::untuk(auth()->user());
    $namaPeran = auth()->user()?->getRoleNames()->first();
    $subjudulPanel = $namaPeran === 'Administrator' ? 'Panel Administrator' : 'Panel Petugas';
    $logoPanel = \App\Support\Pengaturan::logoUrl();
    $namaApp = pengaturan('app.nama', 'SIBANSOS SBD');
@endphp

<aside
    id="panel-sidebar"
    aria-label="Navigasi panel"
    class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col transition-all lg:translate-x-0"
    :class="{ '-translate-x-full': !drawer }"
    style="background-color: var(--sidebar, var(--nila)); color: #f6efe3;"
>
    <div class="flex min-h-[64px] shrink-0 items-center gap-3 border-b border-white/15 px-4">
        @if ($logoPanel)
            <img src="{{ $logoPanel }}" alt="Logo {{ $namaApp }}" class="h-10 w-10 shrink-0 rounded object-contain" style="background-color: var(--emas-lontar); border-radius: var(--radius);">
        @else
            <img src="{{ asset(\App\Support\Pengaturan::LOGO_BAWAAN) }}" alt="Lambang Kabupaten Sumba Barat Daya" class="h-10 w-10 shrink-0 rounded object-contain" style="background-color: #ffffff; border-radius: var(--radius);">
        @endif
        <span class="label-sidebar leading-tight">
            <span class="font-judul block text-base font-semibold">{{ $namaApp }}</span>
            <span class="block text-[11px] opacity-80">{{ $subjudulPanel }}</span>
        </span>
    </div>

    <nav class="min-h-0 flex-1 overflow-y-auto px-2 py-3" aria-label="Menu panel">
        @foreach ($menuKelompok as $grup)
            @if ($grup['judul'] !== null)
                <p class="judul-kelompok" aria-hidden="true"><span>{{ $grup['judul'] }}</span></p>
            @endif
            <ul class="space-y-1">
                @foreach ($grup['item'] as $item)
                    <li>
                        <a
                            href="{{ $item['href'] }}"
                            title="{{ $item['label'] }}"
                            aria-label="{{ $item['label'] }}{{ $item['lencana'] > 0 ? ', '.$item['lencana'].' perlu ditindak' : '' }}"
                            @if ($aktif === $item['kunci']) aria-current="page" @endif
                            class="tautan-panel flex min-h-[44px] items-center gap-3 rounded px-3 py-2 text-[15px] font-semibold"
                            style="{{ $aktif === $item['kunci'] ? 'background-color: var(--emas-lontar); color: var(--arang);' : 'color: #f6efe3;' }}"
                        >
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true" class="shrink-0"><path d="{{ $item['ikon'] }}" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            <span class="label-sidebar flex-1">{{ $item['label'] }}</span>
                            @if ($item['lencana'] > 0)
                                <span class="lencana-panel" aria-hidden="true"><span class="angka-lencana">{{ $item['lencana'] > 99 ? '99+' : $item['lencana'] }}</span></span>
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        @endforeach
    </nav>

    <div class="shrink-0 border-t border-white/15 px-4 pt-3 pb-[max(1.5rem,env(safe-area-inset-bottom))]">
        <div aria-hidden="true" class="motif-sidebar mb-2 max-w-full overflow-hidden" style="color: var(--emas-lontar);">
            @include('components.ui.motif', ['nama' => 'zigzag'])
        </div>
        <p class="label-sidebar text-xs opacity-70">{{ $namaApp }} v1.0 — Dinsos SBD</p>
    </div>
</aside>
