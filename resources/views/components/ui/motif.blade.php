{{-- Strip motif dekoratif (tanpa teks di atasnya). Pilihan: belah-ketupat, zigzag, garis-bertingkat. --}}
@php
    $boleh = ['belah-ketupat', 'zigzag', 'garis-bertingkat'];
    $pilih = in_array($nama ?? '', $boleh, true) ? $nama : 'belah-ketupat';
@endphp
{!! file_get_contents(resource_path('svg/motif/' . $pilih . '.svg')) !!}
