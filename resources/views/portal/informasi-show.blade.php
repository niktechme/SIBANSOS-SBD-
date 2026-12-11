{{-- Detail informasi pelayanan publik: teks di-escape, baris baru jadi paragraf. --}}
@extends('layouts.publik')

@section('title', $informasi->judul.' — '.pengaturan('app.nama', 'SIBANSOS SBD'))

@section('konten')
    <p><a href="/informasi" class="font-semibold underline underline-offset-4" style="color: var(--mengkudu);">← Semua informasi</a></p>
    <h1 class="font-judul mt-2 text-2xl font-semibold sm:text-3xl" style="color: var(--judul);">{{ $informasi->judul }}</h1>
    <p class="mt-2 text-sm" style="color: var(--teks);">
        <span class="font-semibold">{{ \App\Models\InformasiPelayanan::labelJenis($informasi->jenis) }}</span>
        · Tayang {{ \App\Support\Tanggal::tgl($informasi->tanggal_tayang) }}
        @if ($informasi->program)
            · Terkait <a href="/program/{{ $informasi->program->kode }}" class="font-semibold underline underline-offset-4" style="color: var(--mengkudu);">{{ $informasi->program->nama }}</a>
        @endif
    </p>

    <x-ui.card class="mt-4">
        @foreach (preg_split('/\R{2,}/', trim($informasi->isi)) as $paragraf)
            <p class="mt-3 text-[15px] first:mt-0" style="color: var(--teks);">{!! nl2br(e($paragraf)) !!}</p>
        @endforeach
    </x-ui.card>
@endsection
