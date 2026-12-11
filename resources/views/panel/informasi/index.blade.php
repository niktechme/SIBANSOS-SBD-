{{-- Daftar informasi pelayanan. --}}
@extends('layouts.panel')

@section('title', 'Informasi')
@section('menu-aktif', 'informasi')
@section('breadcrumb')
    <x-panel.breadcrumb :items="[['label' => 'Informasi Pelayanan']]" />
@endsection

@php
    use App\Models\InformasiPelayanan;
    $gayaBadge = [
        'tayang' => 'background-color: var(--st-setuju-latar); color: var(--st-setuju-teks);',
        'terjadwal' => 'background-color: var(--st-verifikasi-latar); color: var(--st-verifikasi-teks);',
        'draf' => 'background-color: var(--st-diajukan-latar); color: var(--st-diajukan-teks);',
        'berakhir' => 'background-color: var(--st-tolak-latar); color: var(--st-tolak-teks);',
    ];
@endphp

@section('konten')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h1 class="font-judul text-2xl font-semibold sm:text-3xl" style="color: var(--judul);">Informasi Pelayanan</h1>
        <x-ui.button href="/panel/informasi/create" class="w-full justify-center sm:w-auto">Tambah informasi</x-ui.button>
    </div>

    <x-panel.toolbar aksi="/panel/informasi" placari="Cari judul…">
        <div>
            <label for="flt-jenis" class="mb-1 block text-sm font-semibold whitespace-nowrap" style="color: var(--teks);">Jenis</label>
            <select id="flt-jenis" name="jenis" class="select-panel min-h-[44px] rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
                <option value="">Semua</option>
                @foreach (InformasiPelayanan::daftarJenis() as $j)
                    <option value="{{ $j }}" @selected(request('jenis') === $j)>{{ InformasiPelayanan::labelJenis($j) }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="flt-status" class="mb-1 block text-sm font-semibold whitespace-nowrap" style="color: var(--teks);">Status tayang</label>
            <select id="flt-status" name="status" class="select-panel min-h-[44px] rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
                <option value="">Semua</option>
                @foreach (['tayang' => 'Terbit', 'terjadwal' => 'Terjadwal', 'draf' => 'Draf', 'berakhir' => 'Berakhir'] as $nilai => $label)
                    <option value="{{ $nilai }}" @selected(request('status') === $nilai)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
    </x-panel.toolbar>

    <x-panel.hasil :paginator="$informasis" satuan="informasi" />

    <x-panel.tabel
        :kosong="$informasis->isEmpty()"
        :kolom="5"
        :filterAktif="request()->filled('cari') || request()->filled('jenis') || request()->filled('status')"
        tambahHref="/panel/informasi/create"
        tambahLabel="Tambah informasi"
        teksKosong="Informasi pelayanan akan tampil di sini setelah ada yang dibuat."
    >
        <x-slot:kepala>
            <x-panel.th-sort kolom="judul" label="Judul" />
            <th scope="col" class="px-4 py-3">Jenis</th>
            <th scope="col" class="px-4 py-3">Tayang</th>
            <th scope="col" class="px-4 py-3">Status</th>
            <th scope="col" class="px-4 py-3"><span class="sr-only">Aksi</span></th>
        </x-slot:kepala>
        <x-slot:badan>
            @foreach ($informasis as $info)
                @php $st = $info->statusTayang(); @endphp
                <tr>
                    <td data-label="Judul" class="px-4 py-3 font-semibold min-w-[12rem]">{{ $info->judul }}</td>
                    <td data-label="Jenis" class="px-4 py-3 whitespace-nowrap">{{ InformasiPelayanan::labelJenis($info->jenis) }}</td>
                    <td data-label="Tayang" class="angka px-4 py-3 whitespace-nowrap">{{ \App\Support\Tanggal::tgl($info->tanggal_tayang) }}</td>
                    <td data-label="Status" class="px-4 py-3 whitespace-nowrap">
                        <span class="inline-flex min-h-[32px] items-center gap-1.5 rounded-full px-3 py-1 text-sm font-semibold whitespace-nowrap" style="{{ $gayaBadge[$st] }}">
                            @if ($st === 'tayang')
                                <svg width="13" height="13" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m3 8.5 3.5 3.5L13 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            @elseif ($st === 'berakhir')
                                <svg width="13" height="13" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m4 4 8 8M12 4l-8 8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                            @elseif ($st === 'draf')
                                <svg width="13" height="13" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M11 2.5 13.5 5 5.5 13H3v-2.5l8-8Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
                            @else
                                <svg width="13" height="13" viewBox="0 0 16 16" fill="none" aria-hidden="true"><circle cx="8" cy="8" r="6.5" stroke="currentColor" stroke-width="1.5"/><path d="M8 4.5V8l2.5 1.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                            @endif
                            {{ InformasiPelayanan::labelStatus($st) }}
                        </span>
                    </td>
                    <td data-label="Aksi" class="px-4 py-3">
                        <x-panel.aksi-baris
                            :ubahHref="'/panel/informasi/'.$info->id.'/edit'"
                            :nama="$info->judul"
                            :aksiHapus="'/panel/informasi/'.$info->id"
                            :judulHapus="'Hapus informasi ini?'"
                            deskripsiHapus="Informasi diarsipkan dan hilang dari portal publik."
                        />
                    </td>
                </tr>
            @endforeach
        </x-slot:badan>
        <x-slot:kaki>
            {{ $informasis->links('components.panel.paginasi') }}
        </x-slot:kaki>
    </x-panel.tabel>
@endsection
