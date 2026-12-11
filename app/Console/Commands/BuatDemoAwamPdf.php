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

        Pdf::loadView('panduan.demo-awam')
            ->setPaper('a4')
            ->save($tujuan);

        $this->info('Demo tersimpan: '.$tujuan.' ('.number_format(filesize($tujuan)).' byte)');

        return self::SUCCESS;
    }
}
