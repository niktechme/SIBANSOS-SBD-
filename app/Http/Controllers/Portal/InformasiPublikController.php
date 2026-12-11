<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\InformasiPelayanan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InformasiPublikController extends Controller
{
    public function index(Request $request): View
    {
        $query = InformasiPelayanan::tayang()->with('program')->latest('tanggal_tayang');

        if ($request->filled('jenis') && in_array($request->query('jenis'), InformasiPelayanan::daftarJenis(), true)) {
            $query->where('jenis', $request->query('jenis'));
        }

        return view('portal.informasi-index', [
            'informasis' => $query->paginate(9)->withQueryString(),
            'jenisAktif' => $request->query('jenis', ''),
        ]);
    }

    public function show(InformasiPelayanan $informasi): View
    {
        abort_unless($informasi->statusTayang() === 'tayang', 404);

        $informasi->loadMissing('program');

        return view('portal.informasi-show', compact('informasi'));
    }
}
