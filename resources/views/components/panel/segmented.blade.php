{{-- Segmented control: pintasan menyatu 44px, radius 8px. Aktif = latar + ikon
     + tebal + aria-pressed (tidak hanya warna). Tanpa JS tetap tautan biasa.
     items = [['label' =>, 'href' =>, 'aktif' => bool]]. --}}
@props(['items' => [], 'label' => 'Pintasan'])

<div
    role="group"
    aria-label="{{ $label }}"
    {{ $attributes->merge(['class' => 'inline-flex min-h-[44px] items-stretch overflow-hidden rounded border-2']) }}
    style="border-color: var(--garis); border-radius: var(--radius);"
>
    @foreach ($items as $item)
        <a
            href="{{ $item['href'] }}"
            aria-pressed="{{ !empty($item['aktif']) ? 'true' : 'false' }}"
            class="inline-flex min-h-[40px] flex-1 items-center justify-center gap-1.5 px-3 text-sm font-semibold whitespace-nowrap {{ !empty($item['aktif']) ? 'seg-aktif font-bold' : '' }}"
            @if (empty($item['aktif'])) style="color: var(--teks);" @endif
        >
            @if (!empty($item['aktif']))
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m3 8.5 3.5 3.5L13 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            @endif
            {{ $item['label'] }}
        </a>
    @endforeach
</div>
