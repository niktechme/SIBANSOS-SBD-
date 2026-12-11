{{-- Detail pengajuan: data + berkas (kiri), status + linimasa + aksi verifikasi (kanan). --}}
@extends('layouts.panel')

@section('title', 'Detail Pengajuan')
@section('menu-aktif', 'pengajuan')
@section('breadcrumb')
    <x-panel.breadcrumb :items="[['label' => 'Pengajuan', 'href' => '/panel/pengajuan'], ['label' => $pengajuan->nomor]]" />
@endsection

@php
    $warnaStatus = [
        'diajukan' => ['latar' => 'var(--st-diajukan-latar)', 'teks' => 'var(--st-diajukan-teks)'],
        'perlu_perbaikan' => ['latar' => 'var(--st-perbaikan-latar)', 'teks' => 'var(--st-perbaikan-teks)'],
        'dalam_verifikasi' => ['latar' => 'var(--st-verifikasi-latar)', 'teks' => 'var(--st-verifikasi-teks)'],
        'disetujui' => ['latar' => 'var(--st-setuju-latar)', 'teks' => 'var(--st-setuju-teks)'],
        'ditolak' => ['latar' => 'var(--st-tolak-latar)', 'teks' => 'var(--st-tolak-teks)'],
    ];
    $kunciStatus = $pengajuan->status->value;
    $apakahFinal = in_array($kunciStatus, ['disetujui', 'ditolak'], true);
    $riwayatFinal = $apakahFinal
        ? $pengajuan->riwayat->filter(fn ($r) => $r->ke_status->value === $kunciStatus)
        : collect();
    $catatanAkhir = $apakahFinal
        ? ($riwayatFinal->last()?->catatan ?? $pengajuan->riwayat->last()?->catatan)
        : null;
    $bisaBukaKembali = $apakahFinal && auth()->user()->hasRole('Administrator');
@endphp

@section('konten')
    <div class="mb-4 flex flex-wrap items-center gap-3">
        <h1 class="font-judul angka text-2xl font-semibold sm:text-3xl" style="color: var(--judul);">{{ $pengajuan->nomor }}</h1>
        <x-ui.badge-status :status="$kunciStatus" />
    </div>

    @if ($ganda->isNotEmpty())
        <div class="mb-4 space-y-2" role="note" aria-label="Kemungkinan pengajuan ganda">
            @foreach ($ganda as $g)
                @php $samaProgram = $g->program_id === $pengajuan->program_id; @endphp
                <p class="flex items-start gap-2 rounded border-l-4 p-3 text-[15px]" style="border-color: {{ $samaProgram ? 'var(--st-tolak-teks)' : 'var(--st-diajukan-teks)' }}; background-color: {{ $samaProgram ? 'var(--st-tolak-latar)' : 'var(--st-diajukan-latar)' }}; color: {{ $samaProgram ? 'var(--st-tolak-teks)' : 'var(--st-diajukan-teks)' }}; border-radius: var(--radius);">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true" class="mt-0.5 shrink-0"><path d="M8 2v6l4 2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/><path d="M8 14.5v.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/><circle cx="8" cy="8" r="6.5" stroke="currentColor" stroke-width="1.5"/></svg>
                    <span><strong>Kemungkinan ganda — {{ $samaProgram ? 'program sama' : 'program sejenis' }}:</strong>
                    <a href="/panel/pengajuan/{{ $g->id }}" class="font-semibold underline underline-offset-4">{{ $g->nomor }}</a>
                    ({{ $g->program->nama }}, {{ $g->status->label() }}). Penanda ini informatif; keputusan tetap di tangan petugas.</span>
                </p>
            @endforeach
        </div>
    @endif

    <div class="flex flex-col gap-4 lg:grid lg:grid-cols-5 lg:items-start" x-data="{ pratinjau: null, pemicu: null }">
        <div class="contents lg:col-span-3 lg:block lg:space-y-4">
            <x-ui.card judul="Data pemohon — {{ $pengajuan->program->nama }}" class="order-2 lg:order-none">
                <dl class="grid gap-x-6 gap-y-3 text-[15px] sm:grid-cols-2" style="color: var(--teks);">
                    <div><dt class="font-semibold">Nama lengkap</dt><dd>{{ $pengajuan->nama_lengkap }}</dd></div>
                    <div><dt class="font-semibold">NIK</dt><dd class="angka">{{ $pengajuan->nik }}</dd></div>
                    <div><dt class="font-semibold">No. KK</dt><dd class="angka">{{ $pengajuan->no_kk ?? '—' }}</dd></div>
                    <div><dt class="font-semibold">Tempat, tanggal lahir</dt><dd>{{ $pengajuan->tempat_lahir ?? '—' }}, {{ \App\Support\Tanggal::tgl($pengajuan->tanggal_lahir) }}</dd></div>
                    <div class="sm:col-span-2"><dt class="font-semibold">Alamat</dt><dd>{{ $pengajuan->alamat }}, {{ $pengajuan->desa }}, {{ $pengajuan->kecamatan }}</dd></div>
                    <div><dt class="font-semibold">No. HP</dt><dd class="angka">{{ $pengajuan->no_hp }}</dd></div>
                    <div><dt class="font-semibold">Anggota keluarga</dt><dd class="angka">{{ $pengajuan->anggota_keluarga }} orang</dd></div>
                    <div><dt class="font-semibold">Penghasilan/bulan</dt><dd class="angka">{{ $pengajuan->penghasilan_bulanan !== null ? 'Rp '.number_format($pengajuan->penghasilan_bulanan, 0, ',', '.') : '—' }}</dd></div>
                    <div><dt class="font-semibold">Diajukan oleh</dt><dd>{{ $pengajuan->user?->name ?? 'Akun dihapus' }} pada {{ \App\Support\Tanggal::tglJam($pengajuan->created_at) }}</dd></div>
                    @if ($pengajuan->alasan)
                        <div class="sm:col-span-2"><dt class="font-semibold">Alasan pengajuan</dt><dd>{{ $pengajuan->alasan }}</dd></div>
                    @endif
                </dl>
            </x-ui.card>

            <x-ui.card judul="Berkas persyaratan ({{ $pengajuan->berkasAktif->count() }})" class="order-3 lg:order-none">
                @if ($pengajuan->berkasAktif->isEmpty())
                    <x-panel.empty judul="Belum ada berkas" deskripsi="Pemohon belum mengunggah berkas apa pun." />
                @else
                    <ul class="space-y-2">
                        @foreach ($pengajuan->berkasAktif as $berkas)
                            <li class="flex flex-wrap items-center justify-between gap-2 rounded border px-3 py-2" style="border-color: var(--garis);">
                                <span class="flex min-w-0 items-center gap-2 text-[15px]" style="color: var(--teks);">
                                    @if (str_starts_with($berkas->mime, 'image/'))
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true" class="shrink-0"><rect x="3" y="4" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.8"/><circle cx="9" cy="10" r="1.8" stroke="currentColor" stroke-width="1.5"/><path d="m5 19 5-5 3 3 2-2 4 4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                    @else
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true" class="shrink-0"><path d="M6 2h9l5 5v15H6V2Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M14 2v6h6" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                                    @endif
                                    <span class="min-w-0">
                                        <span class="block truncate font-semibold">{{ $berkas->jenis }} — {{ $berkas->nama_file }}</span>
                                        <span class="angka block text-sm opacity-80">{{ \App\Support\UkuranBerkas::format($berkas->ukuran_byte) }} · diunggah {{ \App\Support\Tanggal::tglJam($berkas->created_at) }}</span>
                                    </span>
                                </span>
                                <span class="flex gap-2">
                                    <button type="button" @click="pemicu = $el; pratinjau = { url: '/berkas/{{ $berkas->id }}', nama: '{{ $berkas->nama_file }}', gambar: {{ str_starts_with($berkas->mime, 'image/') ? 'true' : 'false' }} }" class="inline-flex min-h-[44px] items-center rounded border px-3 text-sm font-semibold whitespace-nowrap" style="border-color: var(--garis); color: var(--teks);">Pratinjau</button>
                                    <a href="/berkas/{{ $berkas->id }}" target="_blank" rel="noopener" class="inline-flex min-h-[44px] items-center rounded border px-3 text-sm font-semibold whitespace-nowrap underline underline-offset-4" style="border-color: var(--garis); color: var(--teks);">Buka penuh</a>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-ui.card>

            @if ($pengajuan->berkasRiwayat->isNotEmpty())
                <x-ui.card judul="Riwayat penggantian berkas" class="order-3 lg:order-none">
                    <p class="mb-2 text-sm" style="color: var(--teks);">Versi sebelumnya dipertahankan untuk audit dan perbandingan.</p>
                    <ul class="space-y-2">
                        @foreach ($pengajuan->berkasRiwayat as $lama)
                            <li class="flex flex-wrap items-center justify-between gap-2 rounded border px-3 py-2 text-[15px]" style="border-color: var(--garis); color: var(--teks);">
                                <span class="min-w-0">
                                    <span class="block truncate font-semibold">{{ $lama->jenis }} — {{ $lama->nama_file }}</span>
                                    <span class="angka block text-sm opacity-80">Diganti {{ \App\Support\Tanggal::tglJam($lama->diganti_pada) }}</span>
                                </span>
                                <a href="/berkas/{{ $lama->id }}" target="_blank" rel="noopener" class="inline-flex min-h-[44px] items-center rounded border px-3 text-sm font-semibold whitespace-nowrap underline underline-offset-4" style="border-color: var(--garis); color: var(--teks);">Buka versi lama</a>
                            </li>
                        @endforeach
                    </ul>
                </x-ui.card>
            @endif
        </div>

        <div class="contents lg:col-span-2 lg:block lg:space-y-4">
            <x-ui.card judul="Aksi verifikasi" class="order-1 lg:order-none">
                @if ($apakahFinal)
                    <div class="rounded border-l-4 px-3 py-2" style="border-color: {{ $warnaStatus[$kunciStatus]['teks'] }}; background-color: {{ $warnaStatus[$kunciStatus]['latar'] }}; color: {{ $warnaStatus[$kunciStatus]['teks'] }};">
                        <p class="font-semibold">{{ $kunciStatus === 'ditolak' ? 'Alasan penolakan' : 'Catatan persetujuan' }}</p>
                        <p class="mt-1 text-[15px]">{{ $catatanAkhir ?? 'Tidak ada catatan.' }}</p>
                    </div>
                    @if ($bisaBukaKembali)
                        <form method="POST" action="/panel/pengajuan/{{ $pengajuan->id }}/status" class="mt-4 space-y-4">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="ke_status" value="dalam_verifikasi">
                            <x-panel.field nama="catatan" label="Alasan dibuka kembali" :wajib="true" hint="Wajib diisi dan tercatat di log.">
                                <textarea id="p-catatan" name="catatan" rows="3" required class="min-h-[44px] w-full rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">{{ old('catatan') }}</textarea>
                            </x-panel.field>
                            <x-ui.button class="w-full">Buka kembali ke verifikasi</x-ui.button>
                        </form>
                    @else
                        <p class="mt-3 text-[15px]" style="color: var(--teks);">Status <strong>{{ $pengajuan->status->label() }}</strong> bersifat final. Hanya Administrator yang boleh membukanya kembali.</p>
                    @endif
                @elseif ($transisi === [])
                    <p class="text-[15px]" style="color: var(--teks);">Tidak ada aksi yang tersedia untuk status ini.</p>
                @else
                    <form method="POST" action="/panel/pengajuan/{{ $pengajuan->id }}/status" class="space-y-4">
                        @csrf
                        @method('PATCH')
                        <x-panel.field nama="ke_status" label="Ubah status menjadi" :wajib="true">
                            <select id="p-ke_status" name="ke_status" required class="min-h-[44px] w-full rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
                                <option value="">— Pilih —</option>
                                @foreach ($transisi as $t)
                                    <option value="{{ $t->value }}" @selected(old('ke_status') === $t->value)>{{ $t->label() }}</option>
                                @endforeach
                            </select>
                        </x-panel.field>
                        <x-panel.field nama="catatan" label="Catatan untuk pemohon" hint="Wajib bila meminta perbaikan atau menolak.">
                            <textarea id="p-catatan" name="catatan" rows="3" class="min-h-[44px] w-full rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">{{ old('catatan') }}</textarea>
                        </x-panel.field>
                        <x-ui.button class="w-full">Simpan perubahan status</x-ui.button>
                    </form>
                @endif
            </x-ui.card>

            <x-ui.card judul="Linimasa status" class="order-4 lg:order-none">
                <ol class="space-y-0">
                    @foreach ($pengajuan->riwayat as $r)
                        @php
                            $rk = $r->ke_status->value;
                            $w = $warnaStatus[$rk];
                            $akhir = $loop->last;
                        @endphp
                        <li class="flex gap-3">
                            <span class="flex flex-col items-center" aria-hidden="true">
                                <span
                                    class="inline-flex shrink-0 items-center justify-center rounded-full {{ $akhir ? 'h-11 w-11' : 'h-9 w-9' }}"
                                    style="background-color: {{ $w['latar'] }}; color: {{ $w['teks'] }}; {{ $akhir ? 'outline: 3px solid var(--emas-lontar); outline-offset: 2px;' : '' }}"
                                >
                                    <x-ui.ikon-status :status="$rk" :ukuran="$akhir ? 20 : 16" />
                                </span>
                                @if (! $akhir)
                                    <span class="w-0.5 flex-1" style="background-color: var(--garis); min-height: 1.5rem;"></span>
                                @endif
                            </span>
                            <div class="pb-6 text-[15px]" style="color: var(--teks);">
                                <p>
                                    @if ($r->dari_status)
                                        {{ $r->dari_status->label() }} →
                                    @endif
                                    <strong>{{ $r->ke_status->label() }}</strong>
                                    @if ($akhir)
                                        <span class="ml-1 inline-flex min-h-[28px] items-center rounded-full px-2.5 py-0.5 text-xs font-bold whitespace-nowrap" style="background-color: var(--st-diajukan-latar); color: var(--st-diajukan-teks);">Terbaru</span>
                                    @endif
                                </p>
                                <p class="text-sm opacity-80">{{ \App\Support\Tanggal::tglJam($r->created_at) }} · {{ $r->user?->name ?? 'Sistem' }}</p>
                                @if ($r->catatan)
                                    <p class="mt-1 rounded border-l-4 px-3 py-1 text-sm" style="border-color: var(--emas-lontar); background-color: var(--latar);">{{ $r->catatan }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ol>
            </x-ui.card>

            @can('delete', $pengajuan)
                <x-ui.card judul="Zona berbahaya" class="order-5 lg:order-none">
                    <p class="text-[15px]" style="color: var(--teks);">Hapus pengajuan ini beserta data penerima turunannya. Tindakan ini tercatat di log aktivitas.</p>
                    <div class="mt-3">
                        <x-panel.modal judul="Hapus pengajuan {{ $pengajuan->nomor }}?" deskripsi="Pengajuan diarsipkan (soft delete) dan hilang dari antrean. Data penerima turunannya ikut diarsipkan." aksi="/panel/pengajuan/{{ $pengajuan->id }}" teksTombol="Ya, hapus">
                            <x-slot:pemicu>
                                <button
                                    type="button"
                                    style="display: none;"
                                    x-show="true"
                                    class="tombol-kecil-bahaya inline-flex min-h-[44px] items-center gap-1.5 rounded border px-5 py-2 text-base font-semibold whitespace-nowrap"
                                >
                                    Hapus pengajuan
                                </button>
                                <noscript>
                                    <a
                                        href="{{ route('panel.konfirmasi-hapus', ['aksi' => '/panel/pengajuan/'.$pengajuan->id, 'judul' => 'Hapus pengajuan '.$pengajuan->nomor.'?', 'deskripsi' => 'Pengajuan diarsipkan (soft delete) dan hilang dari antrean.', 'kembali' => url()->current()]) }}"
                                        class="tombol-kecil-bahaya inline-flex min-h-[44px] items-center rounded border px-5 py-2 text-base font-semibold whitespace-nowrap"
                                    >Hapus pengajuan</a>
                                </noscript>
                            </x-slot:pemicu>
                        </x-panel.modal>
                    </div>
                </x-ui.card>
            @endcan
        </div>

        <div x-show="pratinjau" class="fixed inset-0 z-50 flex items-stretch justify-center overflow-y-auto sm:items-center sm:p-4" style="display: none;" role="dialog" aria-modal="true" aria-label="Pratinjau berkas" @keydown.escape.window="pratinjau = null; if (pemicu) { pemicu.focus(); pemicu = null; }" x-init="$watch('pratinjau', v => { if (v) $nextTick(() => $refs.tutupPratinjau?.focus()) })">
            <div @click="pratinjau = null; if (pemicu) { pemicu.focus(); pemicu = null; }" class="absolute inset-0 bg-black/60" aria-hidden="true"></div>
            <div class="relative flex max-h-screen w-full flex-col border-0 sm:my-auto sm:max-h-[calc(100vh-2rem)] sm:max-w-3xl sm:rounded sm:border" style="background-color: var(--permukaan); border-color: var(--garis);">
                <div class="flex items-center justify-between gap-2 border-b px-4 py-3" style="border-color: var(--garis);">
                    <p class="truncate font-semibold" style="color: var(--teks);" x-text="pratinjau?.nama"></p>
                    <button type="button" x-ref="tutupPratinjau" @click="pratinjau = null; if (pemicu) { pemicu.focus(); pemicu = null; }" class="inline-flex min-h-[44px] min-w-[44px] items-center justify-center rounded border" style="border-color: var(--garis); color: var(--teks);" aria-label="Tutup pratinjau">✕</button>
                </div>
                <div class="min-h-[50vh] flex-1 overflow-auto p-4">
                    <template x-if="pratinjau?.gambar">
                        <img :src="pratinjau.url" :alt="pratinjau.nama" class="mx-auto max-h-[65vh]">
                    </template>
                    <template x-if="pratinjau && !pratinjau.gambar">
                        <iframe :src="pratinjau.url" :title="pratinjau.nama" class="h-[65vh] w-full rounded border" style="border-color: var(--garis);"></iframe>
                    </template>
                </div>
            </div>
        </div>
    </div>
@endsection
