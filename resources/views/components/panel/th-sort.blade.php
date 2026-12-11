{{-- Kepala kolom bisa-sortir: tautan query string (?sortir=&arah=), panah + teks sr + aria-sort. --}}
@props(['kolom', 'label'])

@php
    $aktif = request('sortir') === $kolom;
    $arahAktif = $aktif ? strtolower((string) request('arah', 'desc')) : null;
    $arahBaru = $aktif && $arahAktif === 'asc' ? 'desc' : 'asc';
    $url = request()->fullUrlWithQuery(['sortir' => $kolom, 'arah' => $arahBaru]);
@endphp

<th scope="col" {{ $attributes->merge(['class' => 'px-4 py-3']) }} @if ($aktif) aria-sort="{{ $arahAktif === 'asc' ? 'ascending' : 'descending' }}" @endif>
    <a href="{{ $url }}" class="inline-flex min-h-[44px] items-center gap-1 font-semibold text-inherit underline-offset-4 hover:underline">
        {{ $label }}
        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true">
            @if ($aktif && $arahAktif === 'asc')
                <path d="M8 3v10M4 9l4-4 4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            @elseif ($aktif)
                <path d="M8 13V3M4 7l4 4 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
            @else
                <path d="M8 3v10M5 6l3-3 3 3M5 10l3 3 3-3" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" opacity="0.6"/>
            @endif
        </svg>
        <span class="sr-only">
            @if ($aktif && $arahAktif === 'asc') (diurut menaik, aktifkan untuk menurun)
            @elseif ($aktif) (diurut menurun, aktifkan untuk menaik)
            @else (aktifkan untuk mengurut)
            @endif
        </span>
    </a>
</th>
