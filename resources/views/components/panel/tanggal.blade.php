{{-- Input tanggal dd/mm/yyyy + pratinjau terbaca. Server (Y-m-d) tetap penentu:
     FormRequest menormalisasi dd/mm/yyyy valid menjadi Y-m-d sebelum validasi. --}}
@props(['nama', 'label', 'nilai' => null, 'wajib' => false, 'hint' => null])

@php
    $id = 'p-' . $nama;
    $galat = $errors->first($nama);
    $teks = old($nama, $nilai);
    $pratinjau = '—';

    if (is_string($teks) && $teks !== '') {
        if (preg_match('/^(\d{2})\/(\d{2})\/(\d{4})$/', $teks, $m) && checkdate((int) $m[2], (int) $m[1], (int) $m[3])) {
            $pratinjau = \App\Support\Tanggal::tgl("{$m[3]}-{$m[2]}-{$m[1]}");
        } else {
            try {
                $pratinjau = \App\Support\Tanggal::tgl($teks);
            } catch (\Throwable) {
                $pratinjau = '—';
            }
        }
    }
@endphp

<div x-data="{ pratinjau: @js($pratinjau) }">
    <label for="{{ $id }}" class="mb-1 block text-[15px] font-semibold" style="color: var(--teks);">
        {{ $label }}
        @if ($wajib)<span aria-hidden="true" style="color: var(--mengkudu);">*</span><span class="sr-only">(wajib diisi)</span>@endif
    </label>
    <input
        id="{{ $id }}"
        name="{{ $nama }}"
        type="text"
        inputmode="numeric"
        placeholder="dd/mm/yyyy"
        pattern="\d{2}/\d{2}/\d{4}"
        maxlength="10"
        value="{{ $teks }}"
        @if ($wajib) required @endif
        @if ($galat) aria-invalid="true" aria-describedby="{{ $id }}-galat" @endif
        @input="pratinjau = window.pratinjauTanggal ? window.pratinjauTanggal($el.value) : pratinjau"
        class="input-panel min-h-[44px] w-full rounded border-2 px-3 py-2 text-base"
        style="border-color: {{ $galat ? 'var(--mengkudu)' : 'var(--garis)' }}; border-radius: var(--radius);"
    >
    <p class="mt-1 text-sm" style="color: var(--teks);">Format: hari/bulan/tahun, contoh 15/10/2026. Pratinjau: <span x-text="pratinjau">{{ $pratinjau }}</span></p>
    @if ($hint)
        <p class="mt-1 text-sm opacity-80" style="color: var(--teks);">{{ $hint }}</p>
    @endif
    @if ($galat)
        <p id="{{ $id }}-galat" class="mt-1 text-sm font-semibold" style="color: var(--mengkudu);">{{ $galat }}</p>
    @endif
</div>
