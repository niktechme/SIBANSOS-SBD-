<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\PenerimaBantuan;
use App\Models\Program;
use App\Support\InteraksiTabel;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenerimaController extends Controller
{
    use AuthorizesRequests, InteraksiTabel;

    public function index(Request $request): View
    {
        $this->authorize('viewAny', PenerimaBantuan::class);

        $query = PenerimaBantuan::query()->with(['pengajuan', 'program']);

        if ($request->filled('cari')) {
            $kata = trim((string) $request->query('cari'));
            $query->whereHas('pengajuan', fn ($q) => $q->where('nomor', 'like', '%'.$kata.'%')->orWhere('nama_lengkap', 'like', '%'.$kata.'%'));
        }

        if ($request->filled('program_id') && ctype_digit((string) $request->query('program_id')) && (int) $request->query('program_id') > 0) {
            $query->where('program_id', (int) $request->query('program_id'));
        }

        if ($request->filled('periode')) {
            $query->where('periode', (string) $request->query('periode'));
        }

        return view('panel.penerima.index', [
            'penerimas' => $query->latest()->paginate($this->perHalaman($request))->withQueryString(),
            'programs' => Program::orderBy('nama')->get(),
        ]);
    }

    public function show(PenerimaBantuan $penerima): View
    {
        $this->authorize('view', $penerima);
        $penerima->loadMissing(['pengajuan.program', 'program', 'penetap']);

        return view('panel.penerima.show', compact('penerima'));
    }
}
