{{-- Template PDF laporan: kop Dinsos, ringkasan, tabel ber-header ulang (dompdf-safe). --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Pengajuan</title>
    <style>
        @page { size: A4 landscape; margin: 1.5cm; }
        body { font-family: Helvetica, Arial, sans-serif; font-size: 10px; color: #1e1a17; line-height: 1.45; }
        .kop { text-align: center; margin-bottom: 6px; }
        .kop h1 { font-size: 18px; color: #1b2a49; margin: 0; }
        .kop p { margin: 2px 0 0; font-size: 11px; }
        .motif { border-top: 1px solid #c48a2c; border-bottom: 3px double #c48a2c; height: 4px; margin: 6px 0 10px; }
        h2.judul { font-size: 15px; color: #1b2a49; text-align: center; margin: 0 0 4px; }
        .filter { font-size: 10px; text-align: center; margin-bottom: 8px; }
        h3 { font-size: 12px; color: #1b2a49; margin: 10px 0 4px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 4px 6px; border: 1px solid #ddd2bd; vertical-align: top; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        th { background: #1b2a49; color: #f6efe3; }
        .ringkas td { border: none; padding: 2px 6px 2px 0; }
        .kaki { font-size: 9px; margin-top: 10px; }
        .ttd { margin-top: 18px; width: 45%; margin-left: 55%; text-align: center; font-size: 10px; }
        .pagenum:before { content: counter(page); }
        .pagecount:before { content: counter(pages); }
    </style>
</head>
<body>
    <div class="kop">
        @if (! empty($logoPath))
            <img src="{{ $logoPath }}" style="height: 56px;" alt="Logo instansi">
        @endif
        <h1>{{ mb_strtoupper((string) pengaturan('instansi.nama', 'DINAS SOSIAL KABUPATEN SUMBA BARAT DAYA')) }}</h1>
        <p>{{ pengaturan('app.nama', 'SIBANSOS SBD') }} — Sistem Informasi Bantuan Sosial</p>
        @if (pengaturan('instansi.alamat') || pengaturan('instansi.telepon') || pengaturan('instansi.email'))
            <p>{{ implode(' · ', array_filter([pengaturan('instansi.alamat'), pengaturan('instansi.telepon'), pengaturan('instansi.email')])) }}</p>
        @endif
    </div>
    <div class="motif"></div>

    <h2 class="judul">LAPORAN PENGAJUAN BANTUAN SOSIAL</h2>
    <p class="filter">{{ $deskripsiFilter }}</p>

    <h3>Ringkasan</h3>
    <table class="ringkas">
        <tr><td width="40%">Total pengajuan</td><td>{{ $ringkasan['total'] }}</td></tr>
        @foreach ($ringkasan['perStatus'] as $s)
            <tr><td>{{ $s['label'] }}</td><td>{{ $s['jumlah'] }} ({{ number_format($s['persen'], 1, ',', '.') }}%)</td></tr>
        @endforeach
        <tr><td>Tingkat persetujuan</td><td>{{ $ringkasan['tingkat'] !== null ? $ringkasan['setujuJumlah'].' dari '.$ringkasan['diputusJumlah'].' ('.number_format($ringkasan['tingkat'], 1, ',', '.').'%)' : '—' }}</td></tr>
        <tr><td>Rata-rata lama proses (diputuskan)</td><td>{{ $ringkasan['rataHari'] !== null ? number_format($ringkasan['rataHari'], 1, ',', '.').' hari' : '—' }}</td></tr>
    </table>

    <h3>Data pengajuan ({{ $pengajuans->count() }} baris)</h3>
    <table>
        <thead>
            <tr><th>No</th><th>Nomor</th><th>Nama</th><th>Program</th><th>Kec./Desa</th><th>Status</th><th>Masuk</th><th>Diputuskan</th><th>Verifikator</th></tr>
        </thead>
        <tbody>
            @foreach ($pengajuans as $i => $p)
                @php
                    $keputusan = $p->keputusanFinal();
                    $final = in_array($p->status->value, ['disetujui', 'ditolak'], true);
                @endphp
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $p->nomor }}</td>
                    <td>{{ $p->nama_lengkap }}</td>
                    <td>{{ $p->program->kode }}</td>
                    <td>{{ $p->kecamatan }}, {{ $p->desa }}</td>
                    <td>{{ $p->status->label() }}</td>
                    <td>{{ \App\Support\Tanggal::tgl($p->created_at) }}</td>
                    <td>{{ $final && $keputusan ? \App\Support\Tanggal::tgl($keputusan->created_at) : '—' }}</td>
                    <td>{{ $p->verifikator()?->name ?? '—' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="kaki">Dicetak oleh {{ auth()->user()->name ?? 'sistem' }} pada {{ \App\Support\Tanggal::tglJam(now()) }} · Halaman <span class="pagenum"></span> dari <span class="pagecount"></span></p>

    @if (pengaturan('laporan.penandatangan_nama'))
        <div class="ttd">
            <p>Tambolaka, {{ \App\Support\Tanggal::tgl(now()) }}</p>
            <p>{{ pengaturan('laporan.penandatangan_jabatan') ?: 'Penandatangan' }}</p>
            <br><br><br>
            <p><strong><u>{{ pengaturan('laporan.penandatangan_nama') }}</u></strong></p>
            @if (pengaturan('laporan.penandatangan_nip'))
                <p>NIP. {{ pengaturan('laporan.penandatangan_nip') }}</p>
            @endif
        </div>
    @endif
</body>
</html>
