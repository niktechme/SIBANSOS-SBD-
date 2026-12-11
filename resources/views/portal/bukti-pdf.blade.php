{{-- Template PDF bukti pengajuan (dompdf: CSS sederhana, tanpa variabel/flex). --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Bukti {{ $pengajuan->nomor }}</title>
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #1e1a17; line-height: 1.5; }
        .kop { border-bottom: 3px solid #c48a2c; padding-bottom: 8px; margin-bottom: 16px; }
        .kop h1 { font-size: 20px; color: #1b2a49; margin: 0; }
        .kop p { margin: 2px 0 0; font-size: 11px; }
        h2 { font-size: 14px; color: #1b2a49; margin: 16px 0 6px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 6px 8px; border: 1px solid #ddd2bd; vertical-align: top; }
        th { background: #1b2a49; color: #f6efe3; }
        .nomor { font-size: 16px; font-weight: bold; color: #a23b2a; }
        .catatan { font-size: 11px; margin-top: 16px; }
        .ttd { margin-top: 18px; width: 45%; margin-left: 55%; text-align: center; font-size: 11px; }
    </style>
</head>
<body>
    <div class="kop">
        @if (! empty($logoPath))
            <img src="{{ $logoPath }}" style="height: 56px;" alt="Logo instansi">
        @endif
        <h1>{{ mb_strtoupper((string) pengaturan('instansi.nama', 'DINAS SOSIAL KABUPATEN SUMBA BARAT DAYA')) }}</h1>
        <p>{{ pengaturan('app.nama', 'SIBANSOS SBD') }} — Bukti Pengajuan Bantuan Sosial</p>
        @if (pengaturan('instansi.alamat'))
            <p>{{ pengaturan('instansi.alamat') }}</p>
        @endif
    </div>

    <p class="nomor">{{ $pengajuan->nomor }}</p>

    <h2>Data pengajuan</h2>
    <table>
        <tr><th width="35%">Program</th><td>{{ $pengajuan->program->nama }}</td></tr>
        <tr><th>Nama pemohon</th><td>{{ $pengajuan->nama_lengkap }}</td></tr>
        <tr><th>NIK</th><td>{{ \App\Support\NikHelper::samarkan($pengajuan->nik) }}</td></tr>
        <tr><th>Tanggal diajukan</th><td>{{ \App\Support\Tanggal::tgl($pengajuan->created_at) }}</td></tr>
        <tr><th>Status saat ini</th><td>{{ $pengajuan->status->label() }}</td></tr>
    </table>

    <h2>Riwayat status</h2>
    <table>
        <tr><th>Waktu</th><th>Perubahan</th><th>Catatan</th></tr>
        @foreach ($pengajuan->riwayat as $r)
            <tr>
                <td>{{ \App\Support\Tanggal::tglJam($r->created_at) }}</td>
                <td>{{ $r->dari_status ? $r->dari_status->label().' → ' : '' }}{{ $r->ke_status->label() }}</td>
                <td>{{ $r->catatan ?? '—' }}</td>
            </tr>
        @endforeach
    </table>

    <p class="catatan">Dicetak dari {{ pengaturan('app.nama', 'SIBANSOS SBD') }} pada {{ \App\Support\Tanggal::tglJam(now()) }}. Simpan nomor pengajuan untuk memantau status di halaman Cek Status.</p>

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
