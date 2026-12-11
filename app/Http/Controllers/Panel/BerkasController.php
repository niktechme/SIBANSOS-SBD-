<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\BerkasPengajuan;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BerkasController extends Controller
{
    use AuthorizesRequests;

    public function unduh(BerkasPengajuan $berkas): BinaryFileResponse
    {
        $this->authorize('view', $berkas);

        abort_unless(Storage::disk('berkas')->exists($berkas->path), 404, 'Berkas tidak ditemukan di penyimpanan.');

        return response()->file(
            Storage::disk('berkas')->path($berkas->path),
            ['Content-Type' => $berkas->mime, 'Content-Disposition' => 'inline; filename="'.$berkas->nama_file.'"']
        );
    }
}
