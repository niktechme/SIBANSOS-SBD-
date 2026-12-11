<?php

namespace App\Http\Controllers\Portal;

use App\Enums\StatusPengajuan;
use App\Http\Controllers\Controller;
use App\Http\Requests\Portal\PengajuanStoreRequest;
use App\Http\Requests\Portal\PerbaikiRequest;
use App\Models\BerkasPengajuan;
use App\Models\Pengajuan;
use App\Models\Program;
use App\Models\RiwayatStatus;
use App\Models\SyaratBerkas;
use App\Models\User;
use App\Services\CegahGanda;
use App\Services\NomorPengajuan;
use App\Support\NikHelper;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PengajuanPublikController extends Controller
{
    use AuthorizesRequests;

    public function create(Request $request): View
    {
        $this->authorize('create', Pengajuan::class);

        $programs = Program::where('is_aktif', true)->with('syaratBerkas')->orderBy('nama')->get();
        $langkahAwal = 1;
        foreach (array_keys(session('errors')?->toArray() ?? []) as $kunci) {
            if (str_starts_with($kunci, 'berkas.')) {
                $langkahAwal = max($langkahAwal, 3);
            } elseif ($kunci === 'program_id') {
                $langkahAwal = max($langkahAwal, 2);
            } elseif ($kunci === 'pernyataan') {
                $langkahAwal = 4;
            }
        }

        $programDipilih = old('program_id')
            ? Program::find(old('program_id'))
            : ($request->filled('program')
                ? Program::where('kode', $request->query('program'))->where('is_aktif', true)->first()
                : null);

        return view('portal.pengajuan-buat', [
            'programs' => $programs,
            'grupBerkas' => $programs->mapWithKeys(fn (Program $p): array => [$p->id => $p->syaratBerkas])->all(),
            'dokumen' => $programs->mapWithKeys(fn (Program $p): array => [$p->id => $p->syaratBerkas->map(fn ($r): array => [
                'id' => $r->id,
                'nama' => $r->nama,
                'wajib' => $r->wajib,
                'bolehPdf' => $r->jenis_berkas !== SyaratBerkas::JENIS_GAMBAR_SAJA,
            ])->all()])->all(),
            'namaDok' => $programs->flatMap(fn (Program $p) => $p->syaratBerkas)->mapWithKeys(fn ($r): array => [$r->id => $r->nama])->all(),
            'langkahAwal' => $langkahAwal,
            'programDipilih' => $programDipilih,
            'bentrokProgram' => $this->petaBentrokSaya($request->user(), $programs),
        ]);
    }

    /**
     * Program yang pasti ditolak aturan ganda untuk riwayat akun ini.
     * Petunjuk UX saja; penegakan otoritatif (berbasis NIK) di store().
     *
     * @return array<int, string> program_id => alasan
     */
    private function petaBentrokSaya(User $user, Collection $programs): array
    {
        $aktif = Pengajuan::with('program')
            ->where('user_id', $user->id)
            ->whereIn('status', StatusPengajuan::nilaiAktif())
            ->latest('id')
            ->get();

        $peta = [];

        foreach ($programs as $program) {
            $pemilik = $aktif->first(
                fn (Pengajuan $a): bool => $a->program_id === $program->id
                    || ($program->kelompok_bantuan !== null && $program->kelompok_bantuan !== ''
                        && $a->program->kelompok_bantuan === $program->kelompok_bantuan
                        && CegahGanda::tumpangTindih(
                            $program->tanggal_mulai, $program->tanggal_selesai,
                            $a->program->tanggal_mulai, $a->program->tanggal_selesai
                        ))
            );

            if ($pemilik !== null) {
                $peta[$program->id] = $pemilik->program_id === $program->id
                    ? 'Anda sudah punya pengajuan aktif di program ini.'
                    : 'Bentrok dengan pengajuan aktif Anda di '.$pemilik->program->nama.'.';
            }
        }

        return $peta;
    }

    public function store(PengajuanStoreRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $pengajuan = DB::transaction(function () use ($data, $request): Pengajuan {
            $program = Program::findOrFail($data['program_id']);

            // Penegakan tunggal di dalam transaksi terkunci: cek dan simpan
            // atomik sehingga dua kirim bersamaan tidak lolos keduanya.
            $bentrok = CegahGanda::bentrok($program, NikHelper::indeks($data['nik']), true);

            if ($bentrok !== null) {
                $this->tolakGanda($request, $program, $bentrok);
            }

            $pengajuan = Pengajuan::create([
                'user_id' => $request->user()->id,
                'program_id' => $data['program_id'],
                'nama_lengkap' => $data['nama_lengkap'],
                'nik' => $data['nik'],
                'nik_terakhir' => NikHelper::akhir($data['nik']),
                'no_kk' => $data['no_kk'] ?? null,
                'tempat_lahir' => $data['tempat_lahir'] ?? null,
                'tanggal_lahir' => $data['tanggal_lahir'] ?? null,
                'alamat' => $data['alamat'],
                'desa' => $data['desa'],
                'kecamatan' => $data['kecamatan'],
                'no_hp' => $data['no_hp'],
                'anggota_keluarga' => $data['anggota_keluarga'],
                'penghasilan_bulanan' => $data['penghasilan_bulanan'] ?? null,
                'alasan' => $data['alasan'] ?? null,
                'status' => StatusPengajuan::Diajukan,
            ]);

            NomorPengajuan::tetapkan($pengajuan);

            $barisBerkas = $pengajuan->program->syaratBerkas->keyBy('id');

            foreach ((array) ($data['berkas'] ?? []) as $kunci => $file) {
                $baris = $barisBerkas->get((int) $kunci);

                if ($file === null || $baris === null) {
                    continue;
                }

                $path = $file->storeAs(
                    $pengajuan->id,
                    'syarat-'.$baris->id.'.'.$file->getClientOriginalExtension(),
                    'berkas'
                );

                BerkasPengajuan::create([
                    'pengajuan_id' => $pengajuan->id,
                    'syarat_berkas_id' => $baris->id,
                    'jenis' => $baris->nama,
                    'nama_file' => $file->getClientOriginalName(),
                    'path' => $path,
                    'mime' => $file->getMimeType(),
                    'ukuran_byte' => $file->getSize(),
                ]);
            }

            RiwayatStatus::create([
                'pengajuan_id' => $pengajuan->id,
                'dari_status' => null,
                'ke_status' => StatusPengajuan::Diajukan,
                'user_id' => $request->user()->id,
                'catatan' => 'Pengajuan dibuat pemohon.',
            ]);

            activity()->performedOn($pengajuan)->log('membuat pengajuan');

            return $pengajuan;
        });

        return redirect()
            ->route('pengajuan.lihat', $pengajuan)
            ->with('sukses', 'Pengajuan terkirim dengan nomor '.$pengajuan->nomor.'. Simpan nomor ini untuk memantau status.');
    }

    /**
     * Tolak pengajuan ganda: catat di log (tanpa NIK) lalu gagalkan
     * validasi pada program_id. Nomor bentrok hanya disebut bila milik
     * pengguna yang sedang login.
     */
    private function tolakGanda(Request $request, Program $program, Pengajuan $bentrok): never
    {
        $sama = $bentrok->program_id === $program->id;
        $milikSendiri = $bentrok->user_id === $request->user()->id;

        $pesan = $sama
            ? 'Anda sudah punya pengajuan aktif untuk program ini. Pantau statusnya di Pengajuan Saya.'
            : 'Anda sudah punya pengajuan aktif di program sejenis ('.$bentrok->program->nama.'). Tunggu keputusannya dulu.';

        if ($milikSendiri) {
            $pesan .= ' Nomor pengajuan Anda: '.$bentrok->nomor.'.';
        }

        activity()
            ->performedOn($program)
            ->withProperties([
                'program_kode' => $program->kode,
                'jenis' => $sama ? 'program-sama' : 'sekelompok',
                'milik_sendiri' => $milikSendiri,
            ])
            ->log('pengajuan ganda ditolak untuk program '.$program->kode);

        throw ValidationException::withMessages(['program_id' => $pesan]);
    }

    public function milik(): View
    {
        $this->authorize('viewAny', Pengajuan::class);

        return view('portal.pengajuan-milik', [
            'pengajuans' => Pengajuan::with('program')
                ->where('user_id', request()->user()->id)
                ->latest()
                ->paginate(10),
        ]);
    }

    public function lihat(Pengajuan $pengajuan): View
    {
        $this->authorize('view', $pengajuan);
        $pengajuan->loadMissing(['program', 'berkas', 'riwayat.user']);

        return view('portal.pengajuan-lihat', compact('pengajuan'));
    }

    public function perbaiki(Pengajuan $pengajuan): View
    {
        abort_unless(
            $pengajuan->user_id === request()->user()->id
                && $pengajuan->status === StatusPengajuan::PerluPerbaikan,
            403
        );

        $pengajuan->loadMissing(['program.syaratBerkas', 'berkasAktif', 'riwayat.user']);

        $catatan = $pengajuan->riwayat
            ->where('ke_status.value', StatusPengajuan::PerluPerbaikan->value)
            ->last()?->catatan;

        return view('portal.pengajuan-perbaiki', [
            'pengajuan' => $pengajuan,
            'catatanPetugas' => $catatan,
            'namaDok' => $pengajuan->program->syaratBerkas->mapWithKeys(fn ($r): array => [$r->id => $r->nama])->all(),
        ]);
    }

    public function kirimPerbaikan(PerbaikiRequest $request, Pengajuan $pengajuan): RedirectResponse
    {
        abort_unless(
            $pengajuan->user_id === $request->user()->id
                && $pengajuan->status === StatusPengajuan::PerluPerbaikan,
            403
        );

        $data = $request->validated();
        $pengajuan->loadMissing('program.syaratBerkas');

        $teks = ['nama_lengkap' => 'Nama lengkap', 'no_hp' => 'No. HP', 'alamat' => 'Alamat', 'desa' => 'Desa', 'kecamatan' => 'Kecamatan', 'anggota_keluarga' => 'Anggota keluarga', 'penghasilan_bulanan' => 'Penghasilan', 'alasan' => 'Alasan'];
        $berubah = [];

        foreach ($teks as $kolom => $label) {
            $baru = $data[$kolom] ?? null;
            $lama = $pengajuan->getAttribute($kolom);

            if ((string) ($baru ?? '') !== (string) ($lama ?? '')) {
                $pengajuan->setAttribute($kolom, $baru);
                $berubah[] = $label;
            }
        }

        $adaBerkasBaru = collect((array) ($data['berkas'] ?? []))->filter()->isNotEmpty();

        if ($berubah === [] && ! $adaBerkasBaru) {
            return back()->with('galat', 'Belum ada perubahan. Ubah data atau berkas dulu sebelum mengirim perbaikan.')->withInput();
        }

        DB::transaction(function () use ($data, $request, $pengajuan, &$berubah): void {
            $aktif = $pengajuan->berkasAktif()->get();

            foreach ($pengajuan->program->syaratBerkas as $baris) {
                $file = $data['berkas'][$baris->id] ?? null;

                if ($file === null) {
                    continue;
                }

                foreach ($aktif as $lama) {
                    $cocok = ($lama->syarat_berkas_id !== null && (int) $lama->syarat_berkas_id === (int) $baris->id)
                        || ($lama->syarat_berkas_id === null && $lama->jenis === $baris->nama);

                    if ($cocok && $lama->diganti_pada === null) {
                        $lama->update(['diganti_pada' => now()]);
                    }
                }

                $path = $file->storeAs(
                    $pengajuan->id,
                    'syarat-'.$baris->id.'-'.now()->format('YmdHis').'.'.$file->getClientOriginalExtension(),
                    'berkas'
                );

                BerkasPengajuan::create([
                    'pengajuan_id' => $pengajuan->id,
                    'syarat_berkas_id' => $baris->id,
                    'jenis' => $baris->nama,
                    'nama_file' => $file->getClientOriginalName(),
                    'path' => $path,
                    'mime' => $file->getMimeType(),
                    'ukuran_byte' => $file->getSize(),
                ]);

                $berubah[] = 'berkas '.$baris->nama;
            }

            $pengajuan->status = StatusPengajuan::DalamVerifikasi;
            $pengajuan->save();

            RiwayatStatus::create([
                'pengajuan_id' => $pengajuan->id,
                'dari_status' => StatusPengajuan::PerluPerbaikan,
                'ke_status' => StatusPengajuan::DalamVerifikasi,
                'user_id' => $request->user()->id,
                'catatan' => 'Perbaikan oleh pemohon: '.implode(', ', array_unique($berubah)).'.',
            ]);

            activity()->performedOn($pengajuan)->log('mengirim perbaikan pengajuan');
        });

        return redirect()
            ->route('pengajuan.lihat', $pengajuan)
            ->with('sukses', 'Perbaikan terkirim. Pengajuan kembali dalam verifikasi petugas.');
    }
}
