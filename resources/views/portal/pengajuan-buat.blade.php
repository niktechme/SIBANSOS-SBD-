{{-- Wizard pengajuan: SATU form, 4 fieldset. Tanpa JS tampil panjang + validasi
     server; dengan Alpine selangkah per layar, galat inline, dan kompres. --}}
@extends('layouts.publik')

@section('title', 'Ajukan Bantuan — '.pengaturan('app.nama', 'SIBANSOS SBD'))

@php
    $bulanNama = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];
    $tahunIni = (int) now()->format('Y');
    $semuaSlot = collect($grupBerkas ?? [])->flatten(1);
@endphp

@section('konten')
    <h1 class="font-judul text-3xl font-semibold" style="color: var(--judul);">Formulir pengajuan bantuan</h1>
    <p class="mt-2 max-w-2xl" style="color: var(--teks);">Isi data diri, pilih program, unggah berkas, lalu tinjau sebelum dikirim. Kolom bertanda <span aria-hidden="true" style="color: var(--mengkudu);">*</span> wajib diisi.</p>

    @if ($errors->any())
        <x-ui.alert jenis="galat" pesan="Ada {{ $errors->count() }} isian yang perlu dibetulkan. Periksa kembali formulir di bawah." />
    @endif

    <form
        method="POST"
        action="/pengajuan"
        enctype="multipart/form-data"
        class="mt-6"
        data-langkah-awal="{{ $langkahAwal }}"
        data-maks-mb="{{ pengaturan('berkas.maks_mb', 2) }}"
        x-data="wizardPengajuan(@js([
            'nama_lengkap' => old('nama_lengkap', ''),
            'nik' => old('nik', ''),
            'no_kk' => old('no_kk', ''),
            'tempat_lahir' => old('tempat_lahir', ''),
            'alamat' => old('alamat', ''),
            'desa' => old('desa', ''),
            'kecamatan' => old('kecamatan', ''),
            'no_hp' => old('no_hp', ''),
            'anggota_keluarga' => old('anggota_keluarga', ''),
            'penghasilan_bulanan' => old('penghasilan_bulanan', ''),
            'alasan' => old('alasan', ''),
        ]), @js($dokumen), @js($bentrokProgram), @js($namaDok))"
        @submit="sebelumKirim()"
    >
        @csrf

        <div class="mb-6">
            <p class="flex items-baseline justify-between gap-2 text-sm font-semibold" style="color: var(--teks);">
                <span x-text="'Langkah ' + langkah + ' dari 4'">Langkah 1 dari 4</span>
                <span class="font-normal opacity-80" x-text="namaLangkah()">Data diri</span>
            </p>
            <div class="mt-2 h-2.5 overflow-hidden rounded-full" role="progressbar" aria-valuemin="1" aria-valuemax="4" :aria-valuenow="langkah" aria-label="Kemajuan pengisian" style="background-color: var(--garis);">
                <div class="h-full rounded-full" :style="'width: ' + (langkah * 25) + '%'" style="width: 25%; background-color: var(--mengkudu);"></div>
            </div>
            <ol class="sr-only">
                <li>1. Data diri</li>
                <li>2. Pilih program</li>
                <li>3. Unggah berkas</li>
                <li>4. Tinjau dan kirim</li>
            </ol>
        </div>

        {{-- Langkah 1: Data diri --}}
        <fieldset data-langkah="1" :class="{ 'hidden': langkah !== 1 }" class="rounded border p-5 sm:p-6" style="background-color: var(--permukaan); border-color: var(--garis); border-radius: var(--radius);">
            <legend class="font-judul px-2 text-xl font-semibold" style="color: var(--judul);">Langkah 1 — Data diri</legend>
            <div x-show="langkah === 1 && galatLangkah.length" style="display: none;" role="alert" class="mb-4 rounded border-l-4 p-4" style="background-color: var(--st-tolak-latar); color: var(--st-tolak-teks); border-radius: var(--radius);">
                <p class="font-semibold">Ada <span x-text="galatLangkah.length"></span> isian yang belum benar. Periksa yang bertanda merah.</p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-ui.input nama="nama_lengkap" label="Nama lengkap (sesuai KTP)" :wajib="true" x-model="fields.nama_lengkap" autocomplete="name" data-pesan="Nama lengkap wajib diisi." />
                <x-ui.input nama="nik" label="NIK (16 angka)" :wajib="true" inputmode="numeric" pattern="[0-9]{16}" x-model="fields.nik" data-pesan="NIK harus 16 angka." />
                <x-ui.input nama="no_kk" label="Nomor Kartu Keluarga (16 angka)" :wajib="true" inputmode="numeric" pattern="[0-9]{16}" x-model="fields.no_kk" data-pesan="Nomor KK harus 16 angka." />
                <div>
                    <x-ui.input nama="no_hp" label="Nomor HP aktif" type="tel" :wajib="true" inputmode="tel" pattern="(\+62|0)8[0-9]{7,12}" x-model="fields.no_hp" autocomplete="tel" data-pesan="Nomor HP diawali 08 atau +62, 9–15 digit." />
                    <p class="mt-1 text-sm" style="color: var(--teks);">Contoh: 081234567890</p>
                </div>
                <x-ui.input nama="tempat_lahir" label="Tempat lahir (boleh kosong)" x-model="fields.tempat_lahir" />
                <div>
                    <span id="label-lahir" class="mb-1 block text-base font-semibold" style="color: var(--teks);">Tanggal lahir <span aria-hidden="true" style="color: var(--mengkudu);">*</span><span class="sr-only">(wajib diisi)</span></span>
                    <div class="grid grid-cols-3 gap-2" role="group" aria-labelledby="label-lahir">
                        <div>
                            <label for="f-lahir-hari" class="sr-only">Tanggal</label>
                            <select id="f-lahir-hari" name="lahir_hari" required data-pesan="Tanggal lahir wajib dilengkapi." class="min-h-[44px] w-full rounded border-2 bg-white px-2 py-2 text-base" style="border-color: var(--garis); color: var(--arang); border-radius: var(--radius);">
                                <option value="">Tgl</option>
                                @for ($h = 1; $h <= 31; $h++)
                                    <option value="{{ $h }}" @selected((string) old('lahir_hari') === (string) $h)>{{ $h }}</option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label for="f-lahir-bulan" class="sr-only">Bulan</label>
                            <select id="f-lahir-bulan" name="lahir_bulan" required data-pesan="Tanggal lahir wajib dilengkapi." class="min-h-[44px] w-full rounded border-2 bg-white px-2 py-2 text-base" style="border-color: var(--garis); color: var(--arang); border-radius: var(--radius);">
                                <option value="">Bulan</option>
                                @foreach ($bulanNama as $b => $nama)
                                    <option value="{{ $b }}" @selected((string) old('lahir_bulan') === (string) $b)>{{ $nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="f-lahir-tahun" class="sr-only">Tahun</label>
                            <select id="f-lahir-tahun" name="lahir_tahun" required data-pesan="Tanggal lahir wajib dilengkapi." class="min-h-[44px] w-full rounded border-2 bg-white px-2 py-2 text-base" style="border-color: var(--garis); color: var(--arang); border-radius: var(--radius);">
                                <option value="">Tahun</option>
                                @for ($t = $tahunIni - 17; $t >= $tahunIni - 100; $t--)
                                    <option value="{{ $t }}" @selected((string) old('lahir_tahun') === (string) $t)>{{ $t }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    @if ($errors->first('tanggal_lahir'))
                        <p class="mt-1 text-sm font-semibold" style="color: var(--mengkudu);">{{ $errors->first('tanggal_lahir') }}</p>
                    @endif
                </div>
                <x-ui.input nama="desa" label="Desa/Kelurahan" :wajib="true" x-model="fields.desa" autocomplete="address-level3" data-pesan="Desa/kelurahan wajib diisi." />
                <x-ui.input nama="kecamatan" label="Kecamatan" :wajib="true" x-model="fields.kecamatan" autocomplete="address-level2" data-pesan="Kecamatan wajib diisi." />
                <x-ui.input nama="anggota_keluarga" label="Jumlah anggota keluarga" type="number" :wajib="true" min="1" max="30" inputmode="numeric" x-model="fields.anggota_keluarga" data-pesan="Isi 1 sampai 30." />
                <div>
                    <x-ui.input nama="penghasilan_bulanan" label="Penghasilan per bulan — Rp (boleh kosong)" inputmode="numeric" x-model="fields.penghasilan_bulanan" data-pesan="Penghasilan tidak boleh negatif." class="ribuan" />
                </div>
            </div>
            <div class="mt-4 space-y-4">
                <x-ui.input nama="alamat" label="Alamat lengkap (jalan/RT/RW)" :wajib="true" x-model="fields.alamat" autocomplete="street-address" data-pesan="Alamat lengkap wajib diisi." />
                <div>
                    <label for="f-alasan" class="mb-1 block text-base font-semibold" style="color: var(--teks);">Ceritakan kebutuhan Anda (boleh kosong)</label>
                    <textarea id="f-alasan" name="alasan" rows="3" x-model="fields.alasan" class="min-h-[44px] w-full rounded border-2 bg-white px-3 py-2 text-base" style="border-color: var(--garis); color: var(--arang); border-radius: var(--radius);">{{ old('alasan') }}</textarea>
                </div>
            </div>
            <div class="mt-5 flex flex-col gap-2 sm:flex-row sm:justify-end">
                <button type="button" @click="lanjut(2)" class="inline-flex min-h-[44px] w-full justify-center sm:w-auto items-center rounded px-5 py-2.5 text-base font-semibold text-white" style="background-color: var(--mengkudu); border-radius: var(--radius);">Lanjut: pilih program →</button>
            </div>
        </fieldset>

        {{-- Langkah 2: Pilih program --}}
        <fieldset data-langkah="2" :class="{ 'hidden': langkah !== 2 }" class="rounded border p-5 sm:p-6" style="background-color: var(--permukaan); border-color: var(--garis); border-radius: var(--radius);">
            <legend class="font-judul px-2 text-xl font-semibold" style="color: var(--judul);">Langkah 2 — Pilih program</legend>
            <div x-show="langkah === 2 && galatLangkah.length" style="display: none;" role="alert" class="mb-4 rounded border-l-4 p-4" style="background-color: var(--st-tolak-latar); color: var(--st-tolak-teks); border-radius: var(--radius);">
                <p class="font-semibold">Pilih dulu program bantuannya.</p>
            </div>
            <div>
                <label for="f-program_id" class="mb-1 block text-base font-semibold" style="color: var(--teks);">Program bantuan <span aria-hidden="true" style="color: var(--mengkudu);">*</span><span class="sr-only">(wajib dipilih)</span></label>
                <select id="f-program_id" name="program_id" required data-pesan="Pilih dulu program bantuannya." x-model="programDipilih" @change="perbaruiDokumen()" class="min-h-[44px] w-full rounded border-2 bg-white px-3 py-2 text-base" style="border-color: var(--garis); color: var(--arang); border-radius: var(--radius);">
                    <option value="">— Pilih program —</option>
                    @foreach ($programs as $program)
                        <option value="{{ $program->id }}" @selected((string) old('program_id') === (string) $program->id) @disabled(isset($bentrokProgram[$program->id]))>{{ $program->nama }}</option>
                    @endforeach
                </select>
                @if ($errors->first('program_id'))
                    <p class="mt-1 text-sm font-semibold" style="color: var(--mengkudu);">{{ $errors->first('program_id') }}</p>
                @endif
                @if ($bentrokProgram !== [])
                    <div class="mt-2 rounded border-l-4 p-3 text-sm" style="border-color: var(--st-verifikasi-teks); background-color: var(--st-verifikasi-latar); color: var(--st-verifikasi-teks); border-radius: var(--radius);">
                        <p class="font-semibold">Program yang tidak bisa Anda ajukan sekarang:</p>
                        <ul class="mt-1 space-y-1">
                            @foreach ($bentrokProgram as $pid => $alasan)
                                <li class="flex items-start gap-2">
                                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none" aria-hidden="true" class="mt-0.5 shrink-0"><circle cx="8" cy="8" r="6.5" stroke="currentColor" stroke-width="1.5"/><path d="M8 4.5V8l2.5 1.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                                    <span><strong>{{ $programs->firstWhere('id', $pid)?->nama }}</strong> — {{ $alasan }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
            <div class="mt-5 flex flex-col gap-2 sm:flex-row sm:justify-between">
                <button type="button" @click="kembali(1)" class="inline-flex min-h-[44px] w-full justify-center sm:w-auto items-center rounded border-2 px-5 py-2.5 text-base font-semibold" style="border-color: var(--nila); color: var(--nila); border-radius: var(--radius);">← Kembali</button>
                <button type="button" @click="lanjut(3)" class="inline-flex min-h-[44px] w-full justify-center sm:w-auto items-center rounded px-5 py-2.5 text-base font-semibold text-white" style="background-color: var(--mengkudu); border-radius: var(--radius);">Lanjut: unggah berkas →</button>
            </div>
        </fieldset>

        {{-- Langkah 3: Unggah berkas --}}
        <fieldset data-langkah="3" :class="{ 'hidden': langkah !== 3 }" class="rounded border p-5 sm:p-6" style="background-color: var(--permukaan); border-color: var(--garis); border-radius: var(--radius);">
            <legend class="font-judul px-2 text-xl font-semibold" style="color: var(--judul);">Langkah 3 — Unggah berkas</legend>
            <div x-show="langkah === 3 && galatLangkah.length" style="display: none;" role="alert" class="mb-4 rounded border-l-4 p-4" style="background-color: var(--st-tolak-latar); color: var(--st-tolak-teks); border-radius: var(--radius);">
                <p class="font-semibold">Ada berkas wajib yang belum dipilih. Periksa yang bertanda merah.</p>
            </div>
            <p class="mb-4 text-sm" style="color: var(--teks);">Daftar berkas mengikuti program yang Anda pilih. Maksimal {{ pengaturan('berkas.maks_mb', 2) }} MB per berkas. Foto dari HP otomatis dikecilkan (target di bawah 500 KB).</p>
            @if ($errors->any())
                <div class="mb-4 rounded border-l-4 p-4" style="background-color: var(--st-diajukan-latar); color: var(--st-diajukan-teks); border-radius: var(--radius);" role="status">
                    <p class="font-semibold">Berkas perlu dipilih ulang.</p>
                    <p class="text-sm">Berkas tidak disimpan di perangkat — pilihan sebelumnya hilang saat halaman dimuat ulang. Silakan pilih kembali berkas di bawah.</p>
                </div>
            @endif
            <noscript><style>.berkas-input-sr{position: static !important; width: 100% !important; height: auto !important; padding: 0.5rem 0 !important; overflow: visible !important; clip: auto !important; white-space: normal !important;}</style></noscript>
            @foreach ($grupBerkas as $programId => $baris)
                <div data-grup-berkas="{{ $programId }}" :style="programDipilih !== '' && programDipilih !== '{{ $programId }}' ? 'display:none' : ''" class="mb-4">
                    <h3 class="mb-2 text-base font-semibold" style="color: var(--judul);">Berkas untuk program: {{ $programs->firstWhere('id', $programId)?->nama }}</h3>
                    <div class="grid items-stretch gap-4 sm:grid-cols-2">
                        @foreach ($baris as $dok)
                            <x-portal.kartu-berkas
                                mode="unggah"
                                :dokId="(string) $dok->id"
                                :nama="$dok->nama"
                                :wajib="$dok->wajib"
                                :bolehPdf="$dok->jenis_berkas !== \App\Models\SyaratBerkas::JENIS_GAMBAR_SAJA"
                            />
                        @endforeach
                    </div>
                </div>
            @endforeach
            <div class="mt-5 flex flex-col gap-2 sm:flex-row sm:justify-between">
                <button type="button" @click="kembali(2)" class="inline-flex min-h-[44px] w-full justify-center sm:w-auto items-center rounded border-2 px-5 py-2.5 text-base font-semibold" style="border-color: var(--nila); color: var(--nila); border-radius: var(--radius);">← Kembali</button>
                <button type="button" @click="lanjut(4)" class="inline-flex min-h-[44px] w-full justify-center sm:w-auto items-center rounded px-5 py-2.5 text-base font-semibold text-white" style="background-color: var(--mengkudu); border-radius: var(--radius);">Lanjut: tinjau →</button>
            </div>
        </fieldset>

        {{-- Langkah 4: Tinjau dan kirim --}}
        <fieldset data-langkah="4" :class="{ 'hidden': langkah !== 4 }" class="rounded border p-5 sm:p-6" style="background-color: var(--permukaan); border-color: var(--garis); border-radius: var(--radius);">
            <legend class="font-judul px-2 text-xl font-semibold" style="color: var(--judul);">Langkah 4 — Tinjau & kirim</legend>
            <div class="space-y-4">
                <div class="rounded border p-4" style="border-color: var(--garis);">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-semibold" style="color: var(--judul);">Data diri</h3>
                        <button type="button" @click="ke(1)" class="inline-flex min-h-[44px] items-center font-semibold underline underline-offset-4" style="color: var(--mengkudu);">Ubah</button>
                    </div>
                    <dl class="mt-2 grid gap-x-6 gap-y-2 text-[15px] sm:grid-cols-2" style="color: var(--teks);">
                        <div><dt class="font-semibold">Nama</dt><dd x-text="fields.nama_lengkap">{{ old('nama_lengkap') }}</dd></div>
                        <div><dt class="font-semibold">NIK</dt><dd x-text="samarkan(fields.nik)">{{ old('nik') ? \App\Support\NikHelper::samarkan(old('nik')) : '' }}</dd></div>
                        <div><dt class="font-semibold">No. HP</dt><dd x-text="fields.no_hp">{{ old('no_hp') }}</dd></div>
                        <div><dt class="font-semibold">Domisili</dt><dd><span x-text="fields.alamat">{{ old('alamat') }}</span>, <span x-text="fields.desa">{{ old('desa') }}</span>, <span x-text="fields.kecamatan">{{ old('kecamatan') }}</span></dd></div>
                    </dl>
                </div>
                <div class="rounded border p-4" style="border-color: var(--garis);">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-semibold" style="color: var(--judul);">Program</h3>
                        <button type="button" @click="ke(2)" class="inline-flex min-h-[44px] items-center font-semibold underline underline-offset-4" style="color: var(--mengkudu);">Ubah</button>
                    </div>
                    <p class="mt-2 text-[15px]" style="color: var(--teks);" x-text="ringkasanProgram">{{ $programDipilih?->nama }}</p>
                </div>
                <div class="rounded border p-4" style="border-color: var(--garis);">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="font-semibold" style="color: var(--judul);">Berkas yang akan dikirim</h3>
                        <button type="button" @click="ke(3)" class="inline-flex min-h-[44px] items-center font-semibold underline underline-offset-4" style="color: var(--mengkudu);">Ubah</button>
                    </div>
                    @php $idDipilihNoJs = (string) old('program_id', $programDipilih?->id ?? ''); @endphp
                    @foreach ($grupBerkas as $programId => $baris)
                        <div data-grup-baca="{{ $programId }}" :style="programDipilih !== '' && programDipilih !== '{{ $programId }}' ? 'display:none' : ''" class="mt-2 space-y-2 {{ (string) $idDipilihNoJs !== (string) $programId ? 'sembunyi-tanpa-js' : '' }}">
                            <p class="text-sm font-semibold" style="color: var(--teks);">Syarat {{ $programs->firstWhere('id', $programId)?->nama }}:</p>
                            @foreach ($baris as $dok)
                                <x-portal.kartu-berkas
                                    mode="baca"
                                    :dokId="(string) $dok->id"
                                    :nama="$dok->nama"
                                    :wajib="$dok->wajib"
                                />
                            @endforeach
                        </div>
                    @endforeach
                    <div x-show="wajibHilang().length > 0" style="display: none;" class="mt-3 rounded border-l-4 p-3 text-sm" role="alert" style="background-color: var(--st-tolak-latar); color: var(--st-tolak-teks); border-radius: var(--radius);">
                        <p class="font-semibold">Ada berkas wajib yang belum dipilih:</p>
                        <ul class="mt-1 list-disc pl-5">
                            <template x-for="(nama, i) in wajibHilang()" :key="i"><li x-text="nama"></li></template>
                        </ul>
                        <button type="button" @click="ke(3)" class="mt-2 inline-flex min-h-[44px] items-center font-semibold underline underline-offset-4">Lengkapi di langkah 3</button>
                    </div>
                    <noscript>
                        <style>.sembunyi-tanpa-js{display: none !important;}</style>
                        <p class="mt-2 text-sm" style="color: var(--teks);">Berkas akan dikirim sesuai pilihan Anda pada langkah 3. Berkas wajib yang kosong akan ditolak server — periksa kembali sebelum menekan Kirim.</p>
                    </noscript>
                </div>
            </div>
            <div class="mt-4">
                <label for="f-pernyataan" class="flex cursor-pointer items-start gap-2 text-[15px]" style="color: var(--teks);">
                    <input id="f-pernyataan" name="pernyataan" type="checkbox" value="1" required data-pesan="Centang dulu pernyataan kebenaran data." x-model="setuju" class="mt-1 h-5 w-5 shrink-0">
                    <span>Saya menyatakan data dan berkas ini benar. <span aria-hidden="true" style="color: var(--mengkudu);">*</span></span>
                </label>
                @if ($errors->first('pernyataan'))
                    <p class="mt-1 text-sm font-semibold" style="color: var(--mengkudu);">{{ $errors->first('pernyataan') }}</p>
                @endif
            </div>
            <div class="mt-5 flex flex-col gap-2 sm:flex-row sm:justify-between">
                <button type="button" @click="kembali(3)" class="inline-flex min-h-[44px] w-full justify-center sm:w-auto items-center rounded border-2 px-5 py-2.5 text-base font-semibold" style="border-color: var(--nila); color: var(--nila); border-radius: var(--radius);">← Kembali</button>
                <button
                    type="submit"
                    :disabled="!setuju || mengirim || wajibHilang().length > 0"
                    class="inline-flex min-h-[44px] w-full items-center justify-center rounded px-5 py-2.5 text-base font-semibold text-white disabled:opacity-60 sm:w-auto"
                    style="background-color: var(--mengkudu); border-radius: var(--radius);"
                ><span x-text="mengirim ? 'Mengirim…' : 'Kirim pengajuan'">Kirim pengajuan</span></button>
            </div>
        </fieldset>

        <x-portal.kartu-berkas mode="modal" />
    </form>
@endsection
