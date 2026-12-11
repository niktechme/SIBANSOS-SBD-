<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Support\Pengaturan;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Response;

class BuktiController extends Controller
{
    use AuthorizesRequests;

    public function unduh(Pengajuan $pengajuan): Response
    {
        $this->authorize('view', $pengajuan);
        $pengajuan->loadMissing(['program', 'riwayat.user']);

        return Pdf::loadView('portal.bukti-pdf', [
            'pengajuan' => $pengajuan,
            'logoPath' => Pengaturan::logoPdf(),
        ])
            ->setPaper('a4')
            ->download('bukti-'.$pengajuan->nomor.'.pdf');
    }
}
