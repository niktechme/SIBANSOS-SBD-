{{-- Form informasi pelayanan (tambah & ubah). --}}
@extends('layouts.panel')

@section('title', isset($informasi) ? 'Ubah Informasi' : 'Tambah Informasi')
@section('menu-aktif', 'informasi')
@section('breadcrumb')
    <x-panel.breadcrumb :items="[['label' => 'Informasi Pelayanan', 'href' => '/panel/informasi'], ['label' => isset($informasi) ? 'Ubah' : 'Tambah']]" />
@endsection

@section('konten')
    <h1 class="font-judul mb-4 text-2xl font-semibold sm:text-3xl" style="color: var(--judul);">{{ isset($informasi) ? 'Ubah informasi' : 'Tambah informasi' }}</h1>

    <form method="POST" action="{{ isset($informasi) ? '/panel/informasi/'.$informasi->id : '/panel/informasi' }}" class="rounded border p-5 sm:p-6" style="background-color: var(--permukaan); border-color: var(--garis); border-radius: var(--radius);">
        @csrf
        @if (isset($informasi))
            @method('PUT')
        @endif
        <div class="grid gap-4">
            <x-ui.input nama="judul" label="Judul" :wajib="true" :nilai="$informasi->judul ?? null" maxlength="160" />
            <div class="grid gap-4" x-data="{ jumlah: 0 }" x-init="jumlah = $el.querySelector('textarea').value.length">
                <x-panel.field nama="isi" label="Isi informasi" :wajib="true" hint="Teks biasa (tanpa HTML). Baris kosong menjadi paragraf baru di portal. Maksimal 5000 karakter.">
                    <textarea id="p-isi" name="isi" rows="6" required maxlength="5000" @input="jumlah = $el.value.length" class="min-h-[44px] w-full rounded border-2 input-panel px-3 py-2 text-base" style="border-color: {{ $errors->first('isi') ? 'var(--mengkudu)' : 'var(--garis)' }}; border-radius: var(--radius);">{{ old('isi', $informasi->isi ?? '') }}</textarea>
                </x-panel.field>
                <p class="-mt-2 text-sm" aria-live="polite" style="color: var(--teks);"><span style="display: none;" x-show="true"><span x-text="jumlah">0</span> / 5000</span><noscript> Maksimal 5000 karakter.</noscript></p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-panel.field nama="jenis" label="Jenis" :wajib="true">
                    <select id="p-jenis" name="jenis" required class="select-panel min-h-[44px] w-full rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
                        @foreach (\App\Models\InformasiPelayanan::daftarJenis() as $j)
                            <option value="{{ $j }}" @selected(old('jenis', $informasi->jenis ?? '') === $j)>{{ \App\Models\InformasiPelayanan::labelJenis($j) }}</option>
                        @endforeach
                    </select>
                </x-panel.field>
                <x-panel.field nama="program_id" label="Program terkait" hint="Opsional. Bila diisi, tampil di detail program tersebut.">
                    <select id="p-program_id" name="program_id" class="select-panel min-h-[44px] w-full rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
                        <option value="">— Umum (semua program) —</option>
                        @foreach ($programs as $program)
                            <option value="{{ $program->id }}" @selected((string) old('program_id', $informasi->program_id ?? '') === (string) $program->id)>{{ $program->kode }} — {{ $program->nama }}</option>
                        @endforeach
                    </select>
                </x-panel.field>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-panel.tanggal nama="tanggal_tayang" label="Tanggal tayang" :wajib="true" :nilai="isset($informasi) ? $informasi->tanggal_tayang?->format('d/m/Y') : null" />
                <x-panel.tanggal nama="tanggal_berakhir" label="Tanggal berakhir" :nilai="isset($informasi) ? $informasi->tanggal_berakhir?->format('d/m/Y') : null" hint="Opsional. Kosongkan bila tayang terus." />
            </div>
            <x-panel.sakelar nama="diterbitkan" label="Status terbit" teksAktif="Terbit di portal" teksMati="Draf, tidak tampil di portal" :checked="(bool) old('diterbitkan', $informasi->diterbitkan ?? false)" hint="Draf tidak tampil di portal meski tanggalnya masuk." />
        </div>
        <div class="aksi-formulir flex flex-col gap-2 sm:flex-row sm:flex-wrap">
            <x-ui.button class="w-full justify-center sm:w-auto">Simpan</x-ui.button>
            <x-ui.button varian="kedua" href="/panel/informasi" class="w-full justify-center sm:w-auto">Batal</x-ui.button>
        </div>
    </form>
@endsection
