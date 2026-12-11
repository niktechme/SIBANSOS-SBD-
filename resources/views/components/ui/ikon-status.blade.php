{{-- Ikon status pengajuan (currentColor). Dipakai badge dan linimasa. --}}
@props(['status' => 'diajukan', 'ukuran' => 16])

<svg width="{{ $ukuran }}" height="{{ $ukuran }}" viewBox="0 0 16 16" fill="none" aria-hidden="true">
    @if ($status === 'diajukan')
        <path d="M2 8.5 6.5 3h5L15 6.5V13H2V8.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M4.5 13 6 9.5 8 11l2-2.5 1.5 1.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
    @elseif ($status === 'perlu_perbaikan')
        <path d="M11 2.5 13.5 5 5.5 13H3v-2.5l8-8Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M9.5 4 12 6.5" stroke="currentColor" stroke-width="1.5"/>
    @elseif ($status === 'dalam_verifikasi')
        <circle cx="7" cy="7" r="4.5" stroke="currentColor" stroke-width="1.5"/><path d="m10.5 10.5 3.5 3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
    @elseif ($status === 'disetujui')
        <path d="m3 8.5 3.5 3.5L13 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
    @else
        <path d="m4 4 8 8M12 4l-8 8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
    @endif
</svg>
