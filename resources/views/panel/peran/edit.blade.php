{{-- Matriks centang hak akses per peran. --}}
@extends('layouts.panel')

@section('title', 'Atur Hak Akses')
@section('menu-aktif', 'peran')
@section('breadcrumb')
    <x-panel.breadcrumb :items="[['label' => 'Peran & Hak Akses', 'href' => '/panel/peran'], ['label' => $peran->name]]" />
@endsection

@section('konten')
    <h1 class="font-judul mb-1 text-2xl font-semibold sm:text-3xl" style="color: var(--judul);">Hak akses: {{ $peran->name }}</h1>
    <p class="mb-4" style="color: var(--teks);">Centang izin yang boleh dipakai peran ini, lalu simpan.</p>

    <form method="POST" action="/panel/peran/{{ $peran->id }}" class="rounded border p-5 sm:p-6" style="background-color: var(--permukaan); border-color: var(--garis); border-radius: var(--radius);">
        @csrf
        @method('PUT')
        <div class="grid gap-4 md:grid-cols-2">
            @foreach ($kelompok as $modul => $izins)
                <fieldset class="rounded border p-4" style="border-color: var(--garis);">
                    <legend class="px-2 font-semibold" style="color: var(--judul);">{{ $modul }}</legend>
                    <div class="space-y-2">
                        @foreach ($izins as $nama)
                            <label for="izin-{{ md5($nama) }}" class="inline-flex min-h-[44px] cursor-pointer items-center gap-2" style="color: var(--teks);">
                                <input id="izin-{{ md5($nama) }}" name="permissions[]" type="checkbox" value="{{ $nama }}" @checked($peran->permissions->contains('name', $nama)) class="h-5 w-5">
                                {{ \App\Support\ModulIzin::label($nama) }}
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach
        </div>
        <div class="mt-5 flex flex-wrap gap-2">
            <x-ui.button>Simpan hak akses</x-ui.button>
            <x-ui.button varian="kedua" href="/panel/peran">Batal</x-ui.button>
        </div>
    </form>
@endsection
