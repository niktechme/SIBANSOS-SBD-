{{-- Daftar program bantuan. --}}
@extends('layouts.panel')

@section('title', 'Program Bantuan')
@section('menu-aktif', 'program')
@section('breadcrumb')
    <x-panel.breadcrumb :items="[['label' => 'Program Bantuan']]" />
@endsection

@section('konten')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h1 class="font-judul text-2xl font-semibold sm:text-3xl" style="color: var(--judul);">Program Bantuan</h1>
        <x-ui.button href="/panel/program/create" class="w-full justify-center sm:w-auto">Tambah program</x-ui.button>
    </div>

    <x-panel.toolbar aksi="/panel/program" placari="Cari kode atau nama…" :aturUlang="'/panel/program'" :tampilkanPerHalaman="false">
        <div>
            <label for="flt-aktif" class="mb-1 block text-sm font-semibold whitespace-nowrap" style="color: var(--teks);">Status</label>
            <select id="flt-aktif" name="aktif" class="select-panel min-h-[44px] rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
                <option value="">Semua</option>
                <option value="1" @selected(request('aktif') === '1')>Aktif</option>
                <option value="0" @selected(request('aktif') === '0')>Nonaktif</option>
            </select>
        </div>
    </x-panel.toolbar>

    <x-panel.hasil :paginator="$programs" satuan="program" />

    <x-panel.tabel
        :kosong="$programs->isEmpty()"
        :kolom="5"
        :filterAktif="request()->filled('cari') || request()->filled('aktif')"
        tambahHref="/panel/program/create"
        tambahLabel="Tambah program"
    >
        <x-slot:kepala>
            <x-panel.th-sort kolom="kode" label="Kode" />
            <x-panel.th-sort kolom="nama" label="Nama" />
            <x-panel.th-sort kolom="tanggal_mulai" label="Periode" />
            <th scope="col" class="px-4 py-3">Status</th>
            <th scope="col" class="px-4 py-3"><span class="sr-only">Aksi</span></th>
        </x-slot:kepala>
        <x-slot:badan>
            @foreach ($programs as $program)
                <tr>
                    <td data-label="Kode" class="px-4 py-3 font-semibold whitespace-nowrap">{{ $program->kode }}</td>
                    <td data-label="Nama" class="px-4 py-3 min-w-[12rem]">{{ $program->nama }}</td>
                    <td data-label="Periode" class="px-4 py-3 whitespace-nowrap">{{ \App\Support\Tanggal::rentang($program->tanggal_mulai, $program->tanggal_selesai) }}</td>
                    <td data-label="Status" class="px-4 py-3 whitespace-nowrap">
                        @if ($program->is_aktif)
                            <span class="inline-flex min-h-[32px] items-center rounded-full px-3 py-1 text-sm font-semibold whitespace-nowrap" style="background-color: var(--st-setuju-latar); color: var(--st-setuju-teks);">Aktif</span>
                        @else
                            <span class="inline-flex min-h-[32px] items-center rounded-full px-3 py-1 text-sm font-semibold whitespace-nowrap" style="background-color: var(--st-tolak-latar); color: var(--st-tolak-teks);">Nonaktif</span>
                        @endif
                    </td>
                    <td data-label="Aksi" class="px-4 py-3">
                        <x-panel.aksi-baris
                            :ubahHref="'/panel/program/'.$program->id.'/edit'"
                            :nama="$program->nama"
                            :aksiHapus="'/panel/program/'.$program->id"
                            :judulHapus="'Hapus program '.$program->kode.'?'"
                            deskripsiHapus="Pengajuan yang sudah ada tidak akan ikut terhapus."
                        />
                    </td>
                </tr>
            @endforeach
        </x-slot:badan>
        <x-slot:kaki>
            {{ $programs->links('components.panel.paginasi') }}
        </x-slot:kaki>
    </x-panel.tabel>
@endsection
