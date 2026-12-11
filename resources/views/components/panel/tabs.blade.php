{{-- Tab panel: item = [['label' =>, 'href' =>, 'aktif' => bool]].
     Geser horizontal mandiri di layar sempit; tab aktif digulir terlihat
     (Alpine; tanpa JS tetap tautan biasa). Aktif: tebal + garis bawah. --}}
@props(['items' => []])

<div
    class="mb-4 overflow-x-auto"
    x-data
    x-init="$el.querySelector('[aria-current=page]')?.scrollIntoView({ inline: 'center', block: 'nearest', behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' })"
>
    <nav aria-label="Tab halaman" class="flex min-w-max gap-1 border-b" style="border-color: var(--garis);">
        @foreach ($items as $item)
            <a
                href="{{ $item['href'] }}"
                @if (!empty($item['aktif'])) aria-current="page" @endif
                class="inline-flex min-h-[44px] shrink-0 items-center whitespace-nowrap border-b-4 px-4 text-[15px] {{ !empty($item['aktif']) ? 'font-bold underline underline-offset-8' : '' }}"
                style="border-color: {{ !empty($item['aktif']) ? 'var(--mengkudu)' : 'transparent' }}; color: {{ !empty($item['aktif']) ? 'var(--mengkudu)' : 'var(--teks)' }};"
            >{{ $item['label'] }}</a>
        @endforeach
    </nav>
</div>
