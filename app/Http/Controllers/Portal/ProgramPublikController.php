<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\InformasiPelayanan;
use App\Models\Program;
use Illuminate\View\View;

class ProgramPublikController extends Controller
{
    public function index(): View
    {
        return view('portal.program-index', [
            'programs' => Program::orderBy('is_aktif', 'desc')->orderBy('nama')->paginate(9),
        ]);
    }

    public function show(Program $program): View
    {
        return view('portal.program-show', [
            'program' => $program,
            'jadwals' => InformasiPelayanan::tayang()->where('program_id', $program->id)->latest('tanggal_tayang')->get(),
        ]);
    }
}
