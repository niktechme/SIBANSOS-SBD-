{{-- Sel aksi baris tabel: tautan ikon (pensil/kaca/mata) + opsional Hapus
     (bahaya + modal konfirmasi) dalam satu baris. Target sentuh 44px. --}}
@props([
    'ubahHref',
    'nama' => '',
    'aksiHapus' => '#',
    'judulHapus' => null,
    'deskripsiHapus' => '',
    'labelUbah' => 'Ubah',
    'labelHapus' => 'Hapus',
    'tampilkanHapus' => true,
    'ikonUbah' => 'pensil',
])

<div class="flex items-center gap-2">
    <a
        href="{{ $ubahHref }}"
        aria-label="{{ $labelUbah }} {{ $nama }}"
        class="tombol-kecil-sekunder inline-flex min-h-[44px] items-center gap-1.5 rounded border px-3 text-sm font-semibold whitespace-nowrap"
    >
        <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true">
            @if ($ikonUbah === 'kaca')
                <circle cx="7" cy="7" r="4.5" stroke="currentColor" stroke-width="1.5"/><path d="m10.5 10.5 3.5 3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            @elseif ($ikonUbah === 'mata')
                <path d="M1.5 8S4 3.5 8 3.5 14.5 8 14.5 8 12 12.5 8 12.5 1.5 8 1.5 8Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><circle cx="8" cy="8" r="2" stroke="currentColor" stroke-width="1.5"/>
            @else
                <path d="M11 2.5 13.5 5 5.5 13H3v-2.5l8-8Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M9.5 4 12 6.5" stroke="currentColor" stroke-width="1.5"/>
            @endif
        </svg>
        {{ $labelUbah }}
    </a>
    @if ($tampilkanHapus)
    <x-panel.modal
        :judul="($judulHapus ?? 'Hapus '.$nama.'?')"
        :deskripsi="$deskripsiHapus"
        :aksi="$aksiHapus"
        :teksTombol="'Ya, hapus'"
    >
        <x-slot:pemicu>
            <button
                type="button"
                style="display: none;"
                x-show="true"
                aria-label="{{ $labelHapus }} {{ $nama }}"
                class="tombol-kecil-bahaya inline-flex min-h-[44px] items-center gap-1.5 rounded border px-3 text-sm font-semibold whitespace-nowrap"
            >
                <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M2.5 4h11M6.5 4V2.5h3V4M4 4l.7 9.5h6.6L12 4M6.5 7v4M9.5 7v4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                {{ $labelHapus }}
            </button>
            <noscript>
                <a
                    href="{{ route('panel.konfirmasi-hapus', ['aksi' => $aksiHapus, 'judul' => $judulHapus ?? 'Hapus '.$nama.'?', 'deskripsi' => $deskripsiHapus, 'kembali' => url()->current()]) }}"
                    class="tombol-kecil-bahaya inline-flex min-h-[44px] items-center gap-1.5 rounded border px-3 text-sm font-semibold whitespace-nowrap"
                >
                    {{ $labelHapus }} (tanpa JS)
                </a>
            </noscript>
        </x-slot:pemicu>
    </x-panel.modal>
    @endif
</div>
