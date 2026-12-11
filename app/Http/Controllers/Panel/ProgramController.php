<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Panel\ProgramRequest;
use App\Models\Program;
use App\Models\SyaratBerkas;
use App\Support\InteraksiTabel;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgramController extends Controller
{
    use AuthorizesRequests, InteraksiTabel;

    public function index(Request $request): View
    {
        $query = $this->queryTabel($request, Program::query(), ['nama', 'kode'], ['nama', 'kode', 'tanggal_mulai', 'created_at'], 'created_at');

        // has() = kunci ada walau nilainya "0"; whitelist menolak ''/sampah.
        if ($request->has('aktif') && in_array($request->query('aktif'), ['0', '1'], true)) {
            $query->where('is_aktif', $request->query('aktif') === '1');
        }

        return view('panel.program.index', [
            'programs' => $query->paginate($this->perHalaman($request))->withQueryString(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Program::class);

        return view('panel.program.form');
    }

    public function store(ProgramRequest $request): RedirectResponse
    {
        $program = Program::create($request->validated());
        $this->simpanBerkas($program, $request->validated('berkas_rows', []));

        activity()->performedOn($program)->log('membuat program');
        activity()->performedOn($program)->log('mengubah daftar berkas program');

        return redirect()->route('panel.program.index')->with('sukses', 'Program '.$program->nama.' berhasil dibuat.');
    }

    public function edit(Program $program): View
    {
        $this->authorize('update', $program);

        return view('panel.program.form', compact('program'));
    }

    public function update(ProgramRequest $request, Program $program): RedirectResponse
    {
        $program->update($request->validated());
        $this->simpanBerkas($program, $request->validated('berkas_rows', []));

        activity()->performedOn($program)->log('mengubah program');
        activity()->performedOn($program)->log('mengubah daftar berkas program');

        return redirect()->route('panel.program.index')->with('sukses', 'Program '.$program->nama.' berhasil diperbarui.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        $this->authorize('delete', $program);

        // Cek eksplisit (tidak bergantung pada penegakan FK per driver DB).
        if ($program->pengajuans()->exists()) {
            return back()->with('galat', 'Program tidak bisa dihapus karena masih memiliki data pengajuan.');
        }

        try {
            $program->delete();
            activity()->performedOn($program)->log('menghapus program');

            return redirect()->route('panel.program.index')->with('sukses', 'Program '.$program->nama.' berhasil dihapus.');
        } catch (QueryException) {
            return back()->with('galat', 'Program tidak bisa dihapus karena masih memiliki data pengajuan.');
        }
    }

    /** @param array<int, array<string, mixed>> $baris */
    private function simpanBerkas(Program $program, array $baris): void
    {
        $tersimpan = [];

        foreach (array_values($baris) as $urutan => $b) {
            if (! empty($b['hapus'])) {
                if (! empty($b['id'])) {
                    SyaratBerkas::where('id', (int) $b['id'])->where('program_id', $program->id)->delete();
                }

                continue;
            }

            $row = ! empty($b['id'])
                ? SyaratBerkas::where('id', (int) $b['id'])->where('program_id', $program->id)->first()
                : new SyaratBerkas(['program_id' => $program->id]);

            if ($row === null) {
                continue;
            }

            $row->fill([
                'nama' => trim((string) ($b['nama'] ?? '')),
                'wajib' => ! empty($b['wajib']),
                'jenis_berkas' => (string) ($b['jenis_berkas'] ?? SyaratBerkas::JENIS_DOKUMEN_ATAU_GAMBAR),
                'keterangan' => ($b['keterangan'] ?? null) !== null && trim((string) $b['keterangan']) !== '' ? trim((string) $b['keterangan']) : null,
                'urutan' => $urutan,
            ])->save();
            $tersimpan[] = $row->id;
        }

        // Baris yang hilang dari kiriman (dihapus di klien) ikut terhapus.
        $program->syaratBerkas()->whereNotIn('id', $tersimpan)->delete();
    }
}
