<?php

namespace App\Exports;

use App\Models\Pengajuan;
use App\Support\NikHelper;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

/**
 * Keputusan NIK: samaran untuk semua peran, KECUALI ekspor oleh
 * Administrator yang memakai NIK penuh (mata berizin penuh, tercatat di log).
 */
class LaporanPengajuanExport implements FromCollection, ShouldAutoSize, WithColumnFormatting, WithEvents, WithTitle
{
    /** @param Collection<int, Pengajuan> $pengajuans */
    public function __construct(
        private readonly Collection $pengajuans,
        private readonly array $ringkasan,
        private readonly string $deskripsiFilter,
        private readonly bool $nikPenuh = false,
    ) {}

    /** @return Collection<int, array<int, mixed>> */
    public function collection(): Collection
    {
        $baris = collect([
            ['SIBANSOS SBD — Laporan Pengajuan Bantuan Sosial'],
            ['Filter: '.$this->deskripsiFilter],
            [],
            ['No', 'Nomor Pengajuan', 'Nama Lengkap', 'NIK', 'Program', 'Kecamatan', 'Desa', 'Status', 'Tanggal Masuk', 'Tanggal Diputuskan', 'Verifikator'],
        ]);

        foreach ($this->pengajuans as $i => $p) {
            $keputusan = $p->keputusanFinal();
            $final = in_array($p->status->value, ['disetujui', 'ditolak'], true);
            $baris->push([
                $i + 1,
                (string) $p->nomor,
                $p->nama_lengkap,
                $this->nikPenuh ? $p->nik : NikHelper::samarkan($p->nik),
                $p->program->nama,
                $p->kecamatan,
                $p->desa,
                $p->status->label(),
                $p->created_at,
                $final && $keputusan ? $keputusan->created_at : null,
                $p->verifikator()?->name,
            ]);
        }

        $baris->push([]);
        $baris->push(['RINGKASAN', 'Total: '.$this->ringkasan['total'].' pengajuan']);
        foreach ($this->ringkasan['perStatus'] as $s) {
            $baris->push([$s['label'], $s['jumlah'].' ('.number_format($s['persen'], 1, ',', '.').'%)']);
        }
        $baris->push(['Tingkat persetujuan', $this->ringkasan['tingkat'] !== null
            ? $this->ringkasan['setujuJumlah'].' dari '.$this->ringkasan['diputusJumlah'].' ('.number_format($this->ringkasan['tingkat'], 1, ',', '.').'%)'
            : '—']);
        $baris->push(['Rata-rata lama proses (diputuskan)', $this->ringkasan['rataHari'] !== null ? number_format($this->ringkasan['rataHari'], 1, ',', '.').' hari' : '—']);

        return $baris;
    }

    /** @return array<string, string> */
    public function columnFormats(): array
    {
        return [
            // Nomor + NIK sebagai teks (mencegah notasi ilmiah Excel).
            'B' => '@',
            'D' => '@',
            // Tanggal bertipe tanggal.
            'I' => 'dd mmm yyyy',
            'J' => 'dd mmm yyyy',
        ];
    }

    /** @return array<string, callable> */
    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event): void {
                // Judul.
                $event->sheet->mergeCells('A1:K1');
                $event->sheet->getStyle('A1')->applyFromArray([
                    'font' => ['bold' => true, 'size' => 14, 'color' => ['rgb' => '1B2A49']],
                ]);
                // Header tebal berlatar nila (baris 4).
                $event->sheet->getStyle('A4:K4')->applyFromArray([
                    'font' => ['bold' => true, 'color' => ['rgb' => 'F6EFE3']],
                    'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['rgb' => '1B2A49']],
                ]);
            },
        ];
    }

    public function title(): string
    {
        return 'Laporan Pengajuan';
    }
}
