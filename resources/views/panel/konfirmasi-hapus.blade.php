{{-- Konfirmasi hapus tanpa JavaScript: form DELETE server-side. --}}
@extends('layouts.panel')

@section('title', 'Konfirmasi Hapus')
@section('menu-aktif', 'dashboard')
@section('breadcrumb')
    <x-panel.breadcrumb :items="[['label' => 'Konfirmasi Hapus']]" />
@endsection

@section('konten')
    <x-ui.card judul="{{ $judul }}">
        @if ($deskripsi !== '')
            <p style="color: var(--teks);">{{ $deskripsi }}</p>
        @endif
        <form method="POST" action="{{ $aksi }}" class="mt-5 flex flex-wrap gap-2">
            @csrf
            @method('DELETE')
            <button type="submit" class="inline-flex min-h-[44px] items-center rounded px-5 py-2 text-base font-semibold text-white" style="background-color: var(--mengkudu); border-radius: var(--radius);">Ya, hapus</button>
            <x-ui.button varian="kedua" href="{{ $kembali }}">Batal</x-ui.button>
        </form>
    </x-ui.card>
@endsection
