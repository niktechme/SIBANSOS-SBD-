{{-- Halaman uji Design System "TENUN DIGITAL" (versi publik, terang). Sengaja tanpa JS: seluruh isi dirender server. --}}
@extends('layouts.publik')

@section('title', 'Uji Desain — SIBANSOS SBD')

@section('konten')
    <h1 class="font-judul text-3xl font-semibold" style="color: var(--judul);">Uji Desain Tenun Digital</h1>
    <p class="mt-2 max-w-2xl" style="color: var(--teks);">Halaman ini menampilkan seluruh token, komponen, dan motif dalam satu tempat. Halaman ini tetap terbaca penuh walau JavaScript dimatikan. Lihat juga <a href="/design/panel" class="font-semibold underline underline-offset-4" style="color: var(--mengkudu);">uji komponen panel (terang + gelap)</a>.</p>

    <x-ui.pembatas-motif class="my-8" />

    <section aria-labelledby="tok-warna">
        <h2 id="tok-warna" class="font-judul text-2xl font-semibold" style="color: var(--judul);">1. Token warna</h2>
        <div class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-3">
            @foreach ([
                ['Nila — utama/judul', 'var(--nila)', '#f6efe3'],
                ['Mengkudu — aksi utama', 'var(--mengkudu)', '#ffffff'],
                ['Kapas — latar', 'var(--kapas)', '#1e1a17'],
                ['Emas lontar — highlight', 'var(--emas-lontar)', '#1e1a17'],
                ['Hijau sirih — disetujui', 'var(--hijau-sirih)', '#ffffff'],
                ['Arang — teks isi', 'var(--arang)', '#f6efe3'],
            ] as [$nama, $latar, $teks])
                <div class="rounded border p-4" style="background-color: {{ $latar }}; color: {{ $teks }}; border-color: var(--garis); border-radius: var(--radius);">
                    <p class="font-semibold">{{ $nama }}</p>
                    <p class="text-sm opacity-80">{{ $latar }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <x-ui.pembatas-motif class="my-8" nama="zigzag" />

    <section aria-labelledby="tok-status">
        <h2 id="tok-status" class="font-judul text-2xl font-semibold" style="color: var(--judul);">2. Token status (warna + ikon + label)</h2>
        <div class="mt-4 flex flex-wrap gap-3">
            <x-ui.badge-status status="diajukan" />
            <x-ui.badge-status status="perlu_perbaikan" />
            <x-ui.badge-status status="dalam_verifikasi" />
            <x-ui.badge-status status="disetujui" />
            <x-ui.badge-status status="ditolak" />
        </div>
    </section>

    <x-ui.pembatas-motif class="my-8" nama="garis-bertingkat" />

    <section aria-labelledby="tok-tipo">
        <h2 id="tok-tipo" class="font-judul text-2xl font-semibold" style="color: var(--judul);">3. Tipografi</h2>
        <p class="font-judul mt-4 text-2xl font-semibold" style="color: var(--judul);">Judul memakai Fraunces 600 — transparansi bantuan sosial.</p>
        <p class="mt-2" style="color: var(--teks);">Isi memakai Plus Jakarta Sans 400/600, minimal 16px dengan tinggi baris 1,6. Bahasa Indonesia sehari-hari yang jelas, tanpa istilah birokrasi berlebihan.</p>
    </section>

    <x-ui.pembatas-motif class="my-8" />

    <section aria-labelledby="tok-komp">
        <h2 id="tok-komp" class="font-judul text-2xl font-semibold" style="color: var(--judul);">4. Komponen dasar</h2>
        <div class="mt-4 flex flex-wrap gap-3">
            <x-ui.button href="/login">Tombol utama</x-ui.button>
            <x-ui.button varian="kedua" href="/cek-status">Tombol kedua</x-ui.button>
            <x-ui.button varian="hantu" href="/">Tombol hantu</x-ui.button>
        </div>
        <div class="mt-4 grid gap-4 md:grid-cols-2">
            <x-ui.card judul="Contoh kartu program">
                <p>Kartu memakai strip motif tipis di kepala, sudut 8px, dan garis tegas.</p>
                <p class="mt-2"><x-ui.badge-status status="dalam_verifikasi" /></p>
            </x-ui.card>
            <x-ui.card judul="Contoh formulir">
                <div class="space-y-4">
                    <x-ui.input nama="contoh_nama" label="Nama lengkap" :wajib="true" />
                    <x-ui.button type="button">Kirim contoh</x-ui.button>
                </div>
            </x-ui.card>
        </div>
        <div class="mt-4">
            <x-ui.alert jenis="sukses" pesan="Contoh pesan sukses: pengajuan Anda sudah kami terima." />
            <x-ui.alert jenis="galat" pesan="Contoh pesan galat: ukuran berkas terlalu besar, maksimal 2 MB." />
        </div>
    </section>

    <x-ui.pembatas-motif class="my-8" nama="zigzag" />

    <section aria-labelledby="tok-motif">
        <h2 id="tok-motif" class="font-judul text-2xl font-semibold" style="color: var(--judul);">5. Motif tenun (abstrak, tiap berkas &lt; 2 KB)</h2>
        <div class="mt-4 grid gap-4 md:grid-cols-3" style="color: var(--mengkudu);">
            <figure class="rounded border p-4" style="border-color: var(--garis); background-color: var(--permukaan);">
                @include('components.ui.motif', ['nama' => 'belah-ketupat'])
                <figcaption class="mt-2 text-sm" style="color: var(--teks);">belah-ketupat.svg — 578 B</figcaption>
            </figure>
            <figure class="rounded border p-4" style="border-color: var(--garis); background-color: var(--permukaan);">
                @include('components.ui.motif', ['nama' => 'zigzag'])
                <figcaption class="mt-2 text-sm" style="color: var(--teks);">zigzag.svg — 261 B</figcaption>
            </figure>
            <figure class="rounded border p-4" style="border-color: var(--garis); background-color: var(--permukaan);">
                @include('components.ui.motif', ['nama' => 'garis-bertingkat'])
                <figcaption class="mt-2 text-sm" style="color: var(--teks);">garis-bertingkat.svg — 279 B</figcaption>
            </figure>
        </div>
        <p class="mt-3 text-sm" style="color: var(--teks);">Aturan: motif abstrak dan hormat (bukan motif sakral/klan), opasitas ≤ 8% bila di belakang teks, tanpa animasi bila pengguna memilih pengurangan gerak.</p>
    </section>

    <x-ui.pembatas-motif class="my-8" />

    <section aria-labelledby="tok-kontras">
        <h2 id="tok-kontras" class="font-judul text-2xl font-semibold" style="color: var(--judul);">6. Tabel rasio kontras (WCAG AA)</h2>
        <p class="mt-2 text-sm" style="color: var(--teks);">Dihitung dengan <code>scripts/cek-kontras.mjs</code>. Syarat: teks biasa ≥ 4,5:1, teks besar/ikon ≥ 3:1.</p>
        <div class="mt-4 overflow-x-auto rounded border" style="border-color: var(--garis);">
            <table class="w-full min-w-[560px] border-collapse bg-white text-left text-sm" style="color: var(--arang);">
                <thead>
                    <tr style="background-color: var(--nila); color: #fff;">
                        <th scope="col" class="px-4 py-3">Pasangan</th>
                        <th scope="col" class="px-4 py-3">Rasio</th>
                        <th scope="col" class="px-4 py-3">Hasil</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ([
                        ['Nila di Kapas (judul/latar)', '12,47:1', 'Lulus'],
                        ['Arang di Kapas (teks isi)', '15,12:1', 'Lulus'],
                        ['Putih di Mengkudu (tombol utama)', '6,57:1', 'Lulus'],
                        ['Mengkudu di Kapas (tautan)', '5,75:1', 'Lulus'],
                        ['Badge Diajukan', '11,60:1', 'Lulus'],
                        ['Badge Perlu Perbaikan', '6,89:1', 'Lulus'],
                        ['Badge Dalam Verifikasi', '5,78:1', 'Lulus'],
                        ['Badge Disetujui', '6,13:1', 'Lulus'],
                        ['Badge Ditolak', '7,51:1', 'Lulus'],
                        ['Emas sebagai TEKS di Kapas', '2,62:1', 'Gagal — dilarang'],
                    ] as [$pasangan, $rasio, $hasil])
                        <tr class="border-t" style="border-color: var(--garis);">
                            <td class="px-4 py-2">{{ $pasangan }}</td>
                            <td class="px-4 py-2 font-semibold">{{ $rasio }}</td>
                            <td class="px-4 py-2">{{ $hasil }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
