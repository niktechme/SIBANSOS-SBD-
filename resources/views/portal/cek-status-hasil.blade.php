{{-- Hasil cek status publik: NIK selalu disamarkan. --}}
@extends('layouts.publik')

@section('title', $pengajuan->nomor.' — '.pengaturan('app.nama', 'SIBANSOS SBD'))

@section('konten')
    <p><a href="/cek-status" class="font-semibold underline underline-offset-4" style="color: var(--mengkudu);">← Lacak nomor lain</a></p>
    <div class="mt-2 flex flex-wrap items-center gap-3">
        <h1 class="font-judul text-2xl font-semibold sm:text-3xl" style="color: var(--judul);">{{ $pengajuan->nomor }}</h1>
        <x-ui.badge-status :status="$pengajuan->status->value" />
    </div>

    <x-ui.card class="mt-4">
        <dl class="grid gap-x-6 gap-y-2 text-[15px] sm:grid-cols-2" style="color: var(--teks);">
            <div><dt class="font-semibold">Program</dt><dd>{{ $pengajuan->program->nama }}</dd></div>
            <div><dt class="font-semibold">Nama</dt><dd>{{ $pengajuan->nama_lengkap }}</dd></div>
            <div><dt class="font-semibold">NIK</dt><dd>{{ \App\Support\NikHelper::samarkan($pengajuan->nik) }}</dd></div>
            <div><dt class="font-semibold">Diajukan</dt><dd>{{ \App\Support\Tanggal::tgl($pengajuan->created_at) }}</dd></div>
        </dl>
    </x-ui.card>

    <x-ui.card judul="Perjalanan pengajuan" class="mt-4">
        <x-ui.linimasa :riwayat="$pengajuan->riwayat" />
    </x-ui.card>
@endsection
