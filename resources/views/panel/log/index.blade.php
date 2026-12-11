{{-- Log aktivitas sistem dengan pencarian. --}}
@extends('layouts.panel')

@section('title', 'Log Aktivitas')
@section('menu-aktif', 'log')
@section('breadcrumb')
    <x-panel.breadcrumb :items="[['label' => 'Log Aktivitas']]" />
@endsection

@section('konten')
    <h1 class="font-judul mb-4 text-2xl font-semibold sm:text-3xl" style="color: var(--judul);">Log Aktivitas</h1>

    <x-panel.toolbar aksi="/panel/log" placari="Cari aktivitas atau pelaku…">
    </x-panel.toolbar>

    <x-panel.hasil :paginator="$logs" satuan="catatan" />

    <x-panel.tabel
        :kosong="$logs->isEmpty()"
        :kolom="3"
        :filterAktif="request()->filled('cari')"
        teksKosong="Aktivitas penting (masuk, verifikasi, kelola data) tercatat di sini."
    >
        <x-slot:kepala>
            <x-panel.th-sort kolom="created_at" label="Waktu" />
            <th scope="col" class="px-4 py-3">Pelaku</th>
            <th scope="col" class="px-4 py-3">Aktivitas</th>
        </x-slot:kepala>
        <x-slot:badan>
            @foreach ($logs as $log)
                <tr>
                    <td data-label="Waktu" class="px-4 py-3 whitespace-nowrap">{{ \App\Support\Tanggal::tglJam($log->created_at) }}</td>
                    <td data-label="Pelaku" class="px-4 py-3 min-w-[10rem]">{{ $log->causer?->name ?? 'Sistem' }}</td>
                    <td data-label="Aktivitas" class="px-4 py-3 min-w-[16rem]">
                        <span class="font-semibold">{{ $log->description }}</span>
                        @if ($log->subject_type)
                            <span class="block text-sm opacity-80">{{ class_basename($log->subject_type) }} #{{ $log->subject_id }}</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </x-slot:badan>
        <x-slot:kaki>
            {{ $logs->links('components.panel.paginasi') }}
        </x-slot:kaki>
    </x-panel.tabel>
@endsection
