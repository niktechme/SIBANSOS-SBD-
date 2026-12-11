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

        Pdf::loadView('panduan.manual')
            ->setPaper('a4')
            ->save($tujuan);

        $this->info('Panduan tersimpan: '.$tujuan.' ('.number_format(filesize($tujuan)).' byte)');

        return self::SUCCESS;
    }
}
