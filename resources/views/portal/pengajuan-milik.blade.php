{{-- Daftar pengajuan milik pemohon. --}}
@extends('layouts.publik')

@section('title', 'Pengajuan Saya — '.pengaturan('app.nama', 'SIBANSOS SBD'))

@section('konten')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h1 class="font-judul text-3xl font-semibold" style="color: var(--judul);">Pengajuan saya</h1>
        <x-ui.button href="/pengajuan/buat">Buat pengajuan baru</x-ui.button>
    </div>

    <div class="space-y-4">
        @forelse ($pengajuans as $pengajuan)
            <x-ui.card>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <p class="font-semibold" style="color: var(--judul);">{{ $pengajuan->nomor }}</p>
                    <x-ui.badge-status :status="$pengajuan->status->value" />
                </div>
                <p class="mt-1 text-[15px]" style="color: var(--teks);">{{ $pengajuan->program->nama }} · masuk {{ \App\Support\Tanggal::tgl($pengajuan->created_at) }}</p>
                @if ($pengajuan->status->value === 'perlu_perbaikan')
                    <p class="mt-2"><a href="/pengajuan-saya/{{ $pengajuan->id }}/perbaiki" class="inline-flex min-h-[44px] items-center font-semibold underline underline-offset-4" style="color: var(--mengkudu);">Perbaiki sekarang →</a></p>
                @else
                    <p class="mt-2"><a href="/pengajuan-saya/{{ $pengajuan->id }}" class="inline-flex min-h-[44px] items-center font-semibold underline underline-offset-4" style="color: var(--mengkudu);">Lihat linimasa</a></p>
                @endif
            </x-ui.card>
        @empty
            <x-ui.card>
                <p style="color: var(--teks);">Anda belum pernah mengajukan. Mulai dari formulir — hanya beberapa menit.</p>
                <p class="mt-3"><x-ui.button href="/pengajuan/buat">Ajukan sekarang</x-ui.button></p>
            </x-ui.card>
        @endforelse
    </div>

    <div class="mt-4">{{ $pengajuans->links('components.panel.paginasi') }}</div>
@endsection
