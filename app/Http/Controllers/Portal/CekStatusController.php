<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\CekStatusRequest;
use App\Models\Pengajuan;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class CekStatusController extends Controller
{
    public function show(): View
    {
        return view('portal.cek-status');
    }

    public function lookup(CekStatusRequest $request): View
    {
        $kunci = 'cek-status:'.$request->ip();

        if (RateLimiter::tooManyAttempts($kunci, 10)) {
            return view('portal.cek-status', [
                'terlaluSering' => true,
            ]);
        }

        RateLimiter::hit($kunci, 600);

        $pengajuan = Pengajuan::with(['program', 'riwayat.user'])
            ->where('nomor', trim((string) $request->validated('nomor')))
            ->first();

        if ($pengajuan === null || ! hash_equals($pengajuan->nik_terakhir, (string) $request->validated('nik_akhir'))) {
            return view('portal.cek-status', [
                'tidakKetemu' => true,
            ]);
        }

        return view('portal.cek-status-hasil', compact('pengajuan'));
    }
}
