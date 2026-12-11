{{-- Meja kerja verifikator: antrean + SLA, ringkasan status, tren bulanan (SVG). --}}
@extends('layouts.panel')

@section('title', 'Dashboard')
@section('menu-aktif', 'dashboard')
@section('breadcrumb')
    <x-panel.breadcrumb :items="[['label' => 'Dashboard']]" />
@endsection

@section('konten')
    <h1 class="font-judul text-2xl font-semibold sm:text-3xl" style="color: var(--judul);">Meja kerja verifikator</h1>
    <p class="mt-1" style="color: var(--teks);">Pengajuan yang perlu ditindak ada paling atas. Batas SLA {{ \App\Support\AmbangSla::HARI }} hari.</p>

    <div class="mt-6 grid grid-cols-2 items-start gap-3 sm:gap-4 xl:grid-cols-5">
        @foreach (\App\Enums\StatusPengajuan::cases() as $status)
            <x-panel.stat :label="$status->label()" :nilai="$ringkasan[$status->value] ?? 0" href="/panel/pengajuan?status={{ $status->value }}" />
        @endforeach
    </div>

    <div class="mt-4 grid items-start gap-4 lg:grid-cols-5">
        <x-ui.card judul="Antrean perlu ditindak" class="lg:col-span-3">
            @if ($antrean->isEmpty())
                <x-panel.empty judul="Antrean kosong" deskripsi="Semua pengajuan sudah ditindak. Kerja bagus." />
            @else
                <ul class="space-y-3">
                    @foreach ($antrean as $item)
                        <li class="rounded border p-3" style="border-color: var(--garis); background-color: var(--latar);">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <a href="/panel/pengajuan/{{ $item->id }}" class="angka inline-flex min-h-[44px] items-center font-semibold underline underline-offset-4" style="color: var(--mengkudu);">{{ $item->nomor }}</a>
                                <span class="flex flex-wrap items-center gap-1.5">
                                    <x-ui.badge-status :status="$item->status->value" />
                                    @if ($item->created_at->lt($batasSla))
                                        <span class="inline-flex min-h-[32px] items-center rounded-full px-3 py-1 text-sm font-semibold whitespace-nowrap" style="background-color: var(--st-tolak-latar); color: var(--st-tolak-teks);">Melewati SLA</span>
                                    @endif
                                </span>
                            </div>
                            <p class="mt-1 text-sm" style="color: var(--teks);">{{ $item->nama_lengkap }} · {{ $item->program->nama }} · masuk {{ \App\Support\Tanggal::tgl($item->created_at) }}</p>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-3"><a href="/panel/pengajuan" class="font-semibold underline underline-offset-4" style="color: var(--mengkudu);">Lihat semua pengajuan →</a></p>
            @endif
        </x-ui.card>

        <x-ui.card judul="Tren 6 bulan terakhir" class="lg:col-span-2">
            <svg viewBox="0 0 300 170" class="w-full" role="img" aria-label="Grafik batang jumlah pengajuan per bulan">
                <title>Pengajuan per bulan</title>
                @foreach ($tren as $i => $t)
                    @php
                        $x = 12 + $i * 48;
                        $tinggi = $t['jumlah'] > 0 ? max(6, round($t['jumlah'] / $maksTren * 110)) : 2;
                        $y = 130 - $tinggi;
                    @endphp
                    <rect x="{{ $x }}" y="{{ $y }}" width="30" height="{{ $tinggi }}" rx="3" style="fill: var(--mengkudu);" />
                    <text x="{{ $x + 15 }}" y="{{ $y - 6 }}" text-anchor="middle" font-size="11" font-weight="bold" style="fill: var(--teks);">{{ $t['jumlah'] }}</text>
                    <text x="{{ $x + 15 }}" y="148" text-anchor="middle" font-size="11" style="fill: var(--teks);">{{ $t['label'] }}</text>
                @endforeach
                <line x1="8" y1="130" x2="296" y2="130" stroke-width="2" style="stroke: var(--garis);" />
            </svg>
            <p class="mt-2 text-sm" style="color: var(--teks);">{{ $programAktif }} program aktif pada periode berjalan.</p>
        </x-ui.card>
    </div>

    <div class="mt-4 grid items-start gap-4 md:grid-cols-2">
        <x-ui.card judul="Peran saya">
            <ul class="list-disc space-y-1 pl-5" style="color: var(--teks);">
                @foreach (auth()->user()->getRoleNames() as $peran)
                    <li class="font-semibold">{{ $peran }}</li>
                @endforeach
            </ul>
        </x-ui.card>
        <x-ui.card judul="Izin saya">
            @php
                $kelompok = \App\Support\ModulIzin::kelompok(auth()->user()->getAllPermissions()->pluck('name'));
            @endphp
            @if ($kelompok === [])
                <p style="color: var(--teks);">Akses data milik sendiri (Masyarakat).</p>
            @else
                <div class="space-y-3">
                    @foreach ($kelompok as $modul => $izins)
                        <div>
                            <p class="mb-1 text-sm font-semibold" style="color: var(--teks);">{{ $modul }}</p>
                            <p class="flex flex-wrap gap-1.5">
                                @foreach ($izins as $nama)
                                    <span class="inline-flex min-h-[32px] items-center rounded-full px-3 py-1 text-sm font-semibold whitespace-nowrap" style="background-color: var(--st-diajukan-latar); color: var(--st-diajukan-teks);">{{ \App\Support\ModulIzin::label($nama) }}</span>
                                @endforeach
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif
        </x-ui.card>
    </div>
@endsection
