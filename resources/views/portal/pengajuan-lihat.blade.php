{{-- Detail milik pemohon: NIK disamarkan, tombol WhatsApp + PDF. --}}
@extends('layouts.publik')

@section('title', $pengajuan->nomor.' — '.pengaturan('app.nama', 'SIBANSOS SBD'))

@section('konten')
    <p><a href="/pengajuan-saya" class="font-semibold underline underline-offset-4" style="color: var(--mengkudu);">← Kembali ke daftar</a></p>
    <div class="mt-2 flex flex-wrap items-center gap-3">
        <h1 class="font-judul text-2xl font-semibold sm:text-3xl" style="color: var(--judul);">{{ $pengajuan->nomor }}</h1>
        <x-ui.badge-status :status="$pengajuan->status->value" />
    </div>

    <x-ui.card judul="Ringkasan" class="mt-4">
        <dl class="grid gap-x-6 gap-y-2 text-[15px] sm:grid-cols-2" style="color: var(--teks);">
            <div><dt class="font-semibold">Program</dt><dd>{{ $pengajuan->program->nama }}</dd></div>
            <div><dt class="font-semibold">Nama</dt><dd>{{ $pengajuan->nama_lengkap }}</dd></div>
            <div><dt class="font-semibold">NIK</dt><dd>{{ \App\Support\NikHelper::samarkan($pengajuan->nik) }}</dd></div>
            <div><dt class="font-semibold">Diajukan</dt><dd>{{ \App\Support\Tanggal::tgl($pengajuan->created_at) }}</dd></div>
        </dl>
        @if ($pengajuan->status->value === 'perlu_perbaikan')
            @php
                $catatanPerbaikan = $pengajuan->riwayat->where('ke_status.value', 'perlu_perbaikan')->last()?->catatan;
            @endphp
            <div class="mt-4 rounded border-l-4 p-4" style="background-color: var(--st-perbaikan-latar); color: var(--st-perbaikan-teks); border-radius: var(--radius);" role="note" aria-label="Perlu diperbaiki">
                <p class="font-semibold">Perlu diperbaiki: lihat catatan petugas</p>
                @if ($catatanPerbaikan)
                    <p class="mt-1 text-[15px]">{{ $catatanPerbaikan }}</p>
                @endif
                <p class="mt-3"><x-ui.button href="/pengajuan-saya/{{ $pengajuan->id }}/perbaiki">Perbaiki pengajuan</x-ui.button></p>
            </div>
        @endif
        <div class="mt-4 flex flex-wrap gap-2">
            <a
                href="https://wa.me/?text={{ urlencode('Pengajuan bantuan sosial saya nomor '.$pengajuan->nomor.' ('.$pengajuan->program->nama.') — pantau di SIBANSOS SBD.') }}"
                target="_blank"
                rel="noopener"
                class="inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded px-5 py-2.5 text-base font-semibold text-white whitespace-nowrap sm:w-auto"
                style="background-color: var(--hijau-sirih, #3f6b4e); border-radius: var(--radius);"
            >
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3a9 9 0 0 0-7.8 13.5L3 21l4.6-1.2A9 9 0 1 0 12 3Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="M9 9.5c.5 2.5 3 5 5.5 5.5l1-1.5 2 1c-.5 1.5-1.5 2-3 1.5-3-1-6.5-4.5-7.5-7.5-.5-1.5 0-2.5 1.5-3l1 2L9 9.5Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg>
                Bagikan via WhatsApp
            </a>
            <a
                href="/pengajuan-saya/{{ $pengajuan->id }}/bukti"
                class="inline-flex min-h-[44px] w-full items-center justify-center rounded border-2 px-5 py-2.5 text-base font-semibold whitespace-nowrap sm:w-auto"
                style="border-color: var(--nila); color: var(--nila); border-radius: var(--radius);"
            >Simpan sebagai PDF</a>
        </div>
    </x-ui.card>

    <x-ui.card judul="Linimasa status" class="mt-4">
        <x-ui.linimasa :riwayat="$pengajuan->riwayat" />
    </x-ui.card>
@endsection
