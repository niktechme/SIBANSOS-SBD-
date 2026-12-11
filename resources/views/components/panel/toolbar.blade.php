{{-- Bilah alat tabel: pencarian + lipatan filter + per halaman. Selalu GET.
     Mobile: cari penuh + tombol Filter (badge) + lipatan (Alpine, terbuka
     paksa tanpa JS). Cari sekunder + sembunyi di mobile (Enter mengirim). --}}
@props(['aksi' => null, 'placari' => 'Cari…', 'tombol' => 'Cari', 'aturUlang' => null, 'tampilkanPerHalaman' => true])

@php
    $filterAktif = collect(request()->query())
        ->except(['page', 'per_halaman', 'sortir', 'arah', 'status', 'tab'])
        ->filter(fn ($v): bool => $v !== null && $v !== '' && $v !== [])
        ->count();
@endphp

<form method="GET" action="{{ $aksi ?? url()->current() }}" class="mb-4 rounded border p-4" style="background-color: var(--permukaan); border-color: var(--garis); border-radius: var(--radius);" role="search">
    <div x-data="{ buka: false, q: '' }">
        <div class="flex items-end gap-2">
            <div class="min-w-0 flex-1">
                <label for="tb-cari" class="mb-1 block text-sm font-semibold whitespace-nowrap" style="color: var(--teks);">Pencarian</label>
                <div class="relative">
                    <svg class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2" width="18" height="18" viewBox="0 0 16 16" fill="none" aria-hidden="true"><circle cx="7" cy="7" r="4.5" stroke="currentColor" stroke-width="1.5" style="color: var(--teks);"/><path d="m10.5 10.5 3.5 3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" style="color: var(--teks);"/></svg>
                    <input
                        id="tb-cari"
                        name="cari"
                        type="search"
                        value="{{ request('cari') }}"
                        placeholder="{{ $placari }}"
                        x-model="q"
                        x-init="q = $el.value"
                        class="min-h-[44px] w-full rounded border-2 input-panel pr-12 pl-10 text-base"
                        style="border-color: var(--garis); border-radius: var(--radius);"
                    >
                    <button
                        type="button"
                        style="display: none;"
                        x-show="q !== ''"
                        @click="q = ''; $el.parentElement.querySelector('input').focus()"
                        aria-label="Hapus pencarian"
                        class="absolute top-1/2 right-0 inline-flex min-h-[44px] min-w-[44px] -translate-y-1/2 items-center justify-center rounded"
                        style="color: var(--teks);"
                    >
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m4 4 8 8M12 4l-8 8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                    </button>
                </div>
            </div>
            <button
                type="button"
                class="filter-toggle inline-flex min-h-[44px] items-center gap-1.5 rounded border-2 px-4 text-base font-semibold whitespace-nowrap sm:hidden"
                style="border-color: var(--nila); color: var(--nila); border-radius: var(--radius);"
                @click="buka = !buka"
                :aria-expanded="buka ? 'true' : 'false'"
                aria-controls="lipatan-filter"
            >
                Filter
                @if ($filterAktif > 0)
                    <span class="inline-flex h-6 min-w-6 items-center justify-center rounded-full px-1 text-xs font-bold text-white" style="background-color: var(--mengkudu);">{{ $filterAktif }}</span>
                @endif
            </button>
        </div>
        <div id="lipatan-filter" class="filter-panel mt-3" :class="{ 'filter-panel-buka': buka }">
            <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-end">
                {{ $slot }}
                @if ($tampilkanPerHalaman)
                    <div>
                        <label for="tb-per-halaman" class="mb-1 block text-sm font-semibold whitespace-nowrap" style="color: var(--teks);">Per halaman</label>
                        <select id="tb-per-halaman" name="per_halaman" class="select-panel min-h-[44px] rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
                            @foreach ([10, 25, 50] as $o)
                                <option value="{{ $o }}" @selected((int) request('per_halaman', 10) === $o)>{{ $o }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="flex flex-col gap-2 sm:flex-row">
                    <x-ui.button type="submit" varian="kedua" class="hidden sm:inline-flex">{{ $tombol }}</x-ui.button>
                    @if ($filterAktif > 0)
                        <x-ui.button varian="kedua" href="{{ $aturUlang ?? $aksi ?? url()->current() }}" class="w-full sm:w-auto">Atur ulang</x-ui.button>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <noscript><style>.filter-panel{display:block !important}.filter-toggle{display:none !important}</style></noscript>
</form>
