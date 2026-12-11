{{-- Tombol Tenun Digital. Varian: utama (mengkudu) | kedua (garis nila) | hantu. Target sentuh >= 44px. --}}
@props(['varian' => 'utama', 'href' => null, 'type' => 'submit'])

@php
    $dasar = 'inline-flex min-h-[44px] min-w-[44px] items-center justify-center gap-2 whitespace-nowrap rounded px-5 py-2.5 text-base font-semibold leading-normal transition-colors';
    $gaya = [
        'utama' => 'text-white hover:brightness-110',
        'kedua' => 'border-2 hover:bg-black/5',
        'hantu' => 'underline underline-offset-4 hover:bg-black/5',
    ][$varian] ?? '';
    $latar = $varian === 'utama'
        ? 'background-color: var(--mengkudu); color: #fff;'
        : 'border-color: var(--nila); color: var(--nila);';
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "$dasar $gaya", 'style' => $latar]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => "$dasar $gaya", 'style' => $latar]) }}>{{ $slot }}</button>
@endif
