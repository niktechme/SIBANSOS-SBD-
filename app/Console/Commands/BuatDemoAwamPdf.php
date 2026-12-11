<?php

namespace App\Console\Commands;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Console\Command;

class BuatDemoAwamPdf extends Command
{
    protected $signature = 'demo:pdf';

    protected $description = 'Membuat PDF demo bahasa awam ke docs/demo-sibansos-awam.pdf';

    public function handle(): int
    {
        $tujuan = base_path('docs/demo-sibansos-awam.pdf');

        $pdf = Pdf::loadView('panduan.demo-awam')
            ->setPaper('a4');

        // Nomor halaman di tiap lembar (counter CSS DomPDF selalu 0).
        // Canvas harus dirender dulu, baru page_text diterapkan ke semua halaman.
        $dompdf = $pdf->getDomPDF();
        $dompdf->render();

        $canvas = $dompdf->getCanvas();
        $canvas->page_text($canvas->get_width() - 100, $canvas->get_height() - 30, '{PAGE_NUM} / {PAGE_COUNT}', null, 9, [0.35, 0.35, 0.4]);

        file_put_contents($tujuan, $dompdf->output());

        $this->info('Demo tersimpan: '.$tujuan.' ('.number_format(filesize($tujuan)).' byte)');

        return self::SUCCESS;
    }
}
