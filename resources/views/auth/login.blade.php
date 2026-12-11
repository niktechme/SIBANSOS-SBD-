{{-- Halaman masuk SIBANSOS SBD — bertema Tenun Digital. Logika autentikasi multi-peran menyusul di Fase 3. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Masuk ke SIBANSOS SBD — Sistem Informasi Bantuan Sosial Kabupaten Sumba Barat Daya.">
    <title>Masuk — {{ pengaturan('app.nama', 'SIBANSOS SBD') }}</title>
    <link rel="preload" href="/fonts/plus-jakarta-sans-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen" style="background-color: var(--nila);">
    <main class="mx-auto flex min-h-screen w-full max-w-5xl flex-col items-center justify-center px-4 py-10 lg:flex-row lg:gap-10">
        <div class="w-full max-w-md text-center lg:text-left">
            <h1>
                <x-ui.logo varian="terang" ukuran="lg" />
            </h1>
            <p class="mt-4 text-base" style="color: #f6efe3;">Sistem Informasi Bantuan Sosial — transparan, akuntabel, dan mudah dipantau.</p>
            <div aria-hidden="true" class="mx-auto mt-6 max-w-xs lg:mx-0" style="color: var(--emas-lontar);">
                @include('components.ui.motif', ['nama' => 'belah-ketupat'])
            </div>
        </div>

        <section class="mt-8 w-full max-w-md overflow-hidden rounded-lg border lg:mt-0" style="background-color: var(--permukaan); border-color: var(--garis); border-radius: var(--radius);" aria-labelledby="judul-masuk">
            <div aria-hidden="true" class="relative">
                <div class="px-4 pt-2" style="color: var(--emas-lontar);">
                    @include('components.ui.motif', ['nama' => 'garis-bertingkat'])
                </div>
            </div>
            <div class="relative p-6 sm:p-8">
                {{-- Motif latar di belakang teks: opasitas 8%, teks tetap lolos AA. --}}
                <div aria-hidden="true" class="motif-latar pointer-events-none absolute inset-0 flex items-center justify-center" style="color: var(--mengkudu);">
                    <span class="block w-3/4">@include('components.ui.motif', ['nama' => 'belah-ketupat'])</span>
                </div>
                <div class="relative">
                    <h2 id="judul-masuk" class="font-judul text-2xl font-semibold" style="color: var(--judul);">Masuk</h2>
                    <p class="mt-1 text-sm" style="color: var(--teks);">Gunakan akun Anda untuk melanjutkan.@if (pengaturan('registrasi.buka', true)) Belum punya akun? <a href="/register" class="font-semibold underline underline-offset-4" style="color: var(--mengkudu);">Daftar sebagai Masyarakat</a>.@endif</p>
                    <form method="POST" action="/login" class="mt-6 space-y-4">
                        @csrf
                        <x-ui.input nama="email" label="Alamat email" type="email" :wajib="true" autocomplete="username" />
                        <div x-data="{ tampil: false }">
                            <label for="f-password" class="mb-1 block text-base font-semibold" style="color: var(--teks);">
                                Kata sandi
                                <span aria-hidden="true" style="color: var(--mengkudu);">*</span><span class="sr-only">(wajib diisi)</span>
                            </label>
                            <div class="relative">
                                <input
                                    id="f-password"
                                    name="password"
                                    type="password"
                                    :type="tampil ? 'text' : 'password'"
                                    required
                                    autocomplete="current-password"
                                    @if ($errors->first('password')) aria-invalid="true" aria-describedby="f-password-galat" @endif
                                    class="min-h-[44px] w-full rounded border-2 bg-white px-3 py-2 pr-28 text-base"
                                    style="border-color: {{ $errors->first('password') ? 'var(--mengkudu)' : 'var(--garis)' }}; color: var(--arang); border-radius: var(--radius);"
                                >
                                {{-- Tombol intip disembunyikan tanpa JS (tetap field sandi biasa yang aman). --}}
                                <button
                                    type="button"
                                    style="display: none;"
                                    x-show="true"
                                    @click="tampil = !tampil"
                                    :aria-pressed="tampil ? 'true' : 'false'"
                                    :aria-label="tampil ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                    class="absolute inset-y-1 right-1 inline-flex min-h-[36px] min-w-[44px] items-center gap-1.5 rounded px-3 text-sm font-semibold underline underline-offset-4"
                                    style="color: var(--mengkudu);"
                                >
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/></svg>
                                    <span x-text="tampil ? 'Sembunyi' : 'Lihat'"></span>
                                </button>
                            </div>
                            @if ($errors->first('password'))
                                <p id="f-password-galat" class="mt-1 text-sm font-semibold" style="color: var(--mengkudu);">{{ $errors->first('password') }}</p>
                            @endif
                        </div>
                        <x-ui.button class="w-full">Masuk</x-ui.button>
                    </form>
                    <p class="mt-4 text-center text-sm" style="color: var(--teks);">
                        <a href="/" class="underline underline-offset-4" style="color: var(--mengkudu);">Kembali ke beranda</a>
                    </p>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
