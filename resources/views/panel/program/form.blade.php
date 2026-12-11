{{-- Form program (tambah & ubah). --}}
@extends('layouts.panel')

@section('title', isset($program) ? 'Ubah Program' : 'Tambah Program')
@section('menu-aktif', 'program')
@section('breadcrumb')
    <x-panel.breadcrumb :items="[['label' => 'Program Bantuan', 'href' => '/panel/program'], ['label' => isset($program) ? 'Ubah' : 'Tambah']]" />
@endsection

@section('konten')
    <h1 class="font-judul mb-4 text-2xl font-semibold sm:text-3xl" style="color: var(--judul);">{{ isset($program) ? 'Ubah program' : 'Tambah program' }}</h1>

    <form method="POST" action="{{ isset($program) ? '/panel/program/'.$program->id : '/panel/program' }}" class="rounded border p-5 sm:p-6" style="background-color: var(--permukaan); border-color: var(--garis); border-radius: var(--radius);">
        @csrf
        @if (isset($program))
            @method('PUT')
        @endif
        <div class="grid gap-4 sm:grid-cols-2">
            <x-panel.field nama="kode" label="Kode program" :wajib="true" hint="Huruf/angka/dasis, dipakai pada nomor pengajuan. Contoh: PKH.">
                <input id="p-kode" name="kode" type="text" value="{{ old('kode', $program->kode ?? '') }}" required class="min-h-[44px] w-full rounded border-2 input-panel px-3 py-2 text-base uppercase" style="border-color: var(--garis); border-radius: var(--radius);">
            </x-panel.field>
            <x-panel.field nama="nama" label="Nama program" :wajib="true">
                <input id="p-nama" name="nama" type="text" value="{{ old('nama', $program->nama ?? '') }}" required class="min-h-[44px] w-full rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
            </x-panel.field>
        </div>
        <div class="mt-4 space-y-4">
            <x-panel.field nama="deskripsi" label="Deskripsi" :wajib="true">
                <textarea id="p-deskripsi" name="deskripsi" rows="3" required class="min-h-[44px] w-full rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">{{ old('deskripsi', $program->deskripsi ?? '') }}</textarea>
            </x-panel.field>
            <x-panel.field nama="syarat_kelayakan" label="Syarat kelayakan" hint="Satu syarat per baris, tanpa nomor. Contoh: berdomisili di SBD.">
                <textarea id="p-syarat_kelayakan" name="syarat_kelayakan" rows="3" class="min-h-[44px] w-full rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">{{ old('syarat_kelayakan', $program->syarat_kelayakan ?? '') }}</textarea>
            </x-panel.field>
            <x-panel.field nama="prosedur" label="Prosedur" :wajib="true" hint="Langkah berurutan, satu per baris.">
                <textarea id="p-prosedur" name="prosedur" rows="4" required class="min-h-[44px] w-full rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">{{ old('prosedur', $program->prosedur ?? '') }}</textarea>
            </x-panel.field>
            <div class="grid gap-4 sm:grid-cols-3">
                <x-panel.tanggal nama="tanggal_mulai" label="Tanggal mulai" :nilai="isset($program) ? $program->tanggal_mulai?->format('d/m/Y') : null" />
                <x-panel.tanggal nama="tanggal_selesai" label="Tanggal selesai" :nilai="isset($program) ? $program->tanggal_selesai?->format('d/m/Y') : null" />
                <div class="flex items-end pb-1">
                    <label for="p-is_aktif" class="inline-flex min-h-[44px] cursor-pointer items-center gap-2 font-semibold" style="color: var(--teks);">
                        <input id="p-is_aktif" name="is_aktif" type="checkbox" value="1" @checked(old('is_aktif', $program->is_aktif ?? true)) class="h-5 w-5">
                        Program aktif
                    </label>
                </div>
            </div>
            <div class="mt-4">
                <x-panel.field nama="kelompok_bantuan" label="Kelompok bantuan" hint="Program dengan kelompok sama tidak boleh diajukan bersamaan oleh satu NIK. Kosongkan bila tidak ada.">
                    <input id="p-kelompok_bantuan" name="kelompok_bantuan" type="text" value="{{ old('kelompok_bantuan', $program->kelompok_bantuan ?? '') }}" maxlength="30" class="min-h-[44px] w-full rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
                </x-panel.field>
            </div>
        </div>
        @php
            $barisAwal = old('berkas_rows', isset($program)
                ? $program->syaratBerkas->map(fn ($r) => ['id' => $r->id, 'nama' => $r->nama, 'wajib' => $r->wajib, 'jenis_berkas' => $r->jenis_berkas, 'keterangan' => $r->keterangan])->all()
                : [['id' => null, 'nama' => '', 'wajib' => true, 'jenis_berkas' => 'dokumen_atau_gambar', 'keterangan' => null]]);
        @endphp
        <fieldset class="mt-4 rounded border p-4" style="border-color: var(--garis);">
            <legend class="px-2 text-[15px] font-semibold" style="color: var(--judul);">Berkas yang harus diunggah</legend>
            <p class="mb-3 text-sm" style="color: var(--teks);">Minimal satu berkas wajib. Nama tidak boleh kembar. Urutan baris = urutan di formulir pemohon.</p>
            @if ($errors->first('berkas_rows'))
                <p class="mb-2 text-sm font-semibold" style="color: var(--mengkudu);">{{ $errors->first('berkas_rows') }}</p>
            @endif
            <div x-data="{ baris: @js($barisAwal) }">
                <div class="space-y-3">
                    <template x-for="(b, i) in baris" :key="i">
                        <div class="grid gap-2 rounded border p-3 sm:grid-cols-[1fr_auto] sm:items-end" style="border-color: var(--garis);">
                            <input type="hidden" :name="'berkas_rows[' + i + '][id]'" :value="b.id ?? ''">
                            <div class="grid gap-2 sm:grid-cols-2">
                                <div>
                                    <label :for="'br-nama-' + i" class="mb-1 block text-sm font-semibold" style="color: var(--teks);">Nama berkas</label>
                                    <input :id="'br-nama-' + i" :name="'berkas_rows[' + i + '][nama]'" type="text" x-model="b.nama" maxlength="80" required class="min-h-[44px] w-full rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
                                </div>
                                <div>
                                    <label :for="'br-jenis-' + i" class="mb-1 block text-sm font-semibold" style="color: var(--teks);">Jenis berkas</label>
                                    <select :id="'br-jenis-' + i" :name="'berkas_rows[' + i + '][jenis_berkas]'" x-model="b.jenis_berkas" class="min-h-[44px] w-full rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
                                        <option value="dokumen_atau_gambar">Dokumen atau foto (JPG/PNG/PDF)</option>
                                        <option value="gambar_saja">Foto saja (JPG/PNG)</option>
                                    </select>
                                </div>
                                <div class="sm:col-span-2">
                                    <label :for="'br-ket-' + i" class="mb-1 block text-sm font-semibold" style="color: var(--teks);">Keterangan (opsional)</label>
                                    <input :id="'br-ket-' + i" :name="'berkas_rows[' + i + '][keterangan]'" type="text" x-model="b.keterangan" maxlength="160" class="min-h-[44px] w-full rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
                                </div>
                                <label class="inline-flex min-h-[44px] cursor-pointer items-center gap-2 font-semibold" style="color: var(--teks);">
                                    <input type="checkbox" :name="'berkas_rows[' + i + '][wajib]'" value="1" x-model="b.wajib" class="h-5 w-5">
                                    Wajib
                                </label>
                            </div>
                            <div class="flex gap-1">
                                <button type="button" @click="if (i > 0) { const t = baris[i-1]; baris[i-1] = baris[i]; baris[i] = t; }" :disabled="i === 0" aria-label="Pindahkan ke atas" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded border disabled:opacity-40" style="border-color: var(--garis); color: var(--teks);">↑</button>
                                <button type="button" @click="if (i < baris.length - 1) { const t = baris[i+1]; baris[i+1] = baris[i]; baris[i] = t; }" :disabled="i === baris.length - 1" aria-label="Pindahkan ke bawah" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded border disabled:opacity-40" style="border-color: var(--garis); color: var(--teks);">↓</button>
                                <button type="button" @click="baris.splice(i, 1)" aria-label="Hapus baris berkas" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded border px-2 text-sm font-semibold" style="border-color: var(--garis); color: var(--teks);">Hapus</button>
                            </div>
                        </div>
                    </template>
                </div>
                <button type="button" style="display: none;" x-show="true" @click="baris.push({ id: null, nama: '', wajib: false, jenis_berkas: 'dokumen_atau_gambar', keterangan: null })" class="mt-3 inline-flex min-h-[44px] items-center rounded border-2 px-4 py-2 text-sm font-semibold" style="border-color: var(--nila); color: var(--nila); border-radius: var(--radius);">+ Tambah berkas</button>
                <noscript>
                    <p class="mt-2 text-sm" style="color: var(--teks);">Tanpa JavaScript: isi baris di bawah. Centang "Hapus" untuk membuang baris lama.</p>
                </noscript>
            </div>
            <div x-data x-show="false" x-init="$el.querySelectorAll('input,select,textarea').forEach(i => i.disabled = true)" class="mt-3 space-y-3">
                @foreach ($barisAwal as $i => $b)
                    <div class="grid gap-2 rounded border p-3 sm:grid-cols-2" style="border-color: var(--garis);">
                        <input type="hidden" name="berkas_rows[{{ $i }}][id]" value="{{ $b['id'] ?? '' }}">
                        <div>
                            <label for="nb-nama-{{ $i }}" class="mb-1 block text-sm font-semibold" style="color: var(--teks);">Nama berkas</label>
                            <input id="nb-nama-{{ $i }}" name="berkas_rows[{{ $i }}][nama]" type="text" value="{{ $b['nama'] ?? '' }}" maxlength="80" required class="min-h-[44px] w-full rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
                        </div>
                        <div>
                            <label for="nb-jenis-{{ $i }}" class="mb-1 block text-sm font-semibold" style="color: var(--teks);">Jenis berkas</label>
                            <select id="nb-jenis-{{ $i }}" name="berkas_rows[{{ $i }}][jenis_berkas]" class="min-h-[44px] w-full rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
                                <option value="dokumen_atau_gambar" @selected(($b['jenis_berkas'] ?? '') === 'dokumen_atau_gambar')>Dokumen atau foto (JPG/PNG/PDF)</option>
                                <option value="gambar_saja" @selected(($b['jenis_berkas'] ?? '') === 'gambar_saja')>Foto saja (JPG/PNG)</option>
                            </select>
                        </div>
                        <label class="inline-flex min-h-[44px] cursor-pointer items-center gap-2 font-semibold" style="color: var(--teks);">
                            <input type="checkbox" name="berkas_rows[{{ $i }}][wajib]" value="1" @checked(! empty($b['wajib'])) class="h-5 w-5">
                            Wajib
                        </label>
                        @if (! empty($b['id']))
                            <label class="inline-flex min-h-[44px] cursor-pointer items-center gap-2 text-sm font-semibold" style="color: var(--mengkudu);">
                                <input type="checkbox" name="berkas_rows[{{ $i }}][hapus]" value="1" class="h-5 w-5">
                                Hapus baris ini
                            </label>
                        @endif
                    </div>
                @endforeach
                @for ($j = count($barisAwal); $j < count($barisAwal) + 2; $j++)
                    <div class="grid gap-2 rounded border p-3 sm:grid-cols-2" style="border-color: var(--garis);">
                        <div>
                            <label for="nb-nama-{{ $j }}" class="mb-1 block text-sm font-semibold" style="color: var(--teks);">Nama berkas baru (boleh kosong)</label>
                            <input id="nb-nama-{{ $j }}" name="berkas_rows[{{ $j }}][nama]" type="text" value="" maxlength="80" class="min-h-[44px] w-full rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
                        </div>
                        <div>
                            <label for="nb-jenis-{{ $j }}" class="mb-1 block text-sm font-semibold" style="color: var(--teks);">Jenis berkas</label>
                            <select id="nb-jenis-{{ $j }}" name="berkas_rows[{{ $j }}][jenis_berkas]" class="min-h-[44px] w-full rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
                                <option value="dokumen_atau_gambar">Dokumen atau foto (JPG/PNG/PDF)</option>
                                <option value="gambar_saja">Foto saja (JPG/PNG)</option>
                            </select>
                        </div>
                    </div>
                @endfor
            </div>
        </fieldset>
        <div class="aksi-formulir flex flex-col gap-2 sm:flex-row sm:flex-wrap">
            <x-ui.button class="w-full justify-center sm:w-auto">Simpan</x-ui.button>
            <x-ui.button varian="kedua" href="/panel/program" class="w-full justify-center sm:w-auto">Batal</x-ui.button>
        </div>
    </form>
@endsection
