{{-- Logo SIBANSOS SBD: mark tenun abstrak + wordmark. Varian: terang (di latar gelap) | gelap (di latar terang). --}}
@props(['varian' => 'gelap', 'ukuran' => 'md'])

@php
    $mark = ['sm' => 'h-9 w-9', 'md' => 'h-12 w-12', 'lg' => 'h-14 w-14'][$ukuran] ?? 'h-12 w-12';
    $judul = ['sm' => 'text-base', 'md' => 'text-xl', 'lg' => 'text-2xl'][$ukuran] ?? 'text-xl';
    $warnaJudul = $varian === 'terang' ? '#f6efe3' : 'var(--nila)';
    $warnaSub = $varian === 'terang' ? 'rgba(246, 239, 227, 0.85)' : 'var(--teks-redup)';
    $logoUnggah = \App\Support\Pengaturan::logoUrl();
    $namaApp = pengaturan('app.nama', 'SIBANSOS SBD');
    $namaInstansi = pengaturan('instansi.nama', 'Dinas Sosial Kab. Sumba Barat Daya');
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-3']) }}>
    @if ($logoUnggah)
        <img src="{{ $logoUnggah }}" alt="Logo {{ $namaApp }}" class="{{ $mark }} shrink-0 rounded object-contain" style="background-color: var(--emas-lontar); border-radius: var(--radius);">
    @else
        <img src="{{ asset(\App\Support\Pengaturan::LOGO_BAWAAN) }}" alt="Lambang {{ $namaInstansi }}" class="{{ $mark }} shrink-0 rounded object-contain" style="background-color: #ffffff; border-radius: var(--radius);">
    @endif
    <span>
        <span class="font-judul {{ $judul }} block leading-tight font-semibold" style="color: {{ $warnaJudul }};">{{ $namaApp }}</span>
        <span class="block text-xs leading-tight" style="color: {{ $warnaSub }};">{{ $namaInstansi }}</span>
    </span>
</span>
