{{-- Detail program: syarat, berkas, prosedur, jadwal, status. --}}
@extends('layouts.publik')

@section('title', $program->nama.' — '.pengaturan('app.nama', 'SIBANSOS SBD'))

@php
    $buka = $program->is_aktif;
    $tautanAjukan = '/pengajuan/buat?program='.$program->kode;
@endphp

@section('konten')
    <p><a href="/program" class="font-semibold underline underline-offset-4" style="color: var(--mengkudu);">← Semua program</a></p>
    <div class="mt-2 flex flex-wrap items-center gap-3">
        <h1 class="font-judul text-3xl font-semibold" style="color: var(--judul);">{{ $program->nama }}</h1>
        @if ($buka)
            <x-ui.button href="{{ $tautanAjukan }}">Ajukan program ini</x-ui.button>
        @endif
    </div>
    <p class="mt-2">
        @if ($buka)
            <span class="inline-flex min-h-[32px] items-center gap-1.5 rounded-full px-3 py-1 text-sm font-semibold whitespace-nowrap" style="background-color: var(--st-setuju-latar); color: var(--st-setuju-teks);">
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m3 8.5 3.5 3.5L13 4.5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Pendaftaran dibuka
            </span>
        @else
            <span class="inline-flex min-h-[32px] items-center gap-1.5 rounded-full px-3 py-1 text-sm font-semibold whitespace-nowrap" style="background-color: var(--st-tolak-latar); color: var(--st-tolak-teks);">
                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m4 4 8 8M12 4l-8 8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                Pendaftaran ditutup
            </span>
        @endif
        <span class="ml-2 text-sm" style="color: var(--teks);">Periode: {{ \App\Support\Tanggal::rentang($program->tanggal_mulai, $program->tanggal_selesai) }}</span>
    </p>

    <div class="mt-6 grid items-start gap-4 md:grid-cols-2">
        <x-ui.card judul="Tentang program ini">
            <p style="color: var(--teks);">{{ $program->deskripsi }}</p>
        </x-ui.card>
        @if ($program->syarat_kelayakan)
            <x-ui.card judul="Syarat kelayakan">
                <ul class="list-disc space-y-1 pl-5" style="color: var(--teks);">
                    @foreach (\App\Support\NormalisasiTeks::baris($program->syarat_kelayakan) as $syarat)
                        <li>{{ $syarat }}</li>
                    @endforeach
                </ul>
            </x-ui.card>
        @endif
    </div>

    <x-ui.card judul="Berkas yang diunggah" class="mt-4">
        @if ($program->syaratBerkas->isEmpty())
            <p style="color: var(--teks);">Ikuti petunjuk petugas untuk berkas program ini.</p>
        @else
            <ul class="space-y-2">
                @foreach ($program->syaratBerkas as $dok)
                    <li class="flex flex-wrap items-center gap-2 text-[15px]" style="color: var(--teks);">
                        <span class="font-semibold">{{ $dok->nama }}</span>
                        @if ($dok->wajib)
                            <span class="inline-flex min-h-[28px] items-center rounded-full px-2.5 py-0.5 text-xs font-bold whitespace-nowrap" style="background-color: var(--st-tolak-latar); color: var(--st-tolak-teks);">Wajib</span>
                        @else
                            <span class="inline-flex min-h-[28px] items-center rounded-full px-2.5 py-0.5 text-xs font-bold whitespace-nowrap" style="background-color: var(--st-diajukan-latar); color: var(--st-diajukan-teks);">Opsional</span>
                        @endif
                        @if ($dok->keterangan)
                            <span class="w-full text-sm opacity-80">{{ $dok->keterangan }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </x-ui.card>

    @if ($jadwals->isNotEmpty())
        <x-ui.card judul="Jadwal dan informasi program" class="mt-4">
            <ul class="space-y-3">
                @foreach ($jadwals as $jadwal)
                    <li class="text-[15px]" style="color: var(--teks);">
                        <a href="/informasi/{{ $jadwal->slug }}" class="font-semibold underline underline-offset-4" style="color: var(--mengkudu);">{{ $jadwal->judul }}</a>
                        <span class="block text-sm opacity-80">{{ \App\Models\InformasiPelayanan::labelJenis($jadwal->jenis) }} · {{ \App\Support\Tanggal::tgl($jadwal->tanggal_tayang) }}</span>
                    </li>
                @endforeach
            </ul>
        </x-ui.card>
    @endif

    <x-ui.card judul="Cara mengajukan" class="mt-4">
        <ol class="list-decimal space-y-1 pl-5" style="color: var(--teks);">
            @foreach (\App\Support\NormalisasiTeks::baris($program->prosedur) as $langkah)
                <li>{{ $langkah }}</li>
            @endforeach
        </ol>
        <p class="mt-3 text-sm" style="color: var(--teks);">Catatan: bila diperlukan, petugas akan menghubungi Anda untuk proses di luar sistem (misalnya survei lapangan).</p>
        <p class="mt-4">
            @if ($buka)
                <x-ui.button href="{{ $tautanAjukan }}">Ajukan program ini</x-ui.button>
            @else
                <span class="inline-flex min-h-[44px] cursor-not-allowed items-center rounded border-2 px-5 py-2.5 text-base font-semibold whitespace-nowrap opacity-60" aria-disabled="true" style="border-color: var(--garis); color: var(--teks);">Pendaftaran ditutup</span>
                <span class="mt-1 block text-sm" style="color: var(--teks);">Program ini sedang tidak menerima pengajuan. Pantau halaman ini untuk periode berikutnya.</span>
            @endif
        </p>
    </x-ui.card>

    @if ($buka)
        <div class="sticky bottom-0 -mx-4 mt-4 border-t px-4 py-3 sm:static sm:border-0 sm:bg-transparent sm:p-0" style="background-color: var(--permukaan); border-color: var(--garis);">
            <x-ui.button href="{{ $tautanAjukan }}" class="w-full justify-center sm:w-auto">Ajukan program ini</x-ui.button>
        </div>
    @endif
@endsection
