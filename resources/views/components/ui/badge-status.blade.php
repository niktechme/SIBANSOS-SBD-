{{-- Badge status: SELALU warna + ikon SVG + label teks (tidak hanya warna). Memakai var token agar ikut mode gelap. --}}
@props(['status'])

@php
    $peta = [
        'diajukan' => ['label' => 'Diajukan', 'latar' => 'var(--st-diajukan-latar)', 'teks' => 'var(--st-diajukan-teks)'],
        'perlu_perbaikan' => ['label' => 'Perlu Perbaikan', 'latar' => 'var(--st-perbaikan-latar)', 'teks' => 'var(--st-perbaikan-teks)'],
        'dalam_verifikasi' => ['label' => 'Dalam Verifikasi', 'latar' => 'var(--st-verifikasi-latar)', 'teks' => 'var(--st-verifikasi-teks)'],
        'disetujui' => ['label' => 'Disetujui', 'latar' => 'var(--st-setuju-latar)', 'teks' => 'var(--st-setuju-teks)'],
        'ditolak' => ['label' => 'Ditolak', 'latar' => 'var(--st-tolak-latar)', 'teks' => 'var(--st-tolak-teks)'],
    ];
    $conf = $peta[$status] ?? $peta['diajukan'];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex min-h-[32px] items-center gap-1.5 rounded-full px-3 py-1 text-sm font-semibold whitespace-nowrap']) }}
    style="background-color: {{ $conf['latar'] }}; color: {{ $conf['teks'] }};">
    <x-ui.ikon-status :status="$status" />
    {{ $conf['label'] }}
</span>
