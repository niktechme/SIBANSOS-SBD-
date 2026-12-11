{{-- Empty state panel: nada ramah, ikon berkas + slot aksi. --}}
@props(['judul' => 'Belum ada data', 'deskripsi' => 'Data akan tampil di sini setelah tersedia.'])

<div class="mx-auto max-w-md px-4 py-8 text-center" style="color: var(--teks);">
    <svg width="48" height="48" viewBox="0 0 48 48" fill="none" aria-hidden="true" class="mx-auto opacity-70"><path d="M10 6h20l10 10v26H10V6Z" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/><path d="M30 6v10h10" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/><path d="M17 26h14M17 32h14" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/></svg>
    <p class="font-judul mt-3 text-lg font-semibold" style="color: var(--judul);">{{ $judul }}</p>
    <p class="mt-1 text-sm">{{ $deskripsi }}</p>
    @if (isset($aksi))
        <div class="mt-4">{{ $aksi }}</div>
    @endif
    {{ $slot }}
</div>
