{{-- Laporan pengajuan: rentang dd/mm/yyyy, ringkasan kartu, tabel, ekspor, cetak. --}}
@extends('layouts.panel')

@section('title', 'Laporan')
@section('menu-aktif', 'laporan')
@section('breadcrumb')
    <x-panel.breadcrumb :items="[['label' => 'Beranda', 'href' => '/panel'], ['label' => 'Laporan']]" />
@endsection

@php
    $queryAktif = request()->except('page');
    $urlPintas = fn (string $p) => url()->current().'?'.http_build_query(array_filter([
        'pintas' => $p,
        'cari' => request('cari'),
        'program_id' => request('program_id'),
        'status' => request('status'),
        'per_halaman' => request('per_halaman', 10),
    ]));
    $namaProgram = request()->filled('program_id') ? ($programs->firstWhere('id', (int) request('program_id'))?->nama ?? '—') : 'semua';
    $barisFilter = 'Periode '.\App\Support\Tanggal::tgl($dari).' – '.\App\Support\Tanggal::tgl($sampai)
        .' · program '.$namaProgram
        .' · status '.(request('status', 'semua') ?: 'semua');
@endphp

@section('konten')
    <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="font-judul text-2xl font-semibold sm:text-3xl" style="color: var(--judul);">Laporan Pengajuan</h1>
            <p class="mt-1 text-sm" style="color: var(--teks);">Filter aktif: {{ $barisFilter }}</p>
        </div>
        <div class="no-cetak flex flex-wrap gap-2">
            <a href="/panel/laporan/pdf?{{ http_build_query($queryAktif) }}" class="inline-flex min-h-[44px] items-center gap-1.5 rounded border-2 px-4 py-2 text-sm font-semibold whitespace-nowrap" style="border-color: var(--nila); color: var(--nila); border-radius: var(--radius);">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 2h9l5 5v15H6V2Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M14 2v6h6" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                Ekspor PDF
            </a>
            <a href="/panel/laporan/excel?{{ http_build_query($queryAktif) }}" class="inline-flex min-h-[44px] items-center gap-1.5 rounded border-2 px-4 py-2 text-sm font-semibold whitespace-nowrap" style="border-color: var(--nila); color: var(--nila); border-radius: var(--radius);">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M3 9.3h18M3 14.6h18M9.5 9.3v10.7" stroke="currentColor" stroke-width="1.5"/></svg>
                Ekspor Excel
            </a>
            <button type="button" onclick="cetakLaporan()" class="inline-flex min-h-[44px] items-center gap-1.5 rounded border-2 px-4 py-2 text-sm font-semibold whitespace-nowrap" style="border-color: var(--nila); color: var(--nila); border-radius: var(--radius);">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M7 8V3h10v5M5 8h14a2 2 0 0 1 2 2v7h-4M5 10a2 2 0 0 0-2 2v7h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/><rect x="7" y="14" width="10" height="7" stroke="currentColor" stroke-width="1.8"/></svg>
                Cetak
            </button>
        </div>
    </div>
    <script>
        function cetakLaporan() {
            try {
                const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
                fetch(@js(route('panel.laporan.cetak')), {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': token, 'Content-Type': 'application/json' },
                    body: JSON.stringify(@js($queryAktif)),
                }).catch(() => {}).finally(() => window.print());
            } catch (e) {
                window.print();
            }
        }

        function selarasPratinjauTanggal() {
            const namaBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            const baca = (id) => {
                const cocok = (document.getElementById(id)?.value || '').match(/^(\d{2})\/(\d{2})\/(\d{4})$/);
                if (!cocok) {
                    return null;
                }
                const [semua, h, b, t] = cocok;
                const d = new Date(+t, +b - 1, +h);
                if (d.getFullYear() !== +t || d.getMonth() !== +b - 1 || d.getDate() !== +h) {
                    return null;
                }

                return { teks: (+h) + ' ' + namaBulan[+b - 1] + ' ' + t, nilai: d.getTime() };
            };
            const dari = baca('flt-dari');
            const sampai = baca('flt-sampai');
            const el = document.getElementById('pratinjau-rentang');
            if (!el) {
                return;
            }
            if (dari && sampai && sampai.nilai >= dari.nilai) {
                el.textContent = dari.teks + ' – ' + sampai.teks;
            } else {
                el.textContent = '—';
            }
        }
        document.getElementById('flt-dari')?.addEventListener('input', selarasPratinjauTanggal);
        document.getElementById('flt-sampai')?.addEventListener('input', selarasPratinjauTanggal);
    </script>

    <form method="GET" action="/panel/laporan" x-data="{ bukaFilter: false }" class="no-cetak mb-4 rounded border p-4" style="background-color: var(--permukaan); border-color: var(--garis); border-radius: var(--radius);" role="search">
        <div class="flex items-center justify-between gap-2 sm:hidden">
            <p class="text-sm font-semibold" style="color: var(--teks);">Filter laporan</p>
            <button
                type="button"
                @click="bukaFilter = !bukaFilter"
                :aria-expanded="bukaFilter ? 'true' : 'false'"
                aria-controls="lipatan-laporan"
                class="inline-flex min-h-[44px] items-center gap-1.5 rounded border-2 px-4 text-base font-semibold whitespace-nowrap"
                style="border-color: var(--nila); color: var(--nila); border-radius: var(--radius);"
            >
                Filter
            </button>
        </div>
        <div id="lipatan-laporan" class="filter-panel mt-3 sm:mt-0" :class="{ 'filter-panel-buka': bukaFilter }">
        <fieldset class="flex flex-col gap-3 lg:flex-row lg:flex-wrap lg:items-end">
            <div>
                <legend class="mb-1 flex items-baseline justify-between gap-3 text-sm font-semibold" style="color: var(--teks);">
                    <span>Rentang tanggal</span>
                    <span class="font-normal" style="color: var(--teks);">Pratinjau: <span id="pratinjau-rentang">{{ \App\Support\Tanggal::tgl($dari) }} – {{ \App\Support\Tanggal::tgl($sampai) }}</span></span>
                </legend>
                <div class="flex items-end gap-2">
                    <div class="flex items-center gap-2">
                        <div>
                            <label for="flt-dari" class="sr-only">Dari (hh/bb/tttt)</label>
                            <input id="flt-dari" name="dari" type="text" inputmode="numeric" maxlength="10" pattern="\d{2}/\d{2}/\d{4}" placeholder="dd/mm/yyyy" value="{{ request('dari', $dari->format('d/m/Y')) }}" aria-describedby="galat-tanggal" class="min-h-[44px] w-36 rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
                        </div>
                        <span aria-hidden="true" style="color: var(--teks);">–</span>
                        <div>
                            <label for="flt-sampai" class="sr-only">Sampai (hh/bb/tttt)</label>
                            <input id="flt-sampai" name="sampai" type="text" inputmode="numeric" maxlength="10" pattern="\d{2}/\d{2}/\d{4}" placeholder="dd/mm/yyyy" value="{{ request('sampai', $sampai->format('d/m/Y')) }}" aria-describedby="galat-tanggal" class="min-h-[44px] w-36 rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
                        </div>
                    </div>
                    <x-panel.segmented
                        label="Pintasan periode"
                        class="w-full lg:w-auto"
                        :items="[
                            ['label' => 'Bulan ini', 'href' => $urlPintas('bulan_ini'), 'aktif' => $pintasAktif === 'bulan_ini'],
                            ['label' => '3 bulan terakhir', 'href' => $urlPintas('3_bulan'), 'aktif' => $pintasAktif === '3_bulan'],
                            ['label' => 'Tahun ini', 'href' => $urlPintas('tahun_ini'), 'aktif' => $pintasAktif === 'tahun_ini'],
                        ]"
                    />
                </div>
                @if (! empty($galatTanggal))
                    <p id="galat-tanggal" role="alert" class="mt-1 text-sm font-semibold" style="color: var(--mengkudu);">{{ $galatTanggal }}</p>
                @endif
            </div>
        </fieldset>
        <div class="mt-3 flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-end">
            <div>
                <label for="flt-program" class="mb-1 block text-sm font-semibold whitespace-nowrap" style="color: var(--teks);">Program</label>
                <select id="flt-program" name="program_id" class="select-panel max-w-[18rem] min-h-[44px] rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
                    <option value="">Semua</option>
                    @foreach ($programs as $program)
                        <option value="{{ $program->id }}" title="{{ $program->nama }}" @selected((string) request('program_id') === (string) $program->id)>{{ $program->kode }} — {{ \Illuminate\Support\Str::limit($program->nama, 40) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="flt-status" class="mb-1 block text-sm font-semibold whitespace-nowrap" style="color: var(--teks);">Status</label>
                <select id="flt-status" name="status" class="select-panel min-h-[44px] rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
                    <option value="">Semua</option>
                    @foreach (\App\Enums\StatusPengajuan::cases() as $s)
                        <option value="{{ $s->value }}" @selected(request('status') === $s->value)>{{ $s->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="min-w-[12rem] flex-1">
                <label for="flt-cari" class="mb-1 block text-sm font-semibold whitespace-nowrap" style="color: var(--teks);">Pencarian</label>
                <input id="flt-cari" name="cari" type="search" value="{{ request('cari') }}" placeholder="Nomor atau nama…" class="min-h-[44px] w-full rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
            </div>
            <div>
                <label for="flt-per-halaman" class="mb-1 block text-sm font-semibold whitespace-nowrap" style="color: var(--teks);">Per halaman</label>
                <select id="flt-per-halaman" name="per_halaman" class="select-panel min-h-[44px] rounded border-2 input-panel px-3 py-2 text-base" style="border-color: var(--garis); border-radius: var(--radius);">
                    @foreach ([10, 25, 50] as $o)
                        <option value="{{ $o }}" @selected((int) request('per_halaman', 10) === $o)>{{ $o }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-wrap gap-2">
                <x-ui.button type="submit">Tampilkan</x-ui.button>
                <x-ui.button varian="kedua" href="/panel/laporan">Atur ulang</x-ui.button>
            </div>
        </div>
    </form>

    <div class="mb-4" x-data="{ buka: true }">
        <button
            type="button"
            @click="buka = !buka"
            :aria-expanded="buka ? 'true' : 'false'"
            aria-controls="ringkasan-laporan"
            class="no-cetak mb-2 inline-flex min-h-[44px] items-center gap-1.5 rounded border px-3 text-sm font-semibold"
            style="border-color: var(--garis); color: var(--teks); border-radius: var(--radius);"
        >
            <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="m4 6 4 4 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            <span x-text="buka ? 'Sembunyikan ringkasan' : 'Tampilkan ringkasan'">Sembunyikan ringkasan</span>
        </button>
        <div id="ringkasan-laporan" x-show="buka">
            <div class="mb-2 grid grid-cols-2 gap-2 sm:mb-3 sm:grid-cols-3 sm:gap-3">
                <x-panel.stat label="Total pengajuan" :nilai="$ringkasan['total']" :padat="true" />
                <x-panel.stat label="Tingkat persetujuan" :nilai="$ringkasan['tingkat'] !== null ? number_format($ringkasan['tingkat'], 1, ',', '.').'%' : '—'" :catatan="$ringkasan['setujuJumlah'].' dari '.$ringkasan['diputusJumlah'].' diputuskan'" :padat="true" />
                <x-panel.stat label="Rata-rata lama proses" :nilai="$ringkasan['rataHari'] !== null ? number_format($ringkasan['rataHari'], 1, ',', '.') : '—'" :satuan="$ringkasan['rataHari'] !== null ? 'hari' : null" :catatan="$ringkasan['rataHari'] !== null ? null : 'belum ada yang diputuskan'" :padat="true" class="col-span-2 sm:col-span-1" />
            </div>

            <div class="flex flex-wrap gap-2 sm:gap-3">
                @foreach (\App\Enums\StatusPengajuan::cases() as $s)
                    <x-panel.stat :padat="true" :catatan="number_format($ringkasan['perStatus'][$s->value]['persen'], 1, ',', '.').'%'" class="min-w-[9rem] flex-1">
                        <x-slot:badge>
                            <x-ui.badge-status :status="$s->value" />
                        </x-slot:badge>
                        <x-slot:nilai>{{ $ringkasan['perStatus'][$s->value]['jumlah'] }}</x-slot:nilai>
                    </x-panel.stat>
                @endforeach
            </div>
        </div>
    </div>

    <p class="mb-2 text-sm" style="color: var(--teks);" role="status">
        @if ($pengajuans->total() === 0)
            Tidak ada pengajuan yang cocok.
        @else
            Menampilkan {{ $pengajuans->firstItem() }} sampai {{ $pengajuans->lastItem() }} dari {{ $pengajuans->total() }} pengajuan.
        @endif
    </p>

    <x-panel.tabel
        :kosong="$pengajuans->isEmpty()"
        :kolom="8"
        lebarMin="880px"
        :beku="true"
        :kartu="false"
        :filterAktif="true"
        teksKosong="Belum ada data pada rentang ini."
    >
        <x-slot:kepala>
            <th scope="col" class="px-4 py-3">Nomor</th>
            <th scope="col" class="px-4 py-3">Nama</th>
            <th scope="col" class="px-4 py-3">Program</th>
            <th scope="col" class="px-4 py-3">Desa/Kecamatan</th>
            <th scope="col" class="px-4 py-3">Status</th>
            <th scope="col" class="px-4 py-3">Masuk</th>
            <th scope="col" class="px-4 py-3">Diputuskan</th>
            <th scope="col" class="px-4 py-3">Verifikator</th>
        </x-slot:kepala>
        <x-slot:badan>
            @foreach ($pengajuans as $pengajuan)
                @php
                    $keputusan = $pengajuan->keputusanFinal();
                    $final = in_array($pengajuan->status->value, ['disetujui', 'ditolak'], true);
                @endphp
                <tr>
                    <td class="angka px-4 py-3 font-semibold whitespace-nowrap">{{ $pengajuan->nomor }}</td>
                    <td class="px-4 py-3 min-w-[10rem]">{{ $pengajuan->nama_lengkap }}</td>
                    <td class="px-4 py-3 whitespace-nowrap" title="{{ $pengajuan->program->nama }}">{{ $pengajuan->program->kode }}</td>
                    <td class="px-4 py-3 min-w-[10rem]">
                        <span class="block">{{ $pengajuan->desa }}</span>
                        <span class="block text-sm opacity-80">Kec. {{ $pengajuan->kecamatan }}</span>
                    </td>
                    <td class="px-4 py-3"><x-ui.badge-status :status="$pengajuan->status->value" /></td>
                    <td class="angka px-4 py-3 whitespace-nowrap">{{ \App\Support\Tanggal::tgl($pengajuan->created_at) }}</td>
                    <td class="angka px-4 py-3 whitespace-nowrap">{{ $final && $keputusan ? \App\Support\Tanggal::tgl($keputusan->created_at) : '—' }}</td>
                    <td class="px-4 py-3 min-w-[8rem]">{{ $pengajuan->verifikator()?->name ?? '—' }}</td>
                </tr>
            @endforeach
        </x-slot:badan>
        <x-slot:kaki>
            <div class="no-cetak">{{ $pengajuans->links('components.panel.paginasi') }}</div>
        </x-slot:kaki>
    </x-panel.tabel>
@endsection
