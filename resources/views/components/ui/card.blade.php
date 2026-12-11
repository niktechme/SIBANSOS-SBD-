{{-- Kartu Tenun Digital: strip motif tipis di header, sudut 8px, garis tegas. --}}
@props(['judul' => null])

<section {{ $attributes->merge(['class' => 'overflow-hidden rounded-lg border']) }} style="background-color: var(--permukaan); border-color: var(--garis); border-radius: var(--radius);">
    <div aria-hidden="true" class="px-4 pt-2" style="color: var(--emas-lontar);">
        <x-ui.motif nama="garis-bertingkat" />
    </div>
    <div class="p-5 sm:p-6">
        @if ($judul)
            <h2 class="font-judul text-xl font-semibold" style="color: var(--judul);">{{ $judul }}</h2>
            <div class="mt-3">{{ $slot }}</div>
        @else
            {{ $slot }}
        @endif
    </div>
</section>
