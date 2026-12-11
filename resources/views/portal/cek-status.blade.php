{{-- Cek status publik: nomor + 4 digit NIK (rate limit manual di controller). --}}
@extends('layouts.publik')

@section('title', 'Cek Status — '.pengaturan('app.nama', 'SIBANSOS SBD'))

@section('konten')
    <h1 class="font-judul text-3xl font-semibold" style="color: var(--judul);">Lacak pengajuan Anda</h1>
    <p class="mt-2 max-w-2xl" style="color: var(--teks);">Masukkan nomor pengajuan dan 4 angka terakhir NIK. Tidak perlu masuk akun.</p>

    @if (! empty($terlaluSering))
        <x-ui.alert jenis="galat" pesan="Terlalu banyak percobaan, coba lagi beberapa menit lagi." />
    @endif

    @if (! empty($tidakKetemu))
        <x-ui.alert jenis="galat" pesan="Nomor atau 4 digit NIK tidak cocok dengan data kami. Periksa kembali huruf dan angkanya." />
    @endif

    <x-ui.card class="mt-4">
        <form method="POST" action="/cek-status" class="grid gap-4 sm:max-w-xl">
            @csrf
            <x-ui.input nama="nomor" label="Nomor pengajuan" :wajib="true" nilai="{{ old('nomor') }}" autocapitalize="characters" />
            <x-ui.input nama="nik_akhir" label="4 angka terakhir NIK" :wajib="true" inputmode="numeric" maxlength="4" nilai="{{ old('nik_akhir') }}" />
            <div><x-ui.button>Lacak sekarang</x-ui.button></div>
        </form>
    </x-ui.card>
@endsection
