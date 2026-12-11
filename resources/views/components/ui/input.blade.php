{{-- Field form: label benar + pesan galat ramah. --}}
@props(['nama', 'label', 'type' => 'text', 'nilai' => null, 'wajib' => false])

@php
    $id = 'f-' . $nama;
    $galat = $errors->first($nama);
@endphp

<div>
    <label for="{{ $id }}" class="mb-1 block text-base font-semibold" style="color: var(--teks);">
        {{ $label }}
        @if ($wajib)<span aria-hidden="true" style="color: var(--mengkudu);">*</span><span class="sr-only">(wajib diisi)</span>@endif
    </label>
    <input
        id="{{ $id }}"
        name="{{ $nama }}"
        type="{{ $type }}"
        value="{{ old($nama, $nilai) }}"
        @if ($wajib) required @endif
        @if ($galat) aria-invalid="true" aria-describedby="{{ $id }}-galat" @endif
        {{ $attributes->merge(['class' => 'input-panel min-h-[44px] w-full rounded border-2 px-3 py-2 text-base']) }}
        style="border-color: {{ $galat ? 'var(--mengkudu)' : 'var(--garis)' }}; border-radius: var(--radius);"
    >
    @if ($galat)
        <p id="{{ $id }}-galat" class="mt-1 text-sm font-semibold" style="color: var(--mengkudu);">{{ $galat }}</p>
    @endif
</div>
