<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Halaman konfirmasi hapus generik (fallback tanpa JavaScript).
 * Modal Alpine di aksi-baris adalah jalan utama; halaman ini cadangan
 * sekaligus tujuan tautan <noscript>.
 */
class KonfirmasiHapusController extends Controller
{
    public function __invoke(Request $request): View
    {
        $aksi = (string) $request->query('aksi', '/panel');
        $kembali = (string) $request->query('kembali', '/panel');

        if (! str_starts_with($aksi, '/panel/')) {
            $aksi = '/panel';
        }

        if (! str_starts_with($kembali, '/')) {
            $kembali = '/panel';
        }

        return view('panel.konfirmasi-hapus', [
            'aksi' => $aksi,
            'kembali' => $kembali,
            'judul' => (string) $request->query('judul', 'Hapus data ini?'),
            'deskripsi' => (string) $request->query('deskripsi', ''),
        ]);
    }
}
