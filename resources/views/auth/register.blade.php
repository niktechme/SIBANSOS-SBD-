{{-- Pendaftaran akun Masyarakat SIBANSOS SBD — bertema Tenun Digital. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Daftar akun Masyarakat SIBANSOS SBD — Sistem Informasi Bantuan Sosial Kabupaten Sumba Barat Daya.">
    <title>Daftar — SIBANSOS SBD</title>
    <link rel="preload" href="/fonts/plus-jakarta-sans-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen" style="background-color: var(--nila);">
    <main class="mx-auto flex min-h-screen w-full max-w-5xl flex-col items-center justify-center px-4 py-10 lg:flex-row lg:gap-10">
        <div class="w-full max-w-md text-center lg:text-left">
            <h1>
                <x-ui.logo varian="terang" ukuran="lg" />
            </h1>
            <p class="mt-4 text-base" style="color: #f6efe3;">Buat akun untuk mengajukan bantuan sosial dan memantau statusnya dari rumah.</p>
            <div aria-hidden="true" class="mx-auto mt-6 max-w-xs lg:mx-0" style="color: var(--emas-lontar);">
                @include('components.ui.motif', ['nama' => 'belah-ketupat'])
            </div>
        </div>

        <section class="mt-8 w-full max-w-md overflow-hidden rounded-lg border lg:mt-0" style="background-color: var(--permukaan); border-color: var(--garis); border-radius: var(--radius);" aria-labelledby="judul-daftar">
            <div aria-hidden="true" class="px-4 pt-2" style="color: var(--emas-lontar);">
                @include('components.ui.motif', ['nama' => 'garis-bertingkat'])
            </div>
            <div class="p-6 sm:p-8">
                <h2 id="judul-daftar" class="font-judul text-2xl font-semibold" style="color: var(--judul);">Daftar akun</h2>
                <p class="mt-1 text-sm" style="color: var(--teks);">Sudah punya akun? <a href="/login" class="font-semibold underline underline-offset-4" style="color: var(--mengkudu);">Masuk di sini</a>.</p>
                <form method="POST" action="/register" class="mt-6 space-y-4">
                    @csrf
                    <x-ui.input nama="name" label="Nama lengkap" :wajib="true" autocomplete="name" />
                    <x-ui.input nama="email" label="Alamat email" type="email" :wajib="true" autocomplete="username" />
                    <x-ui.input nama="password" label="Kata sandi (minimal 8 karakter)" type="password" :wajib="true" autocomplete="new-password" />
                    <x-ui.input nama="password_confirmation" label="Ulangi kata sandi" type="password" :wajib="true" autocomplete="new-password" />
                    <x-ui.button class="w-full">Daftar</x-ui.button>
                </form>
                <p class="mt-4 text-center text-sm" style="color: var(--teks);">
                    <a href="/" class="underline underline-offset-4" style="color: var(--mengkudu);">Kembali ke beranda</a>
                </p>
            </div>
        </section>
    </main>
</body>
</html>
