{{-- Daftar pengguna. --}}
@extends('layouts.panel')

@section('title', 'Pengguna')
@section('menu-aktif', 'pengguna')
@section('breadcrumb')
    <x-panel.breadcrumb :items="[['label' => 'Pengguna & Peran', 'href' => '/panel/peran'], ['label' => 'Pengguna']]" />
@endsection

@section('konten')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <h1 class="font-judul text-2xl font-semibold sm:text-3xl" style="color: var(--judul);">Pengguna</h1>
        <x-ui.button href="/panel/pengguna/create" class="w-full justify-center sm:w-auto">Tambah pengguna</x-ui.button>
    </div>

    <x-panel.toolbar aksi="/panel/pengguna" placari="Cari nama atau email…">
        <div>
            <label for="flt-peran" class="mb-1 block text-sm font-semibold whitespace-nowrap" style="color: var(--teks);">Peran</label>
            <select id="flt-peran" name="peran" class="select-panel min-h-[44px] rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
                <option value="">Semua</option>
                @foreach ($perans as $peran)
                    <option value="{{ $peran->name }}" @selected(request('peran') === $peran->name)>{{ $peran->name }}</option>
                @endforeach
            </select>
        </div>
    </x-panel.toolbar>

    <x-panel.hasil :paginator="$penggunas" satuan="pengguna" />

    <x-panel.tabel
        :kosong="$penggunas->isEmpty()"
        :kolom="4"
        :filterAktif="request()->filled('cari') || request()->filled('peran')"
        tambahHref="/panel/pengguna/create"
        tambahLabel="Tambah pengguna"
    >
        <x-slot:kepala>
            <x-panel.th-sort kolom="name" label="Nama" />
            <x-panel.th-sort kolom="email" label="Email" />
            <th scope="col" class="px-4 py-3">Peran</th>
            <th scope="col" class="px-4 py-3"><span class="sr-only">Aksi</span></th>
        </x-slot:kepala>
        <x-slot:badan>
            @foreach ($penggunas as $pengguna)
                <tr>
                    <td data-label="Nama" class="px-4 py-3 font-semibold min-w-[10rem]">{{ $pengguna->name }}</td>
                    <td data-label="Email" class="px-4 py-3">{{ $pengguna->email }}</td>
                    <td data-label="Peran" class="px-4 py-3 whitespace-nowrap">{{ $pengguna->roles->pluck('name')->join(', ') }}</td>
                    <td data-label="Aksi" class="px-4 py-3">
                        @if ($pengguna->id !== auth()->id())
                            <x-panel.aksi-baris
                                :ubahHref="'/panel/pengguna/'.$pengguna->id.'/edit'"
                                :nama="$pengguna->name"
                                :aksiHapus="'/panel/pengguna/'.$pengguna->id"
                                :judulHapus="'Hapus '.$pengguna->name.'?'"
                                deskripsiHapus="Akun tidak bisa masuk lagi. Pengajuan miliknya tetap tersimpan tanpa pemilik."
                            />
                        @else
                            <span class="flex items-center gap-2">
                                <a href="/panel/pengguna/{{ $pengguna->id }}/edit" class="tombol-kecil-sekunder inline-flex min-h-[44px] items-center gap-1.5 rounded border px-3 text-sm font-semibold whitespace-nowrap" aria-label="Ubah {{ $pengguna->name }}">
                                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M11 2.5 13.5 5 5.5 13H3v-2.5l8-8Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M9.5 4 12 6.5" stroke="currentColor" stroke-width="1.5"/></svg>
                                    Ubah
                                </a>
                                <span class="inline-flex min-h-[44px] items-center gap-1.5 text-sm opacity-70" title="Akun sendiri / admin terakhir tidak bisa dihapus">
                                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true"><circle cx="8" cy="8" r="6.5" stroke="currentColor" stroke-width="1.5"/><path d="M8 7.5V11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><circle cx="8" cy="5" r="0.9" fill="currentColor"/></svg>
                                    <span aria-hidden="true">Tidak bisa dihapus</span>
                                    <span class="sr-only">Akun sendiri / admin terakhir tidak bisa dihapus</span>
                                </span>
                            </span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </x-slot:badan>
        <x-slot:kaki>
            {{ $penggunas->links('components.panel.paginasi') }}
        </x-slot:kaki>
    </x-panel.tabel>
@endsection
