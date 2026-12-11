{{-- Halaman uji panel: terang dan gelap BERDAMPINGAN, kelima badge di kedua mode. Dirender server (terbaca tanpa JS). --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Uji komponen panel SIBANSOS SBD — mode terang dan gelap.">
    <title>Uji Panel — SIBANSOS SBD</title>
    <link rel="preload" href="/fonts/plus-jakarta-sans-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body style="background-color: var(--kapas); color: var(--arang);">
    <div class="mx-auto max-w-7xl px-4 py-8">
        <p><a href="/design" class="font-semibold underline underline-offset-4" style="color: var(--mengkudu);">← Kembali ke uji desain publik</a></p>
        <h1 class="font-judul mt-2 text-3xl font-semibold" style="color: var(--nila);">Uji Komponen Panel</h1>
        <p class="mt-2 max-w-3xl">Stat, tab, toolbar, tabel (cari/sortir/paginasi via query string), badge status, dropdown aksi, field, modal, dan empty state — masing-masing dirender dalam <strong>mode terang</strong> dan <strong>mode gelap</strong>. Keputusan desain: kolom input tetap putih di kedua mode agar teks arang selalu lolos kontras.</p>

        <div class="mt-6 grid gap-6 xl:grid-cols-2">
            <section aria-labelledby="demo-terang" class="min-w-0 rounded-lg border p-4 sm:p-6" style="background-color: var(--kapas); border-color: var(--garis);">
                <h2 id="demo-terang" class="font-judul mb-4 text-2xl font-semibold" style="color: var(--nila);">Mode terang</h2>
                @include('design._demo-panel', ['mode' => 'terang'])
            </section>
            <section aria-labelledby="demo-gelap" class="dark min-w-0 rounded-lg border p-4 sm:p-6" style="background-color: #0f1624; border-color: #2a3858;">
                <h2 id="demo-gelap" class="font-judul mb-4 text-2xl font-semibold" style="color: #f6efe3;">Mode gelap</h2>
                @include('design._demo-panel', ['mode' => 'gelap'])
            </section>
        </div>
    </div>
</body>
</html>
