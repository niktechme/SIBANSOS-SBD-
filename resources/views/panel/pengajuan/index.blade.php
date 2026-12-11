{{-- Antrean pengajuan: tab status + filter + SLA + paginasi Indonesia. --}}
@extends('layouts.panel')

@section('title', 'Pengajuan')
@section('menu-aktif', 'pengajuan')
@section('breadcrumb')
    <x-panel.breadcrumb :items="[['label' => 'Pengajuan']]" />
@endsection

@php
    $tabAktif = $tab ?? 'ditindak';
    // Pindah tab: bawa pencarian + program + per_halaman, buang halaman.
    $tabUrl = fn (string $t) => url()->current().'?'.http_build_query(array_filter([
        'status' => $t,
        'cari' => request('cari'),
        'program_id' => request('program_id'),
        'per_halaman' => request('per_halaman', 10),
    ]));
    $urutanTab = array_merge(['ditindak', 'semua'], ['diajukan', 'dalam_verifikasi', 'perlu_perbaikan', 'disetujui', 'ditolak']);
    $labelTab = [
        'ditindak' => 'Perlu ditindak',
        'semua' => 'Semua',
        'diajukan' => 'Diajukan',
        'dalam_verifikasi' => 'Dalam Verifikasi',
        'perlu_perbaikan' => 'Perlu Perbaikan',
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
    ];
@endphp

@section('konten')
    <h1 class="font-judul mb-4 text-2xl font-semibold sm:text-3xl" style="color: var(--judul);">Pengajuan Bantuan</h1>

    <x-panel.tabs :items="array_map(
        fn (string $t) => ['label' => $labelTab[$t].' ('.$jumlah[$t].')', 'href' => $tabUrl($t), 'aktif' => $tabAktif === $t],
        $urutanTab
    )" />

    <x-panel.toolbar aksi="/panel/pengajuan" placari="Cari nomor atau nama…" :aturUlang="$tabUrl($tabAktif)">
        <input type="hidden" name="status" value="{{ $tabAktif }}">
        <div>
            <label for="flt-program" class="mb-1 block text-sm font-semibold whitespace-nowrap" style="color: var(--teks);">Program</label>
            <select id="flt-program" name="program_id" class="select-panel min-h-[44px] max-w-[12rem] rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
                <option value="">Semua</option>
                @foreach ($programs as $program)
                    <option value="{{ $program->id }}" @selected((string) request('program_id') === (string) $program->id)>{{ $program->nama }}</option>
                @endforeach
            </select>
        </div>
    </x-panel.toolbar>

    <x-panel.hasil :paginator="$pengajuans" satuan="pengajuan" />

    <x-panel.tabel
        :kosong="$pengajuans->isEmpty()"
        :kolom="6"
        :filterAktif="request()->filled('cari') || request()->filled('program_id') || $tabAktif !== 'ditindak'"
        teksKosong="Pengajuan dari masyarakat akan tampil di sini setelah ada yang masuk."
    >
        <x-slot:kepala>
            <x-panel.th-sort kolom="nomor" label="Nomor" />
            <x-panel.th-sort kolom="nama_lengkap" label="Nama" />
            <th scope="col" class="px-4 py-3">Program</th>
            <th scope="col" class="px-4 py-3">Status</th>
            <x-panel.th-sort kolom="created_at" label="Masuk" />
            <th scope="col" class="px-4 py-3"><span class="sr-only">Aksi</span></th>
        </x-slot:kepala>
        <x-slot:badan>
            @foreach ($pengajuans as $pengajuan)
                @php $final = in_array($pengajuan->status->value, ['disetujui', 'ditolak'], true); @endphp
                <tr>
                    <td data-label="Nomor" class="angka px-4 py-3 font-semibold whitespace-nowrap">{{ $pengajuan->nomor }}
                        @if (! empty($ganda[$pengajuan->id]))
                            <span class="ml-1 inline-flex items-center align-middle" title="Kemungkinan ganda ({{ $ganda[$pengajuan->id]['jenis'] === 'sama' ? 'program sama' : 'program sejenis' }}): {{ $ganda[$pengajuan->id]['jumlah'] }} pengajuan aktif lain dengan NIK sama">
                                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true" style="color: var(--st-tolak-teks);"><path d="M8 2v6l4 2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M8 14.5v.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/><circle cx="8" cy="8" r="6.5" stroke="currentColor" stroke-width="1.5"/></svg>
                                <span class="sr-only">Kemungkinan ganda</span>
                            </span>
                        @endif
                    </td>
                    <td data-label="Nama" class="px-4 py-3 min-w-[10rem]">{{ $pengajuan->nama_lengkap }}</td>
                    <td data-label="Program" class="px-4 py-3 whitespace-nowrap">
                        <span class="inline-flex min-h-[32px] items-center rounded-full px-3 py-1 text-sm font-semibold whitespace-nowrap" title="{{ $pengajuan->program->nama }}" style="background-color: var(--st-diajukan-latar); color: var(--st-diajukan-teks);">{{ $pengajuan->program->kode }}</span>
                    </td>
                    <td data-label="Status" class="px-4 py-3">
                        <x-ui.badge-status :status="$pengajuan->status->value" />
                        <x-panel.sla :masuk="$pengajuan->created_at" :status="$pengajuan->status->value" />
                    </td>
                    <td data-label="Masuk" class="angka px-4 py-3 whitespace-nowrap">{{ \App\Support\Tanggal::tgl($pengajuan->created_at) }}</td>
                    <td data-label="Aksi" class="px-4 py-3">
                        <x-panel.aksi-baris
                            :ubahHref="'/panel/pengajuan/'.$pengajuan->id"
                            :nama="$pengajuan->nomor"
                            :tampilkanHapus="false"
                            :labelUbah="$final ? 'Detail' : 'Verifikasi'"
                            :ikonUbah="$final ? 'mata' : 'kaca'"
                        />
                    </td>
                </tr>
            @endforeach
        </x-slot:badan>
        <x-slot:kaki>
            {{ $pengajuans->links('components.panel.paginasi') }}
        </x-slot:kaki>
    </x-panel.tabel>
@endsection
