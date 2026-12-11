{{-- Beranda portal: ringkasan, program dibuka, cek status di layar pertama. --}}
@extends('layouts.publik')

@section('title', 'Beranda — '.pengaturan('app.nama', 'SIBANSOS SBD'))

@section('konten')
    <section aria-labelledby="judul-hero" class="relative overflow-hidden rounded-lg border p-5 sm:p-10" style="background-color: var(--nila); border-radius: var(--radius);">
        <div aria-hidden="true" class="motif-latar pointer-events-none absolute inset-y-0 right-0 hidden w-1/3 items-center justify-center sm:flex" style="color: var(--emas-lontar);">
            {!! file_get_contents(resource_path('svg/motif/garis-abstrak.svg')) !!}
        </div>
        <div class="relative">
            <p class="inline-flex items-center rounded-full px-3 py-1 text-sm font-semibold" style="background-color: var(--emas-lontar); color: var(--arang);">Transparan · Akuntabel · Terpantau</p>
            <h1 id="judul-hero" class="font-judul mt-3 text-3xl leading-tight font-semibold sm:text-4xl" style="color: #f6efe3;">Bantuan sosial yang bisa Anda pantau sendiri.</h1>
            <p class="mt-2 max-w-2xl" style="color: #f6efe3;">Ajukan bantuan, unggah berkas dari HP, dan lacak statusnya sampai tuntas — tanpa harus bolak-balik ke kantor Dinas Sosial.</p>
            <div class="mt-5 flex flex-wrap gap-2">
                <x-ui.button href="/pengajuan/buat">Ajukan bantuan</x-ui.button>
                <a href="/program" class="inline-flex min-h-[44px] items-center justify-center rounded border-2 px-5 py-2.5 text-base font-semibold whitespace-nowrap" style="border-color: #f6efe3; color: #f6efe3;">Lihat program</a>
            </div>
        </div>
    </section>

    <section aria-labelledby="judul-cek" class="mt-6">
        <x-ui.card judul="Cek status pengajuan">
            <form id="cek-status" method="POST" action="/cek-status" class="grid gap-3 sm:grid-cols-[1fr_12rem_auto] sm:items-end">
                @csrf
                <x-ui.input nama="nomor" label="Nomor pengajuan" :wajib="true" nilai="{{ old('nomor') }}" autocapitalize="characters" />
                <x-ui.input nama="nik_akhir" label="4 digit terakhir NIK" :wajib="true" inputmode="numeric" maxlength="4" nilai="{{ old('nik_akhir') }}" />
                <x-ui.button>Lacak</x-ui.button>
            </form>
            <p class="mt-2 text-sm" style="color: var(--teks);">Contoh nomor: BS-2026-PKH-00001. Hanya butuh 4 angka terakhir NIK, bukan NIK penuh.</p>
        </x-ui.card>
    </section>

    <section aria-labelledby="judul-angka" class="mt-8">
        <h2 id="judul-angka" class="font-judul text-2xl font-semibold" style="color: var(--judul);">Pelayanan dalam angka</h2>
        <dl class="mt-4 grid grid-cols-3 gap-4 text-center">
            <div class="rounded border p-4" style="border-color: var(--garis); background-color: var(--permukaan);">
                <dt class="text-sm" style="color: var(--teks);">Program dibuka</dt><dd class="font-judul angka text-2xl font-semibold" style="color: var(--judul);">{{ $jumlahProgram }}</dd>
            </div>
            <div class="rounded border p-4" style="border-color: var(--garis); background-color: var(--permukaan);">
                <dt class="text-sm" style="color: var(--teks);">Pengajuan masuk</dt><dd class="font-judul angka text-2xl font-semibold" style="color: var(--judul);">{{ $jumlahPengajuan }}</dd>
            </div>
            <div class="rounded border p-4" style="border-color: var(--garis); background-color: var(--permukaan);">
                <dt class="text-sm" style="color: var(--teks);">Penerima</dt><dd class="font-judul angka text-2xl font-semibold" style="color: var(--judul);">{{ $jumlahPenerima }}</dd>
            </div>
        </dl>
    </section>

    <x-ui.pembatas-motif class="my-8" />

    <section aria-labelledby="judul-program">
        <div class="mb-4 flex flex-wrap items-end justify-between gap-2">
            <h2 id="judul-program" class="font-judul text-2xl font-semibold" style="color: var(--judul);">Program yang sedang dibuka</h2>
            <a href="/program" class="font-semibold underline underline-offset-4" style="color: var(--mengkudu);">Semua program →</a>
        </div>
        <div class="grid gap-4 md:grid-cols-3">
            @forelse ($programs as $program)
                <x-ui.card judul="{{ $program->nama }}" class="flex h-full flex-col">
                    <p class="line-clamp-3 text-[15px]" style="color: var(--teks);">{{ \Illuminate\Support\Str::words($program->deskripsi, 22) }}</p>
                    <p class="mt-auto pt-3"><x-ui.button varian="kedua" href="/program/{{ $program->kode }}">Syarat & cara daftar</x-ui.button></p>
                </x-ui.card>
            @empty
                <p style="color: var(--teks);">Belum ada program yang dibuka saat ini.</p>
            @endforelse
        </div>
    </section>

    <x-ui.pembatas-motif class="my-8" nama="zigzag" />

    <section aria-labelledby="judul-informasi">
        <div class="mb-4 flex flex-wrap items-end justify-between gap-2">
            <h2 id="judul-informasi" class="font-judul text-2xl font-semibold" style="color: var(--judul);">Informasi terbaru</h2>
            <a href="/informasi" class="font-semibold underline underline-offset-4" style="color: var(--mengkudu);">Semua informasi →</a>
        </div>
        <div class="grid gap-4 md:grid-cols-3">
            @forelse ($informasis as $info)
                <x-ui.card judul="{{ $info->judul }}" class="flex h-full flex-col">
                    <p class="text-sm" style="color: var(--teks);">{{ \App\Models\InformasiPelayanan::labelJenis($info->jenis) }} · {{ \App\Support\Tanggal::tgl($info->tanggal_tayang) }}</p>
                    <p class="mt-2 line-clamp-3 text-[15px]" style="color: var(--teks);">{{ \Illuminate\Support\Str::words($info->isi, 20) }}</p>
                    <p class="mt-auto pt-3"><x-ui.button varian="kedua" href="/informasi/{{ $info->slug }}">Baca selengkapnya</x-ui.button></p>
                </x-ui.card>
            @empty
                <p style="color: var(--teks);">Belum ada informasi terbaru.</p>
            @endforelse
        </div>
    </section>

    <x-ui.pembatas-motif class="my-8" />

    <section aria-labelledby="judul-layanan">
        <h2 id="judul-layanan" class="font-judul text-2xl font-semibold" style="color: var(--judul);">Tiga langkah mudah</h2>
        <div class="mt-4 grid gap-4 md:grid-cols-3">
            @foreach ([['1', 'Isi formulir', 'Data diri, pilih program, dan unggah foto berkas dari HP.'], ['2', 'Dapatkan nomor', 'Nomor pengajuan otomatis tersimpan. Bagikan via WhatsApp bila perlu.'], ['3', 'Pantau status', 'Lacak linimasa verifikasi kapan saja dengan nomor + 4 digit NIK.']] as [$angka, $judul, $isi])
                <x-ui.card>
                    <p class="font-judul angka text-3xl font-semibold" style="color: var(--mengkudu);">{{ $angka }}</p>
                    <h3 class="mt-1 text-lg font-semibold" style="color: var(--judul);">{{ $judul }}</h3>
                    <p class="mt-1 text-[15px]" style="color: var(--teks);">{{ $isi }}</p>
                </x-ui.card>
            @endforeach
        </div>
    </section>
@endsection
