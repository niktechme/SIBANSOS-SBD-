{{-- Daftar program bantuan sosial. --}}
@extends('layouts.publik')

@section('title', 'Program Bantuan — '.pengaturan('app.nama', 'SIBANSOS SBD'))

@section('konten')
    <h1 class="font-judul text-3xl font-semibold" style="color: var(--judul);">Program Bantuan Sosial</h1>
    <p class="mt-2 max-w-2xl" style="color: var(--teks);">Baca syarat dan caranya, lalu ajukan yang sesuai dengan kondisi Anda.</p>

    <div class="mt-6 grid gap-4 md:grid-cols-2">
        @forelse ($programs as $program)
            <x-ui.card judul="{{ $program->nama }}">
                <p>
                    @if ($program->is_aktif)
                        <span class="inline-flex min-h-[32px] items-center rounded-full px-3 py-1 text-sm font-semibold whitespace-nowrap" style="background-color: var(--st-setuju-latar); color: var(--st-setuju-teks);">Dibuka</span>
                    @else
                        <span class="inline-flex min-h-[32px] items-center rounded-full px-3 py-1 text-sm font-semibold whitespace-nowrap" style="background-color: var(--st-tolak-latar); color: var(--st-tolak-teks);">Ditutup</span>
                    @endif
                </p>
                <p class="mt-2 text-[15px]" style="color: var(--teks);">{{ \Illuminate\Support\Str::limit($program->deskripsi, 160) }}</p>
                <p class="mt-3"><a href="/program/{{ $program->kode }}" class="inline-flex min-h-[44px] items-center font-semibold underline underline-offset-4" style="color: var(--mengkudu);">Syarat & cara daftar</a></p>
            </x-ui.card>
        @empty
            <p style="color: var(--teks);">Belum ada program.</p>
        @endforelse
    </div>

    <div class="mt-4">{{ $programs->links('components.panel.paginasi') }}</div>
@endsection
