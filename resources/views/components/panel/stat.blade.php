{{-- Kartu statistik panel: strip motif tipis di header (satu-satunya motif di konten panel).
     Varian padat untuk ringkasan; slot badge untuk label ber-badge. --}}
@props(['label' => null, 'nilai' => null, 'href' => null, 'catatan' => null, 'padat' => false, 'satuan' => null])

@php
    $kelas = 'block overflow-hidden rounded border '.($padat ? 'p-3' : 'p-5');
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $kelas]) }} style="background-color: var(--permukaan); border-color: var(--garis); border-radius: var(--radius);">
@else
    <div {{ $attributes->merge(['class' => $kelas]) }} style="background-color: var(--permukaan); border-color: var(--garis); border-radius: var(--radius);">
@endif
        <div aria-hidden="true" class="{{ $padat ? '-mx-3 -mt-3 mb-2' : '-mx-5 -mt-5 mb-3' }} px-4 pt-2" style="color: var(--emas-lontar);">
            <x-ui.motif nama="garis-bertingkat" />
        </div>
        @if (isset($badge))
            <div>{{ $badge }}</div>
        @elseif ($label)
            <p class="text-sm font-semibold" style="color: var(--teks);">{{ $label }}</p>
        @endif
        <p class="font-judul angka mt-1 font-semibold {{ $padat ? 'text-2xl' : 'text-3xl' }}" style="color: var(--judul);">{{ $nilai }}@if ($satuan) <span class="text-sm font-normal">{{ $satuan }}</span>@endif</p>
        @if ($catatan)
            <p class="mt-1 text-sm opacity-80" style="color: var(--teks);">{{ $catatan }}</p>
        @endif
        {{ $slot }}
@if ($href)
    </a>
@else
    </div>
@endif
