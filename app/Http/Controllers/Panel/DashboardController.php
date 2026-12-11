<?php

namespace App\Http\Controllers\Panel;

use App\Enums\StatusPengajuan;
use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Models\Program;
use App\Support\AmbangSla;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $batasSla = now()->subDays(AmbangSla::terlambat());
        $antreanStatus = [StatusPengajuan::Diajukan, StatusPengajuan::PerluPerbaikan, StatusPengajuan::DalamVerifikasi];

        $ringkasan = [];
        foreach (StatusPengajuan::cases() as $status) {
            $ringkasan[$status->value] = Pengajuan::berstatus($status)->count();
        }

        $antrean = Pengajuan::with('program')
            ->whereIn('status', $antreanStatus)
            ->oldest()
            ->limit(8)
            ->get();

        $tren = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->subMonths($i);
            $tren[] = [
                'label' => $bulan->translatedFormat('M'),
                'jumlah' => Pengajuan::whereYear('created_at', $bulan->year)->whereMonth('created_at', $bulan->month)->count(),
            ];
        }

        return view('panel.dashboard', [
            'ringkasan' => $ringkasan,
            'antrean' => $antrean,
            'tren' => $tren,
            'maksTren' => max(1, max(array_column($tren, 'jumlah'))),
            'batasSla' => $batasSla,
            'programAktif' => Program::where('is_aktif', true)->count(),
        ]);
    }
}
