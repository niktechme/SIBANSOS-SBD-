<?php

namespace App\Http\Controllers\Panel;

use App\Enums\StatusPengajuan;
use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\UbahStatusRequest;
use App\Models\PenerimaBantuan;
use App\Models\Pengajuan;
use App\Models\Program;
use App\Models\RiwayatStatus;
use App\Services\CegahGanda;
use App\Support\InteraksiTabel;
use App\Support\TransisiStatus;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PengajuanController extends Controller
{
    use AuthorizesRequests, InteraksiTabel;

    public const TAB_DITINDAK = ['diajukan', 'dalam_verifikasi', 'perlu_perbaikan'];

    public function index(Request $request): View
    {
        Gate::authorize('pengajuan.kelola');

        // Tab adalah SATU-SATUNYA filter status (?status=...). Tidak ada
        // parameter status ganda; pencarian + program berlaku di dalam tab.
        $tab = (string) $request->query('status', 'ditindak');
        $tabValid = ['ditindak', 'semua', ...StatusPengajuan::nilai()];
        $tab = in_array($tab, $tabValid, true) ? $tab : 'ditindak';

        $dasar = $this->queryTabel($request, Pengajuan::query()->with('program'), ['nomor', 'nama_lengkap'], ['nomor', 'nama_lengkap', 'created_at'], null);

        if ($request->filled('program_id') && ctype_digit((string) $request->query('program_id')) && (int) $request->query('program_id') > 0) {
            $dasar->where('program_id', (int) $request->query('program_id'));
        }

        // Jumlah tiap tab dihitung dengan pencarian + program yang aktif.
        $jumlah = [
            'ditindak' => (clone $dasar)->whereIn('status', self::TAB_DITINDAK)->count(),
            'semua' => (clone $dasar)->count(),
        ];
        foreach (StatusPengajuan::cases() as $s) {
            $jumlah[$s->value] = (clone $dasar)->where('status', $s->value)->count();
        }

        if ($tab === 'ditindak') {
            $dasar->whereIn('status', self::TAB_DITINDAK)->oldest();
        } elseif ($tab === 'semua') {
            $dasar->latest();
        } else {
            $dasar->where('status', $tab)->latest();
        }

        // Sortir kolom dari th-sort menimpa urutan bawaan tab.
        if ($request->filled('sortir')) {
            $dasar->reorder();
            $this->queryTabel($request, $dasar, [], ['nomor', 'nama_lengkap', 'created_at'], 'created_at');
        }

        $pengajuans = $dasar->paginate($this->perHalaman($request))->withQueryString();

        return view('panel.pengajuan.index', [
            'pengajuans' => $pengajuans,
            'programs' => Program::orderBy('nama')->get(),
            'tab' => $tab,
            'jumlah' => $jumlah,
            'ganda' => CegahGanda::petaUntuk($pengajuans->getCollection()),
        ]);
    }

    public function show(Pengajuan $pengajuan): View
    {
        $this->authorize('view', $pengajuan);
        Gate::authorize('pengajuan.kelola');

        $pengajuan->loadMissing(['program', 'user', 'berkasAktif', 'berkasRiwayat', 'riwayat.user', 'penerima']);

        return view('panel.pengajuan.show', [
            'pengajuan' => $pengajuan,
            'transisi' => TransisiStatus::dari($pengajuan->status),
            'ganda' => CegahGanda::terkait($pengajuan),
        ]);
    }

    public function ubahStatus(UbahStatusRequest $request, Pengajuan $pengajuan): RedirectResponse
    {
        $ke = StatusPengajuan::from($request->validated('ke_status'));
        $catatan = $request->validated('catatan');

        DB::transaction(function () use ($request, $pengajuan, $ke, $catatan): void {
            // Kunci baris + baca ulang: dua petugas yang bekerja bersamaan
            // tidak saling menimpa (MySQL; SQLite mengabaikan kunci).
            $segar = Pengajuan::whereKey($pengajuan->id)->lockForUpdate()->firstOrFail();

            // Buka kembali status final hanya untuk Administrator, sama
            // seperti UbahStatusRequest; TransisiStatus::dari() untuk
            // status final memang kosong.
            $bukaFinal = in_array($segar->status, [StatusPengajuan::Ditolak, StatusPengajuan::Disetujui], true)
                && $ke === StatusPengajuan::DalamVerifikasi
                && $request->user()->hasRole('Administrator');

            if (! $bukaFinal && ! in_array($ke, TransisiStatus::dari($segar->status), true)) {
                throw ValidationException::withMessages([
                    'ke_status' => 'Status pengajuan ini baru saja diubah (sekarang: '.$segar->status->label().'). Muat ulang halaman sebelum mengubah lagi.',
                ]);
            }

            $dari = $segar->status;
            $segar->update(['status' => $ke]);

            RiwayatStatus::create([
                'pengajuan_id' => $segar->id,
                'dari_status' => $dari->value,
                'ke_status' => $ke->value,
                'user_id' => $request->user()->id,
                'catatan' => $catatan,
            ]);

            if ($ke === StatusPengajuan::Disetujui) {
                // Sinkron: yang disetujui selalu punya baris penerima.
                PenerimaBantuan::firstOrCreate(
                    ['pengajuan_id' => $segar->id],
                    [
                        'program_id' => $segar->program_id,
                        'periode' => now()->format('Y'),
                        'ditetapkan_oleh' => $request->user()->id,
                    ]
                );
            } elseif ($dari === StatusPengajuan::Disetujui) {
                // Dibuka kembali dari final: arsipkan penerima turunan
                // dalam transaksi yang sama (pembatalan lewat status).
                $segar->penerima?->delete();
            }

            activity()->performedOn($segar)->log('status '.$dari->value.' menjadi '.$ke->value);
        });

        return redirect()->route('panel.pengajuan.show', $pengajuan)->with('sukses', 'Status pengajuan diubah menjadi '.$ke->label().'.');
    }

    public function destroy(Pengajuan $pengajuan): RedirectResponse
    {
        $this->authorize('delete', $pengajuan);

        $pengajuan->penerima?->delete();
        $pengajuan->delete();
        activity()->performedOn($pengajuan)->log('menghapus pengajuan');

        return redirect()->route('panel.pengajuan.index')->with('sukses', 'Pengajuan '.$pengajuan->nomor.' berhasil dihapus.');
    }
}
