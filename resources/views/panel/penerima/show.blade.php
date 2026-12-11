{{-- Detail penerima bantuan. --}}
@extends('layouts.panel')

@section('title', 'Detail Penerima')
@section('menu-aktif', 'penerima')
@section('breadcrumb')
    <x-panel.breadcrumb :items="[['label' => 'Penerima Bantuan', 'href' => '/panel/penerima'], ['label' => $penerima->pengajuan->nomor]]" />
@endsection

@section('konten')
    <h1 class="font-judul mb-4 text-2xl font-semibold sm:text-3xl" style="color: var(--judul);">Penerima — {{ $penerima->pengajuan->nama_lengkap }}</h1>

    <x-ui.card judul="Rincian penetapan">
        <dl class="grid gap-x-6 gap-y-3 text-[15px] sm:grid-cols-2" style="color: var(--teks);">
            <div><dt class="font-semibold">Nomor pengajuan</dt><dd><a href="/panel/pengajuan/{{ $penerima->pengajuan->id }}" class="font-semibold underline underline-offset-4" style="color: var(--mengkudu);">{{ $penerima->pengajuan->nomor }}</a></dd></div>
            <div><dt class="font-semibold">Program</dt><dd>{{ $penerima->program->nama }}</dd></div>
            <div><dt class="font-semibold">Periode</dt><dd>{{ $penerima->periode }}</dd></div>
            <div><dt class="font-semibold">Ditetapkan oleh</dt><dd>{{ $penerima->penetap?->name ?? '—' }} pada {{ \App\Support\Tanggal::tglJam($penerima->created_at) }}</dd></div>
            @if ($penerima->keterangan)
                <div class="sm:col-span-2"><dt class="font-semibold">Keterangan</dt><dd>{{ $penerima->keterangan }}</dd></div>
            @endif
        </dl>
    </x-ui.card>
@endsection
