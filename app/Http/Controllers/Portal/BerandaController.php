<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\InformasiPelayanan;
use App\Models\PenerimaBantuan;
use App\Models\Pengajuan;
use App\Models\Program;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function index(): View
    {
        return view('portal.beranda', [
            'programs' => Program::where('is_aktif', true)->orderBy('nama')->limit(3)->get(),
            'jumlahProgram' => Program::where('is_aktif', true)->count(),
            'jumlahPengajuan' => Pengajuan::count(),
            'jumlahPenerima' => PenerimaBantuan::count(),
            'informasis' => InformasiPelayanan::tayang()->latest('tanggal_tayang')->limit(3)->get(),
        ]);
    }
}
