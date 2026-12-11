{{-- Penanda tunggu SLA: "Menunggu N hari" (emas + jam) atau "Terlambat"
     (tolak + seru). Selalu ikon + teks, bukan warna saja. Hanya non-final. --}}
@props(['masuk', 'status' => 'diajukan'])

@php
    $final = in_array($status, ['disetujui', 'ditolak'], true);
    $hari = $masuk ? now()->diffInDays($masuk) : 0;
    $peringatan = \App\Support\AmbangSla::peringatan();
    $terlambat = \App\Support\AmbangSla::terlambat();
@endphp

@if (! $final && $hari >= $peringatan)
    @if ($hari >= $terlambat)
        <span class="mt-1 inline-flex min-h-[28px] items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-bold whitespace-nowrap" style="background-color: var(--st-tolak-latar); color: var(--st-tolak-teks);">
            <svg width="13" height="13" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M8 2v6l4 2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M8 14.5v.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/><circle cx="8" cy="8" r="6.5" stroke="currentColor" stroke-width="1.5"/></svg>
            Terlambat {{ $hari }} hari
        </span>
    @else
        <span class="mt-1 inline-flex min-h-[28px] items-center gap-1 rounded-full px-2.5 py-0.5 text-xs font-bold whitespace-nowrap" style="background-color: var(--st-verifikasi-latar); color: var(--st-verifikasi-teks);">
            <svg width="13" height="13" viewBox="0 0 16 16" fill="none" aria-hidden="true"><circle cx="8" cy="8" r="6.5" stroke="currentColor" stroke-width="1.5"/><path d="M8 4.5V8l2.5 1.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            Menunggu {{ $hari }} hari
        </span>
    @endif
@endif
