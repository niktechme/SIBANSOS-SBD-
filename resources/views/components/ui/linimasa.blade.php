{{-- Linimasa vertikal gaya pelacakan paket dari riwayat_status. Tiap tahap
     memakai ikon + warna token statusnya; tahap terbaru ditandai "Terbaru". --}}
@props(['riwayat'])

@php
    $warna = [
        'diajukan' => ['latar' => 'var(--st-diajukan-latar)', 'teks' => 'var(--st-diajukan-teks)'],
        'perlu_perbaikan' => ['latar' => 'var(--st-perbaikan-latar)', 'teks' => 'var(--st-perbaikan-teks)'],
        'dalam_verifikasi' => ['latar' => 'var(--st-verifikasi-latar)', 'teks' => 'var(--st-verifikasi-teks)'],
        'disetujui' => ['latar' => 'var(--st-setuju-latar)', 'teks' => 'var(--st-setuju-teks)'],
        'ditolak' => ['latar' => 'var(--st-tolak-latar)', 'teks' => 'var(--st-tolak-teks)'],
    ];
    $daftar = $riwayat instanceof \Illuminate\Support\Collection ? $riwayat->values() : collect($riwayat)->values();
@endphp

<ol class="space-y-0">
    @foreach ($daftar as $r)
        @php
            $kunci = $r->ke_status instanceof \App\Enums\StatusPengajuan ? $r->ke_status->value : (string) $r->ke_status;
            $dari = $r->dari_status instanceof \App\Enums\StatusPengajuan ? $r->dari_status->label() : $r->dari_status;
            $ke = $r->ke_status instanceof \App\Enums\StatusPengajuan ? $r->ke_status->label() : $r->ke_status;
            $w = $warna[$kunci] ?? $warna['diajukan'];
            $terakhir = $loop->last;
        @endphp
        <li class="flex gap-3">
            <span class="flex flex-col items-center" aria-hidden="true">
                <span
                    class="inline-flex shrink-0 items-center justify-center rounded-full {{ $terakhir ? 'h-11 w-11' : 'h-9 w-9' }}"
                    style="background-color: {{ $w['latar'] }}; color: {{ $w['teks'] }}; {{ $terakhir ? 'outline: 3px solid var(--emas-lontar); outline-offset: 2px;' : '' }}"
                >
                    <x-ui.ikon-status :status="$kunci" :ukuran="$terakhir ? 20 : 16" />
                </span>
                @if (! $terakhir)
                    <span class="w-0.5 flex-1" style="background-color: var(--garis); min-height: 1.5rem;"></span>
                @endif
            </span>
            <div class="pb-6 text-[15px]" style="color: var(--teks);">
                <p>
                    @if ($dari)
                        {{ $dari }} →
                    @endif
                    <strong>{{ $ke }}</strong>
                    @if ($terakhir)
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
