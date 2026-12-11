<?php

namespace App\Console\Commands;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Console\Command;

class BuatPanduanPdf extends Command
{
    protected $signature = 'panduan:pdf';

    protected $description = 'Membuat PDF panduan pengguna ke docs/panduan-sibansos-sbd.pdf';

    public function handle(): int
    {
        $tujuan = base_path('docs/panduan-sibansos-sbd.pdf');

        $pdf = Pdf::loadView('panduan.manual')
            ->setPaper('a4');

        // Nomor halaman di tiap lembar (counter CSS DomPDF selalu 0).
        // Canvas harus dirender dulu, baru page_text diterapkan ke semua halaman.
        $dompdf = $pdf->getDomPDF();
        $dompdf->render();

        $canvas = $dompdf->getCanvas();
        $canvas->page_text($canvas->get_width() - 100, $canvas->get_height() - 30, '{PAGE_NUM} / {PAGE_COUNT}', null, 9, [0.35, 0.35, 0.4]);

        file_put_contents($tujuan, $dompdf->output());

        $this->info('Panduan tersimpan: '.$tujuan.' ('.number_format(filesize($tujuan)).' byte)');

        return self::SUCCESS;
    }
}
