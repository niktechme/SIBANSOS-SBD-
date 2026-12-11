{{-- Field form panel: label + slot input + hint + galat. --}}
@props(['nama', 'label', 'wajib' => false, 'hint' => null])

@php
    $id = 'p-' . $nama;
    $galat = $errors->first($nama);
@endphp

<div>
    <label for="{{ $id }}" class="mb-1 block text-[15px] font-semibold" style="color: var(--teks);">
        {{ $label }}
        @if ($wajib)<span aria-hidden="true" style="color: var(--mengkudu);">*</span><span class="sr-only">(wajib diisi)</span>@endif
    </label>
    {{ $slot }}
    @if ($hint)
        <p class="mt-1 text-sm opacity-80" style="color: var(--teks);">{{ $hint }}</p>
    @endif
    @if ($galat)
        <p class="mt-1 text-sm font-semibold" style="color: var(--mengkudu);">{{ $galat }}</p>
    @endif
</div>
