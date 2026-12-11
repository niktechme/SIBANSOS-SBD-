{{-- Pembungkus tabel panel: geser horizontal mandiri, header lengket, baris >= 44px.
     Prop: kosong (bool), kolom (jumlah <th> incl. Aksi, untuk colspan),
     filterAktif (bool: tampil "tidak cocok" + Atur ulang),
     tambahHref/tambahLabel/teksKosong (varian "belum ada data"). --}}
@props([
    'kosong' => false,
    'kolom' => 1,
    'lebarMin' => null,
    'kartu' => true,
    'beku' => false,
    'filterAktif' => false,
    'tambahHref' => null,
    'tambahLabel' => 'Tambah data',
    'teksKosong' => 'Data akan tampil di sini setelah tersedia.',
])

<div {{ $attributes->merge(['class' => 'w-full max-w-full overflow-x-auto rounded border '.($beku ? 'tabel-geser' : '')]) }} style="background-color: var(--permukaan); border-color: var(--garis); border-radius: var(--radius);">
    <table class="tabel-panel angka w-full min-w-[720px] border-collapse text-left text-[15px] {{ $kartu ? 'tabel-kartu' : '' }} {{ $beku ? 'tabel-beku' : '' }}" @if ($lebarMin) style="min-width: {{ $lebarMin }}; color: var(--teks);" @else style="color: var(--teks);" @endif>
        <thead>
            <tr>
                {{ $kepala }}
            </tr>
        </thead>
        <tbody>
            @if ($kosong)
                <tr>
                    <td colspan="{{ $kolom }}" class="px-4 py-10 text-center">
                        @if ($filterAktif)
                            <x-panel.empty judul="Tidak ada hasil yang cocok" deskripsi="Coba ubah kata kunci atau atur ulang filter.">
                                <x-slot:aksi>
                                    <x-ui.button varian="kedua" href="{{ url()->current() }}">Atur ulang</x-ui.button>
                                </x-slot:aksi>
                            </x-panel.empty>
                        @else
                            <x-panel.empty judul="Belum ada data" :deskripsi="$teksKosong">
                                @if ($tambahHref)
                                    <x-slot:aksi>
                                        <x-ui.button :href="$tambahHref">{{ $tambahLabel }}</x-ui.button>
                                    </x-slot:aksi>
                                @endif
                            </x-panel.empty>
                        @endif
                    </td>
                </tr>
            @else
                {{ $badan }}
            @endif
        </tbody>
    </table>
</div>
@if (isset($kaki))
    <div class="mt-3">{{ $kaki }}</div>
@endif
