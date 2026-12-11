{{-- Daftar informasi pelayanan publik. --}}
@extends('layouts.publik')

@section('title', 'Informasi — '.pengaturan('app.nama', 'SIBANSOS SBD'))

@section('konten')
    <h1 class="font-judul text-2xl font-semibold sm:text-3xl" style="color: var(--judul);">Informasi Pelayanan</h1>
    <p class="mt-1 text-[15px]" style="color: var(--teks);">Pengumuman, jadwal pelayanan dan penyaluran, serta panduan resmi.</p>

    <nav aria-label="Filter jenis informasi" class="mt-4 flex flex-wrap gap-2">
        <a href="/informasi" class="inline-flex min-h-[44px] items-center rounded-full border-2 px-4 text-sm font-semibold whitespace-nowrap" style="{{ $jenisAktif === '' ? 'background-color: var(--nila); border-color: var(--nila); color: #fff;' : 'border-color: var(--garis); color: var(--teks);' }}" @if ($jenisAktif === '') aria-current="page" @endif>Semua</a>
        @foreach (\App\Models\InformasiPelayanan::daftarJenis() as $j)
            <a href="/informasi?jenis={{ $j }}" class="inline-flex min-h-[44px] items-center rounded-full border-2 px-4 text-sm font-semibold whitespace-nowrap" style="{{ $jenisAktif === $j ? 'background-color: var(--nila); border-color: var(--nila); color: #fff;' : 'border-color: var(--garis); color: var(--teks);' }}" @if ($jenisAktif === $j) aria-current="page" @endif>{{ \App\Models\InformasiPelayanan::labelJenis($j) }}</a>
        @endforeach
    </nav>

    <div class="mt-4 grid gap-4 md:grid-cols-2">
        @forelse ($informasis as $info)
            <x-ui.card judul="{{ $info->judul }}" class="flex h-full flex-col">
                <p class="text-sm" style="color: var(--teks);">
                    <span class="font-semibold">{{ \App\Models\InformasiPelayanan::labelJenis($info->jenis) }}</span>
                    · {{ \App\Support\Tanggal::tgl($info->tanggal_tayang) }}
                </p>
                <p class="mt-2 line-clamp-3 text-[15px]" style="color: var(--teks);">{{ \Illuminate\Support\Str::words($info->isi, 24) }}</p>
                <p class="mt-auto pt-3"><x-ui.button varian="kedua" href="/informasi/{{ $info->slug }}">Baca selengkapnya</x-ui.button></p>
            </x-ui.card>
        @empty
            <p style="color: var(--teks);">Belum ada informasi pada filter ini.</p>
        @endforelse
    </div>

    @if ($informasis->hasPages())
        <div class="mt-4">{{ $informasis->links('components.panel.paginasi') }}</div>
    @endif
@endsection
