{{-- Pendaftaran ditutup sementara oleh Administrator. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Pendaftaran {{ pengaturan('app.nama', 'SIBANSOS SBD') }} sedang ditutup sementara.">
    <title>Pendaftaran Ditutup — {{ pengaturan('app.nama', 'SIBANSOS SBD') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen" style="background-color: var(--nila);">
    <main class="mx-auto flex min-h-screen w-full max-w-5xl flex-col items-center justify-center px-4 py-10">
        <section class="w-full max-w-md rounded-lg border p-6 sm:p-8" style="background-color: var(--permukaan); border-color: var(--garis); border-radius: var(--radius);" aria-labelledby="judul-tutup">
            <h1 class="text-center"><x-ui.logo varian="gelap" ukuran="md" /></h1>
            <h2 id="judul-tutup" class="font-judul mt-4 text-2xl font-semibold" style="color: var(--judul);">Pendaftaran sedang ditutup</h2>
            <p class="mt-2 text-[15px]" style="color: var(--teks);">Maaf, pendaftaran akun baru sedang ditutup sementara oleh {{ pengaturan('instansi.nama', 'Dinas Sosial') }}. Silakan masuk bila sudah punya akun, atau hubungi kami untuk bantuan.</p>
            @if (\App\Support\Pengaturan::wa())
                <p class="mt-3"><a href="{{ \App\Support\Pengaturan::wa() }}" target="_blank" rel="noopener" class="font-semibold underline underline-offset-4" style="color: var(--mengkudu);">Hubungi via WhatsApp</a></p>
            @endif
            <div class="mt-5 flex flex-wrap gap-2">
                <x-ui.button href="/login">Masuk</x-ui.button>
                <x-ui.button varian="kedua" href="/">Kembali ke beranda</x-ui.button>
            </div>
        </section>
    </main>
</body>
</html>
