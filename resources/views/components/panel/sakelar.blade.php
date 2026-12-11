{{-- Sakelar murni CSS (tanpa JS): label teks berganti ikut status centang. --}}
@props(['nama', 'label', 'teksAktif', 'teksMati', 'checked' => false, 'hint' => null])

@php
    $id = 'p-' . $nama;
    $galat = $errors->first($nama);
@endphp

<div>
    <span id="{{ $id }}-label" class="mb-1 block text-[15px] font-semibold" style="color: var(--teks);">{{ $label }}</span>
    <label for="{{ $id }}" class="sakelar" style="color: var(--teks);">
        <input
            id="{{ $id }}"
            name="{{ $nama }}"
            type="checkbox"
            value="1"
            @checked($checked)
            class="sr-only"
        >
        <span class="rel-sakelar" aria-hidden="true"><span class="kenop-sakelar"></span></span>
        <span class="teks-aktif text-base font-semibold">{{ $teksAktif }}</span>
        <span class="teks-mati text-base font-semibold">{{ $teksMati }}</span>
    </label>
    @if ($hint)
        <p class="mt-1 text-sm opacity-80" style="color: var(--teks);">{{ $hint }}</p>
    @endif
    @if ($galat)
        <p class="mt-1 text-sm font-semibold" style="color: var(--mengkudu);">{{ $galat }}</p>
    @endif
</div>
