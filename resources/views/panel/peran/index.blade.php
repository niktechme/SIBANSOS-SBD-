{{-- Matriks peran dan hak akses. --}}
@extends('layouts.panel')

@section('title', 'Peran & Hak Akses')
@section('menu-aktif', 'peran')
@section('breadcrumb')
    <x-panel.breadcrumb :items="[['label' => 'Peran & Hak Akses']]" />
@endsection

@section('konten')
    <h1 class="font-judul mb-4 text-2xl font-semibold sm:text-3xl" style="color: var(--judul);">Peran & Hak Akses</h1>

    <x-panel.tabel :kolom="4">
        <x-slot:kepala>
            <th scope="col" class="px-4 py-3">Peran</th>
            <th scope="col" class="px-4 py-3">Pengguna</th>
            <th scope="col" class="px-4 py-3">Hak akses</th>
            <th scope="col" class="px-4 py-3"><span class="sr-only">Aksi</span></th>
        </x-slot:kepala>
        <x-slot:badan>
            @foreach ($perans as $peran)
                <tr>
                    <td data-label="Peran" class="px-4 py-3 font-semibold whitespace-nowrap">{{ $peran->name }}</td>
                    <td data-label="Pengguna" class="px-4 py-3 whitespace-nowrap">{{ $peran->users_count }} akun</td>
                    <td data-label="Hak akses" class="px-4 py-3 min-w-[16rem]">{{ $peran->permissions->pluck('name')->map(fn ($n) => \App\Support\ModulIzin::label($n))->join(', ') ?: '—' }}</td>
                    <td data-label="Aksi" class="px-4 py-3 whitespace-nowrap">
                        <a href="/panel/peran/{{ $peran->id }}/edit" class="inline-flex min-h-[44px] items-center font-semibold underline underline-offset-4" style="color: var(--mengkudu);">Atur hak akses</a>
                    </td>
                </tr>
            @endforeach
        </x-slot:badan>
    </x-panel.tabel>
@endsection
