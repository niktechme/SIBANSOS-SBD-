<?php

namespace App\Http\Controllers\Panel;

use App\Enums\StatusPengajuan;
use App\Exports\LaporanPengajuanExport;
use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Models\Program;
use App\Support\InteraksiTabel;
use App\Support\Pengaturan;
use App\Support\Tanggal;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class LaporanController extends Controller
{
    use InteraksiTabel;

    public const BATAS_EKSPOR = 5000;

    private function parseTanggal(?string $nilai): ?Carbon
    {
        $nilai = trim((string) $nilai);

        foreach (['d/m/Y', 'Y-m-d'] as $format) {
            try {
                $tanggal = Carbon::createFromFormat($format, $nilai);
            } catch (\Exception) {
                continue;
            }

            // Tolak luapan (mis. 31/02) via perbandingan ulang ketat.
            if ($tanggal && $tanggal->format($format) === $nilai) {
                return $tanggal;
            }
        }

        return null;
    }

    /**
     * @return array{0: Carbon, 1: Carbon, 2: ?string} [dari, sampai, galat]
     */
    private function rentang(Request $request): array
    {
        $kini = now();

        $pintas = (string) $request->query('pintas', '');
        if ($pintas === 'bulan_ini') {
            return [$kini->copy()->startOfMonth(), $kini->copy()->endOfMonth(), null];
        }

        if ($pintas === '3_bulan') {
            return [$kini->copy()->subMonths(3)->startOfDay(), $kini->copy()->endOfDay(), null];
        }

        if ($pintas === 'tahun_ini' || (! $request->filled('dari') && ! $request->filled('sampai'))) {
            return [$kini->copy()->startOfYear(), $kini->copy()->endOfYear(), null];
        }

        $dari = $this->parseTanggal($request->query('dari'));
        $sampai = $this->parseTanggal($request->query('sampai'));

        if ($dari === null || $sampai === null) {
            return [$kini->copy()->startOfYear(), $kini->copy()->endOfYear(), 'Tanggal tidak valid (pakai dd/mm/yyyy), dipakai tahun berjalan.'];
        }

        $dari->startOfDay();
        $sampai->endOfDay();

        if ($sampai->lt($dari)) {
            return [$kini->copy()->startOfYear(), $kini->copy()->endOfYear(), 'Tanggal sampai tidak boleh sebelum tanggal dari, dipakai tahun berjalan.'];
        }

        if ($sampai->gt($dari->copy()->addYears(5))) {
            return [$kini->copy()->startOfYear(), $kini->copy()->endOfYear(), 'Rentang maksimal 5 tahun, dipakai tahun berjalan.'];
        }

        return [$dari, $sampai, null];
    }

    /** @return Builder<Pengajuan> */
    private function queryLaporan(Request $request, Carbon $dari, Carbon $sampai): Builder
    {
        $query = Pengajuan::query()->with(['program', 'riwayat.user'])
            ->whereDate('created_at', '>=', $dari->toDateString())
            ->whereDate('created_at', '<=', $sampai->toDateString());

        if ($request->filled('program_id') && ctype_digit((string) $request->query('program_id')) && (int) $request->query('program_id') > 0) {
            $query->where('program_id', (int) $request->query('program_id'));
        }

        if ($request->filled('status') && in_array($request->query('status'), StatusPengajuan::nilai(), true)) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('cari')) {
            $kata = trim((string) $request->query('cari'));
            $query->where(fn (Builder $b) => $b->where('nomor', 'like', '%'.$kata.'%')->orWhere('nama_lengkap', 'like', '%'.$kata.'%'));
        }

        return $query->latest();
    }

    /** @return array<string, mixed> */
    private function ringkasan(Collection $pengajuans): array
    {
        $total = $pengajuans->count();
        $perStatus = [];
        foreach (StatusPengajuan::cases() as $s) {
            $jumlah = $pengajuans->where('status.value', $s->value)->count();
            $perStatus[$s->value] = [
                'label' => $s->label(),
                'jumlah' => $jumlah,
                'persen' => $total > 0 ? round($jumlah / $total * 100, 1) : 0,
            ];
        }

        $diputus = $pengajuans->filter(fn (Pengajuan $p): bool => in_array($p->status->value, ['disetujui', 'ditolak'], true));
        $rata = null;
        if ($diputus->isNotEmpty()) {
            // Masuk -> keputusan: urutan BENAR (Carbon 3 diffInDays bertanda).
            $rata = round($diputus->avg(fn (Pengajuan $p): int => (int) $p->created_at->diffInDays($p->keputusanFinal()?->created_at ?? $p->created_at)), 1);
        }

        $diputusJumlah = $diputus->count();
        $setujuJumlah = $pengajuans->where('status.value', StatusPengajuan::Disetujui->value)->count();
        $tingkat = $diputusJumlah > 0 ? round($setujuJumlah / $diputusJumlah * 100, 1) : null;

        return [
            'total' => $total,
            'perStatus' => $perStatus,
            'rataHari' => $rata,
            'tingkat' => $tingkat,
            'setujuJumlah' => $setujuJumlah,
            'diputusJumlah' => $diputusJumlah,
        ];
    }

    private function namaBerkas(Request $request, string $ekstensi): string
    {
        return 'laporan-pengajuan-'.now()->format('Ymd-His').'.'.$ekstensi;
    }

    /**
     * Path berkas logo untuk kop PDF, atau null bila memakai logo bawaan.
     */
    private function logoLaporan(): ?string
    {
        return Pengaturan::logoPdf();
    }

    private function deskripsiFilter(Request $request, Carbon $dari, Carbon $sampai): string
    {
        $program = $request->filled('program_id')
            ? (Program::find((int) $request->query('program_id'))?->nama ?? '—')
            : 'semua';

        return 'periode '.Tanggal::tgl($dari).' – '.Tanggal::tgl($sampai)
            .', program '.$program
            .', status '.($request->query('status', 'semua'));
    }

    public function index(Request $request): View
    {
        [$dari, $sampai, $galat] = $this->rentang($request);

        $semua = $this->queryLaporan($request, $dari, $sampai)->limit(self::BATAS_EKSPOR + 1)->get();

        $pintasAktif = in_array($request->query('pintas'), ['bulan_ini', '3_bulan', 'tahun_ini'], true)
            ? $request->query('pintas')
            : ((! $request->filled('dari') && ! $request->filled('sampai')) ? 'tahun_ini' : null);

        return view('panel.laporan.index', [
            'pengajuans' => $this->queryLaporan($request, $dari, $sampai)->paginate($this->perHalaman($request))->withQueryString(),
            'programs' => Program::orderBy('nama')->get(),
            'ringkasan' => $this->ringkasan($semua->take(self::BATAS_EKSPOR)),
            'dari' => $dari,
            'sampai' => $sampai,
            'pintasAktif' => $pintasAktif,
            'galatTanggal' => $galat,
        ]);
    }

    public function pdf(Request $request): Response
    {
        [$dari, $sampai] = $this->rentang($request);
        $pengajuans = $this->queryLaporan($request, $dari, $sampai)->limit(self::BATAS_EKSPOR + 1)->get();

        if ($pengajuans->count() > self::BATAS_EKSPOR) {
            return redirect()->route('panel.laporan.index', $request->query())
                ->with('galat', 'Hasil '.number_format($pengajuans->count(), 0, ',', '.').' baris melebihi batas '.self::BATAS_EKSPOR.'. Sempitkan filter tanggal, program, atau status.');
        }

        activity()->log('mengunduh laporan PDF ('.$this->deskripsiFilter($request, $dari, $sampai).')');

        return Pdf::loadView('panel.laporan.pdf', [
            'pengajuans' => $pengajuans,
            'ringkasan' => $this->ringkasan($pengajuans),
            'deskripsiFilter' => $this->deskripsiFilter($request, $dari, $sampai),
            'logoPath' => $this->logoLaporan(),
        ])->setPaper('a4', 'landscape')->download($this->namaBerkas($request, 'pdf'));
    }

    public function excel(Request $request): BinaryFileResponse|RedirectResponse
    {
        [$dari, $sampai] = $this->rentang($request);
        $pengajuans = $this->queryLaporan($request, $dari, $sampai)->limit(self::BATAS_EKSPOR + 1)->get();

        if ($pengajuans->count() > self::BATAS_EKSPOR) {
            return redirect()->route('panel.laporan.index', $request->query())
                ->with('galat', 'Hasil '.number_format($pengajuans->count(), 0, ',', '.').' baris melebihi batas '.self::BATAS_EKSPOR.'. Sempitkan filter tanggal, program, atau status.');
        }

        activity()->log('mengunduh laporan Excel ('.$this->deskripsiFilter($request, $dari, $sampai).')');

        return Excel::download(
            new LaporanPengajuanExport($pengajuans, $this->ringkasan($pengajuans), $this->deskripsiFilter($request, $dari, $sampai), $request->user()->hasRole('Administrator')),
            $this->namaBerkas($request, 'xlsx')
        );
    }

    public function cetak(Request $request): SymfonyResponse
    {
        [$dari, $sampai] = $this->rentang($request);

        activity()->log('mencetak laporan ('.$this->deskripsiFilter($request, $dari, $sampai).')');

        return response('', SymfonyResponse::HTTP_NO_CONTENT);
    }
}
