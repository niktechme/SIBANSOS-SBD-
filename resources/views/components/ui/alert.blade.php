{{-- Notifikasi flash: nada ramah dan jelas. Jenis: sukses | galat | info. --}}
@props(['jenis' => 'info', 'pesan'])

@php
    $gaya = [
        'sukses' => ['latar' => 'var(--st-setuju-latar)', 'teks' => 'var(--st-setuju-teks)', 'judul' => 'Berhasil.'],
        'galat' => ['latar' => 'var(--st-tolak-latar)', 'teks' => 'var(--st-tolak-teks)', 'judul' => 'Maaf, ada kendala.'],
        'info' => ['latar' => 'var(--st-diajukan-latar)', 'teks' => 'var(--st-diajukan-teks)', 'judul' => 'Info.'],
    ][$jenis] ?? ['latar' => 'var(--st-diajukan-latar)', 'teks' => 'var(--st-diajukan-teks)', 'judul' => 'Info.'];
@endphp

<div role="{{ $jenis === 'galat' ? 'alert' : 'status' }}" class="mb-4 rounded border-l-4 p-4" style="background-color: {{ $gaya['latar'] }}; color: {{ $gaya['teks'] }}; border-radius: var(--radius);">
    <p class="font-semibold">{{ $gaya['judul'] }}</p>
    <p class="mt-1">{{ $pesan }}</p>
</div>
