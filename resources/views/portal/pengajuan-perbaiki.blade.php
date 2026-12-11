{{-- Form perbaikan pengajuan (pemilik, status perlu_perbaikan). --}}
@extends('layouts.publik')

@section('title', 'Perbaiki '.$pengajuan->nomor.' — '.pengaturan('app.nama', 'SIBANSOS SBD'))

@section('konten')
    <p><a href="/pengajuan-saya/{{ $pengajuan->id }}" class="font-semibold underline underline-offset-4" style="color: var(--mengkudu);">← Kembali ke detail</a></p>
    <div class="mt-2 flex flex-wrap items-center gap-3">
        <h1 class="font-judul text-2xl font-semibold sm:text-3xl" style="color: var(--judul);">Perbaiki {{ $pengajuan->nomor }}</h1>
        <x-ui.badge-status :status="$pengajuan->status->value" />
    </div>

    @if ($catatanPetugas)
        <div class="mt-4 rounded border-l-4 p-4" style="background-color: var(--st-perbaikan-latar); color: var(--st-perbaikan-teks); border-radius: var(--radius);" role="note" aria-label="Catatan petugas">
            <p class="font-semibold">Catatan petugas — mohon dilengkapi:</p>
            <p class="mt-1 text-[15px]">{{ $catatanPetugas }}</p>
        </div>
    @endif

    @if (session('galat'))
        <div class="mt-4 rounded border-l-4 p-4" style="background-color: var(--st-tolak-latar); color: var(--st-tolak-teks); border-radius: var(--radius);" role="alert">
            <p class="font-semibold">{{ session('galat') }}</p>
        </div>
    @endif

    <form
        method="POST"
        action="/pengajuan-saya/{{ $pengajuan->id }}/perbaiki"
        enctype="multipart/form-data"
        class="mt-6"
        x-data="perbaikanPengajuan(@js($namaDok), '{{ pengaturan('berkas.maks_mb', 2) }}')"
        @submit="sebelumKirim()"
    >
        @csrf
        @method('PUT')

        <x-ui.card judul="Data diri">
            <div class="grid gap-4 sm:grid-cols-2">
                <x-ui.input nama="nama_lengkap" label="Nama lengkap (sesuai KTP)" :wajib="true" :nilai="$pengajuan->nama_lengkap" autocomplete="name" />
                <x-ui.input nama="no_hp" label="Nomor HP aktif" type="tel" :wajib="true" inputmode="tel" :nilai="$pengajuan->no_hp" autocomplete="tel" />
                <x-ui.input nama="desa" label="Desa/Kelurahan" :wajib="true" :nilai="$pengajuan->desa" />
                <x-ui.input nama="kecamatan" label="Kecamatan" :wajib="true" :nilai="$pengajuan->kecamatan" />
                <x-ui.input nama="anggota_keluarga" label="Jumlah anggota keluarga" type="number" :wajib="true" min="1" max="30" inputmode="numeric" :nilai="$pengajuan->anggota_keluarga" />
                <x-ui.input nama="penghasilan_bulanan" label="Penghasilan per bulan — Rp (boleh kosong)" inputmode="numeric" :nilai="$pengajuan->penghasilan_bulanan" />
            </div>
            <div class="mt-4 space-y-4">
                <x-ui.input nama="alamat" label="Alamat lengkap (jalan/RT/RW)" :wajib="true" :nilai="$pengajuan->alamat" />
                <div>
                    <label for="f-alasan" class="mb-1 block text-base font-semibold" style="color: var(--teks);">Ceritakan kebutuhan Anda (boleh kosong)</label>
                    <textarea id="f-alasan" name="alasan" rows="3" class="min-h-[44px] w-full rounded border-2 bg-white px-3 py-2 text-base" style="border-color: var(--garis); color: var(--arang); border-radius: var(--radius);">{{ old('alasan', $pengajuan->alasan) }}</textarea>
                </div>
            </div>
            <p class="mt-3 text-sm" style="color: var(--teks);">Program, NIK, dan nomor pengajuan tidak dapat diubah di sini.</p>
        </x-ui.card>

        <x-ui.card judul="Berkas" class="mt-4">
            <p class="mb-3 text-sm" style="color: var(--teks);">Berkas di bawah ini tetap berlaku bila tidak diganti. Unggah ulang hanya kolom yang diminta petugas. Maksimal {{ pengaturan('berkas.maks_mb', 2) }} MB per berkas.</p>
            <ul class="mb-4 space-y-1 text-sm" style="color: var(--teks);">
                @forelse ($pengajuan->berkasAktif as $lama)
                    <li>{{ $lama->jenis }} — <span class="font-semibold">{{ $lama->nama_file }}</span> (tetap berlaku)</li>
                @empty
                    <li>Belum ada berkas tersimpan.</li>
                @endforelse
            </ul>
            <div class="grid items-stretch gap-4 sm:grid-cols-2">
                @foreach ($pengajuan->program->syaratBerkas as $dok)
                    <x-portal.kartu-berkas
                        mode="unggah"
                        :dokId="(string) $dok->id"
                        :nama="$dok->nama"
                        :wajib="$dok->wajib"
                        :bolehPdf="$dok->jenis_berkas !== \App\Models\SyaratBerkas::JENIS_GAMBAR_SAJA"
                    />
                @endforeach
            </div>
            <noscript><style>.berkas-input-sr{position: static !important; width: 100% !important; height: auto !important; padding: 0.5rem 0 !important; overflow: visible !important; clip: auto !important; white-space: normal !important;}</style></noscript>
        </x-ui.card>

        <div class="mt-5 flex flex-col gap-2 sm:flex-row sm:justify-between">
            <x-ui.button varian="kedua" href="/pengajuan-saya/{{ $pengajuan->id }}" class="w-full justify-center sm:w-auto">Batal</x-ui.button>
            <button
                type="submit"
                :disabled="!kotor || mengirim"
                class="inline-flex min-h-[44px] w-full items-center justify-center rounded px-5 py-2.5 text-base font-semibold text-white disabled:opacity-60 sm:w-auto"
                style="background-color: var(--mengkudu); border-radius: var(--radius);"
            ><span x-text="mengirim ? 'Mengirim…' : 'Kirim perbaikan'">Kirim perbaikan</span></button>
        </div>

        <x-portal.kartu-berkas mode="modal" />
    </form>
@endsection
