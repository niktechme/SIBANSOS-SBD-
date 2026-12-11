{{-- Form pengguna (tambah & ubah). --}}
@extends('layouts.panel')

@section('title', isset($pengguna) ? 'Ubah Pengguna' : 'Tambah Pengguna')
@section('menu-aktif', 'pengguna')
@section('breadcrumb')
    <x-panel.breadcrumb :items="[['label' => 'Pengguna', 'href' => '/panel/pengguna'], ['label' => isset($pengguna) ? 'Ubah' : 'Tambah']]" />
@endsection

@section('konten')
    <h1 class="font-judul mb-4 text-2xl font-semibold sm:text-3xl" style="color: var(--judul);">{{ isset($pengguna) ? 'Ubah pengguna' : 'Tambah pengguna' }}</h1>

    <form method="POST" action="{{ isset($pengguna) ? '/panel/pengguna/'.$pengguna->id : '/panel/pengguna' }}" class="max-w-2xl rounded border p-5 sm:p-6" style="background-color: var(--permukaan); border-color: var(--garis); border-radius: var(--radius);">
        @csrf
        @if (isset($pengguna))
            @method('PUT')
        @endif
        <div class="space-y-4">
            <x-panel.field nama="name" label="Nama lengkap" :wajib="true">
                <input id="p-name" name="name" type="text" value="{{ old('name', $pengguna->name ?? '') }}" required class="min-h-[44px] w-full rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
            </x-panel.field>
            <x-panel.field nama="email" label="Alamat email" :wajib="true">
                <input id="p-email" name="email" type="email" value="{{ old('email', $pengguna->email ?? '') }}" required class="min-h-[44px] w-full rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
            </x-panel.field>
            <x-panel.field nama="password" label="Kata sandi {{ isset($pengguna) ? '(kosongkan bila tidak diubah)' : '(minimal 8 karakter)' }}" :wajib="!isset($pengguna)">
                <input id="p-password" name="password" type="password" @if (!isset($pengguna)) required @endif autocomplete="new-password" class="min-h-[44px] w-full rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
            </x-panel.field>
            <x-panel.field nama="password_confirmation" label="Ulangi kata sandi">
                <input id="p-password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="min-h-[44px] w-full rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
            </x-panel.field>
            <fieldset>
                <legend class="mb-1 block text-[15px] font-semibold" style="color: var(--teks);">Peran <span aria-hidden="true" style="color: var(--mengkudu);">*</span><span class="sr-only">(wajib dipilih)</span></legend>
                <div class="space-y-2">
                    @foreach ($perans as $peran)
                        <label for="p-peran-{{ $peran->id }}" class="inline-flex min-h-[44px] cursor-pointer items-center gap-2 rounded border px-3" style="border-color: var(--garis); color: var(--teks);">
                            <input id="p-peran-{{ $peran->id }}" name="roles[]" type="checkbox" value="{{ $peran->name }}" @checked(in_array($peran->name, old('roles', isset($pengguna) ? $pengguna->roles->pluck('name')->all() : []), true)) class="h-5 w-5">
                            {{ $peran->name }}
                        </label>
                    @endforeach
                </div>
                @if ($errors->first('roles'))
                    <p class="mt-1 text-sm font-semibold" style="color: var(--mengkudu);">{{ $errors->first('roles') }}</p>
                @endif
            </fieldset>
        </div>
        <div class="aksi-formulir flex flex-col gap-2 sm:flex-row sm:flex-wrap">
            <x-ui.button class="w-full justify-center sm:w-auto">Simpan</x-ui.button>
            <x-ui.button varian="kedua" href="/panel/pengguna" class="w-full justify-center sm:w-auto">Batal</x-ui.button>
        </div>
    </form>
@endsection
