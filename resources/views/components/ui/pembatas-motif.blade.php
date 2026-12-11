{{-- Pembatas bagian motif tenun (portal publik). --}}
@props(['nama' => 'belah-ketupat'])

<div {{ $attributes->merge(['class' => 'flex items-center gap-3', 'aria-hidden' => 'true']) }}>
    <span class="h-0.5 flex-1" style="background-color: var(--emas-lontar);"></span>
    <span style="color: var(--mengkudu);">
        <x-ui.motif :nama="$nama" />
    </span>
    <span class="h-0.5 flex-1" style="background-color: var(--emas-lontar);"></span>
</div>
