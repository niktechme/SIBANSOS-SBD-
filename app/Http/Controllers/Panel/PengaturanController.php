<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\PengaturanRequest;
use App\Support\Pengaturan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    public function index(Request $request): View
    {
        $tab = (string) $request->query('tab', 'identitas');

        if (! array_key_exists($tab, Pengaturan::TAB)) {
            $tab = 'identitas';
        }

        $logoPath = Pengaturan::mentah('instansi.logo');

        return view('panel.pengaturan.index', [
            'tab' => $tab,
            'nilai' => Pengaturan::semua(),
            'logoUrl' => Pengaturan::logoUrl(),
            // Peringatan hanya bila berkas logo benar-benar tidak terjangkau
            // web (tautan storage putus ATAU belum dibuat). file_exists
            // mengikuti symlink sehingga salinan direktori biasa pun lolos.
            'storageTertaut' => $logoPath === null || $logoPath === ''
                || file_exists(public_path('storage/'.str_replace('\\', '/', $logoPath))),
        ]);
    }

    public function update(PengaturanRequest $request): RedirectResponse
    {
        $tab = (string) $request->validated('tab');
        $berubah = [];

        foreach (Pengaturan::TAB_KUNCI[$tab] as $kunci) {
            if ($kunci === 'instansi.logo') {
                continue;
            }

            $baru = $this->nilaiBaru($request, $kunci);
            $lama = Pengaturan::mentah($kunci);

            if ($baru !== $lama) {
                Pengaturan::set($kunci, $baru);
                $berubah[] = [$kunci, $lama, $baru];
            }
        }

        if ($tab === 'identitas' && $request->hasFile('logo')) {
            $berubah[] = $this->simpanLogo($request);
        }

        Pengaturan::flush();

        foreach ($berubah as [$kunci, $lama, $baru]) {
            activity()->withProperties(['kunci' => $kunci, 'lama' => $lama, 'baru' => $baru])
                ->log('mengubah pengaturan '.$kunci.' dari "'.$this->ringkas($lama).'" menjadi "'.$this->ringkas($baru).'"');
        }

        return redirect()
            ->route('panel.pengaturan.index', ['tab' => $tab])
            ->with('sukses', 'Pengaturan '.Pengaturan::TAB[$tab].' berhasil disimpan.');
    }

    public function hapusLogo(): RedirectResponse
    {
        $lama = Pengaturan::mentah('instansi.logo');

        if ($lama !== null && $lama !== '') {
            Storage::disk('public')->delete($lama);
        }

        Pengaturan::set('instansi.logo', null);
        Pengaturan::flush();

        activity()->withProperties(['kunci' => 'instansi.logo', 'lama' => $lama, 'baru' => null])
            ->log('menghapus logo instansi (kembali ke logo bawaan)');

        return redirect()
            ->route('panel.pengaturan.index', ['tab' => 'identitas'])
            ->with('sukses', 'Logo dihapus. Kembali memakai logo bawaan.');
    }

    private function nilaiBaru(PengaturanRequest $request, string $kunci): ?string
    {
        $input = Pengaturan::INPUT[$kunci];

        if ($kunci === 'registrasi.buka') {
            return $request->boolean($input) ? '1' : '0';
        }

        $nilai = $request->validated($input);

        if ($nilai === null) {
            return null;
        }

        $teks = trim((string) $nilai);

        return $teks === '' ? null : $teks;
    }

    /** @return array{0: string, 1: ?string, 2: ?string} */
    private function simpanLogo(PengaturanRequest $request): array
    {
        $file = $request->file('logo');
        $lama = Pengaturan::mentah('instansi.logo');

        if ($lama !== null && $lama !== '') {
            Storage::disk('public')->delete($lama);
        }

        $baru = $file->storeAs('logo', 'logo.'.$file->getClientOriginalExtension(), 'public');
        Pengaturan::set('instansi.logo', $baru);

        return ['instansi.logo', $lama, $baru];
    }

    private function ringkas(?string $nilai): string
    {
        if ($nilai === null || $nilai === '') {
            return 'kosong';
        }

        return mb_strimwidth($nilai, 0, 60, '…');
    }
}
