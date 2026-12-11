{{-- Daftar penerima bantuan (turunan pengajuan disetujui). --}}
@extends('layouts.panel')

@section('title', 'Penerima Bantuan')
@section('menu-aktif', 'penerima')
@section('breadcrumb')
    <x-panel.breadcrumb :items="[['label' => 'Penerima Bantuan']]" />
@endsection

@section('konten')
    <h1 class="font-judul mb-4 text-2xl font-semibold sm:text-3xl" style="color: var(--judul);">Penerima Bantuan</h1>

    <x-panel.toolbar aksi="/panel/penerima" placari="Cari nomor atau nama…">
        <div>
            <label for="flt-program" class="mb-1 block text-sm font-semibold whitespace-nowrap" style="color: var(--teks);">Program</label>
            <select id="flt-program" name="program_id" class="select-panel min-h-[44px] max-w-[12rem] rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
                <option value="">Semua</option>
                @foreach ($programs as $program)
                    <option value="{{ $program->id }}" @selected((string) request('program_id') === (string) $program->id)>{{ $program->nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="flt-periode" class="mb-1 block text-sm font-semibold whitespace-nowrap" style="color: var(--teks);">Periode</label>
            <input id="flt-periode" name="periode" type="text" inputmode="numeric" value="{{ request('periode') }}" placeholder="2026" class="min-h-[44px] w-28 rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
        </div>
    </x-panel.toolbar>

    <x-panel.hasil :paginator="$penerimas" satuan="penerima" />

    <x-panel.tabel
        :kosong="$penerimas->isEmpty()"
        :kolom="5"
        :filterAktif="request()->filled('cari') || request()->filled('program_id') || request()->filled('periode')"
        teksKosong="Penerima terbentuk otomatis dari pengajuan yang disetujui."
    >
        <x-slot:kepala>
            <th scope="col" class="px-4 py-3">Nomor pengajuan</th>
            <th scope="col" class="px-4 py-3">Nama</th>
            <th scope="col" class="px-4 py-3">Program</th>
            <th scope="col" class="px-4 py-3">Periode</th>
            <th scope="col" class="px-4 py-3"><span class="sr-only">Aksi</span></th>
        </x-slot:kepala>
        <x-slot:badan>
            @foreach ($penerimas as $penerima)
                <tr>
                    <td data-label="Nomor pengajuan" class="px-4 py-3 font-semibold whitespace-nowrap">{{ $penerima->pengajuan->nomor }}</td>
                    <td data-label="Nama" class="px-4 py-3 min-w-[10rem]">{{ $penerima->pengajuan->nama_lengkap }}</td>
                    <td data-label="Program" class="px-4 py-3">{{ $penerima->program->nama }}</td>
                    <td data-label="Periode" class="px-4 py-3 whitespace-nowrap">{{ $penerima->periode }}</td>
                    <td data-label="Aksi" class="px-4 py-3">
                        <x-panel.aksi-baris
                            :ubahHref="'/panel/penerima/'.$penerima->id"
                            :nama="'penerima '.$penerima->pengajuan->nama_lengkap"
                            :tampilkanHapus="false"
                            labelUbah="Detail"
                            ikonUbah="mata"
                        />
                    </td>
                </tr>
            @endforeach
        </x-slot:badan>
        <x-slot:kaki>
            {{ $penerimas->links('components.panel.paginasi') }}
        </x-slot:kaki>
    </x-panel.tabel>
@endsection
