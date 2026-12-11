<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\InformasiRequest;
use App\Models\InformasiPelayanan;
use App\Models\Program;
use App\Support\InteraksiTabel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class InformasiController extends Controller
{
    use InteraksiTabel;

    public function index(Request $request): View
    {
        $query = $this->queryTabel(
            $request,
            InformasiPelayanan::query()->with('program'),
            ['judul'],
            ['judul', 'tanggal_tayang', 'created_at'],
            'created_at'
        );

        if ($request->filled('jenis') && in_array($request->query('jenis'), InformasiPelayanan::daftarJenis(), true)) {
            $query->where('jenis', $request->query('jenis'));
        }

        if ($request->filled('status') && in_array($request->query('status'), ['tayang', 'terjadwal', 'draf', 'berakhir'], true)) {
            $status = (string) $request->query('status');
            $hariIni = now()->toDateString();
            $query->where(function ($q) use ($status, $hariIni): void {
                match ($status) {
                    'draf' => $q->where('diterbitkan', false),
                    'terjadwal' => $q->where('diterbitkan', true)->whereDate('tanggal_tayang', '>', $hariIni),
                    'berakhir' => $q->whereDate('tanggal_berakhir', '<', $hariIni),
                    default => $q->where('diterbitkan', true)->whereDate('tanggal_tayang', '<=', $hariIni)
                        ->where(fn ($w) => $w->whereNull('tanggal_berakhir')->orWhereDate('tanggal_berakhir', '>=', $hariIni)),
                };
            });
        }

        return view('panel.informasi.index', [
            'informasis' => $query->paginate($this->perHalaman($request))->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('panel.informasi.form', ['programs' => Program::orderBy('nama')->get()]);
    }

    public function store(InformasiRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->slugUnik($data['judul']);
        $data['dibuat_oleh'] = $request->user()->id;

        $informasi = InformasiPelayanan::create($data);

        activity()->performedOn($informasi)->log('membuat informasi');

        return redirect()->route('panel.informasi.index')->with('sukses', 'Informasi "'.$informasi->judul.'" berhasil dibuat.');
    }

    public function edit(InformasiPelayanan $informasi): View
    {
        return view('panel.informasi.form', [
            'informasi' => $informasi,
            'programs' => Program::orderBy('nama')->get(),
        ]);
    }

    public function update(InformasiRequest $request, InformasiPelayanan $informasi): RedirectResponse
    {
        // Slug stabil agar tautan publik tidak putus.
        $informasi->update($request->validated());

        activity()->performedOn($informasi)->log('mengubah informasi');

        return redirect()->route('panel.informasi.index')->with('sukses', 'Informasi "'.$informasi->judul.'" berhasil diperbarui.');
    }

    public function destroy(InformasiPelayanan $informasi): RedirectResponse
    {
        $judul = $informasi->judul;
        $informasi->delete();

        activity()->performedOn($informasi)->log('menghapus informasi');

        return redirect()->route('panel.informasi.index')->with('sukses', 'Informasi "'.$judul.'" berhasil dihapus.');
    }

    private function slugUnik(string $judul, ?int $kecualiId = null): string
    {
        $dasar = Str::slug($judul) ?: 'informasi';
        $slug = $dasar;
        $i = 2;

        while (InformasiPelayanan::where('slug', $slug)->when($kecualiId, fn ($q) => $q->where('id', '!=', $kecualiId))->exists()) {
            $slug = $dasar.'-'.$i++;
        }

        return $slug;
    }
}
