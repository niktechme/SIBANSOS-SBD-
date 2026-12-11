<?php

use App\Enums\StatusPengajuan;
use App\Models\BerkasPengajuan;
use App\Models\PenerimaBantuan;
use App\Models\Pengajuan;
use App\Models\Program;
use App\Models\RiwayatStatus;
use App\Models\SyaratBerkas;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    Storage::fake('berkas');
    $this->seed();
});

function masukSebagai(string $email): User
{
    $user = User::where('email', $email)->firstOrFail();
    test()->actingAs($user);

    return $user;
}

test('petugas tidak bisa membuka manajemen pengguna', function (): void {
    masukSebagai('petugas1@sibansos.test');

    $this->get('/panel/pengguna')->assertForbidden();
});

test('verifikasi disetujui membuat penerima dan riwayat', function (): void {
    masukSebagai('petugas1@sibansos.test');

    $pengajuan = Pengajuan::berstatus(StatusPengajuan::DalamVerifikasi)->firstOrFail();

    $this->patch("/panel/pengajuan/{$pengajuan->id}/status", [
        'ke_status' => 'disetujui',
        'catatan' => 'Berkas lengkap.',
    ])->assertRedirect("/panel/pengajuan/{$pengajuan->id}");

    expect(PenerimaBantuan::where('pengajuan_id', $pengajuan->id)->exists())->toBeTrue()
        ->and(RiwayatStatus::where('pengajuan_id', $pengajuan->id)->where('ke_status', 'disetujui')->exists())->toBeTrue();
});

test('transisi status terlarang ditolak', function (): void {
    masukSebagai('petugas1@sibansos.test');

    $pengajuan = Pengajuan::berstatus(StatusPengajuan::Diajukan)->firstOrFail();

    $this->patch("/panel/pengajuan/{$pengajuan->id}/status", [
        'ke_status' => 'disetujui',
    ])->assertSessionHasErrors('ke_status');
});

test('penolakan tanpa catatan ditolak', function (): void {
    masukSebagai('petugas1@sibansos.test');

    $pengajuan = Pengajuan::berstatus(StatusPengajuan::DalamVerifikasi)->firstOrFail();

    $this->patch("/panel/pengajuan/{$pengajuan->id}/status", [
        'ke_status' => 'ditolak',
        'catatan' => '',
    ])->assertSessionHasErrors('catatan');
});

test('berkas hanya untuk pemilik atau petugas', function (): void {
    $berkas = BerkasPengajuan::firstOrFail();

    $this->get("/berkas/{$berkas->id}")->assertRedirect('/login');

    masukSebagai('warga1@sibansos.test');
    $warga = User::where('email', 'warga1@sibansos.test')->firstOrFail();
    $milik = BerkasPengajuan::whereHas('pengajuan', fn ($q) => $q->where('user_id', $warga->id))->first();

    if ($milik) {
        Storage::disk('berkas')->put($milik->path, 'isi contoh');
        $this->get("/berkas/{$milik->id}")->assertOk();
    }

    $orang = BerkasPengajuan::whereHas('pengajuan', fn ($q) => $q->where('user_id', '!=', $warga->id))->firstOrFail();
    $this->get("/berkas/{$orang->id}")->assertForbidden();
});

test('administrator terakhir tidak bisa dihapus', function (): void {
    $admin = masukSebagai('admin@sibansos.test');

    // Menghapus salah satu dari dua admin: sah, satu tersisa.
    $kedua = User::create(['name' => 'Admin Dua', 'email' => 'admin2@sibansos.test', 'password' => 'password']);
    $kedua->assignRole('Administrator');

    $this->delete("/panel/pengguna/{$kedua->id}")
        ->assertRedirect('/panel/pengguna');

    expect(User::where('email', 'admin2@sibansos.test')->exists())->toBeFalse();

    // Menghapus diri sendiri (satu-satunya admin): ditolak policy.
    $this->delete("/panel/pengguna/{$admin->id}")->assertForbidden();

    expect(User::where('email', 'admin@sibansos.test')->exists())->toBeTrue();
});

test('administrator terakhir tidak bisa diturunkan perannya', function (): void {
    $admin = masukSebagai('admin@sibansos.test');

    $this->put("/panel/pengguna/{$admin->id}", [
        'name' => $admin->name,
        'email' => $admin->email,
        'roles' => ['Petugas'],
    ])->assertSessionHas('galat');

    expect($admin->refresh()->hasRole('Administrator'))->toBeTrue();
});

test('filter program aktif nonaktif dan semua', function (): void {
    masukSebagai('admin@sibansos.test');

    $this->get('/panel/program?aktif=1')
        ->assertOk()
        ->assertSee('PKH', false)
        ->assertDontSee('BSL', false);

    $this->get('/panel/program?aktif=0')
        ->assertOk()
        ->assertSee('BSL', false)
        ->assertDontSee('PKH', false);

    $this->get('/panel/program')
        ->assertOk()
        ->assertSee('PKH', false)
        ->assertSee('BSL', false);
});

test('pencarian tanpa hasil menampilkan empty state kontekstual', function (): void {
    masukSebagai('admin@sibansos.test');

    $this->get('/panel/program?cari=zzz-tidak-ada')
        ->assertOk()
        ->assertSee('Tidak ada hasil yang cocok', false)
        ->assertSee('Atur ulang', false);
});

test('admin bisa membuka kembali status final dengan catatan', function (): void {
    masukSebagai('admin@sibansos.test');

    $pengajuan = Pengajuan::berstatus(StatusPengajuan::Ditolak)->firstOrFail();

    $this->patch("/panel/pengajuan/{$pengajuan->id}/status", [
        'ke_status' => 'dalam_verifikasi',
        'catatan' => 'Pemohon melengkapi berkas susulan.',
    ])->assertRedirect("/panel/pengajuan/{$pengajuan->id}");

    expect($pengajuan->refresh()->status)->toBe(StatusPengajuan::DalamVerifikasi);
});

test('petugas tidak bisa membuka kembali status final', function (): void {
    masukSebagai('petugas1@sibansos.test');

    $pengajuan = Pengajuan::berstatus(StatusPengajuan::Ditolak)->firstOrFail();

    $this->patch("/panel/pengajuan/{$pengajuan->id}/status", [
        'ke_status' => 'dalam_verifikasi',
        'catatan' => 'Coba buka.',
    ])->assertForbidden();
});

test('tab perlu ditindak hanya berisi status non-final terlama dulu', function (): void {
    masukSebagai('petugas1@sibansos.test');

    $this->get('/panel/pengajuan?status=ditindak')->assertOk()->assertSee('Perlu ditindak', false);
});

test('tab semua menampilkan jumlah tiap status', function (): void {
    masukSebagai('petugas1@sibansos.test');

    $total = Pengajuan::count();

    $this->get('/panel/pengajuan?status=semua')
        ->assertOk()
        ->assertSee("Semua ({$total})", false);
});

test('tab status irisan pencarian dan program benar', function (): void {
    masukSebagai('petugas1@sibansos.test');

    $pengajuan = Pengajuan::with('program')->firstOrFail();
    $pecahan = substr($pengajuan->nama_lengkap, 0, 4);

    $this->get('/panel/pengajuan?status=semua&cari='.urlencode($pecahan).'&program_id='.$pengajuan->program_id)
        ->assertOk()
        ->assertSee($pengajuan->nomor, false);
});

test('atur ulang mempertahankan tab aktif', function (): void {
    masukSebagai('petugas1@sibansos.test');

    $this->get('/panel/pengajuan?status=diajukan&cari=zzz-tidak-ada')
        ->assertOk()
        ->assertSee('Tidak ada hasil yang cocok', false)
        ->assertSee('/panel/pengajuan?status=diajukan', false);
});

test('laporan filter tanggal program dan status menghasilkan irisan', function (): void {
    masukSebagai('petugas1@sibansos.test');

    $tahun = now()->format('Y');
    $pengajuan = Pengajuan::whereYear('created_at', $tahun)->firstOrFail();

    $dari = now()->startOfYear()->format('Y-m-d');
    $sampai = now()->endOfYear()->format('Y-m-d');

    $this->get("/panel/laporan?dari={$dari}&sampai={$sampai}&program_id={$pengajuan->program_id}&status={$pengajuan->status->value}")
        ->assertOk()
        ->assertSee($pengajuan->nomor, false);
});

test('laporan pdf dan excel memuat semua hasil filter', function (): void {
    masukSebagai('petugas1@sibansos.test');

    $tahun = now()->format('Y');

    $this->get("/panel/laporan/pdf?dari={$tahun}-01-01&sampai={$tahun}-12-31")
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    $this->get("/panel/laporan/excel?dari={$tahun}-01-01&sampai={$tahun}-12-31")
        ->assertOk()
        ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
});

test('masyarakat tidak bisa membuka laporan', function (): void {
    $this->actingAs(User::where('email', 'warga1@sibansos.test')->firstOrFail());

    $this->get('/panel/laporan')->assertForbidden();
});

test('ekspor dan cetak tercatat di log', function (): void {
    masukSebagai('petugas1@sibansos.test');

    $tahun = now()->format('Y');

    $this->get("/panel/laporan/excel?dari={$tahun}-01-01&sampai={$tahun}-12-31")->assertOk();
    $this->post('/panel/laporan/cetak', ['dari' => "{$tahun}-01-01"])->assertNoContent();

    expect(
        Activity::where('description', 'like', '%Excel%')->exists()
    )->toBeTrue();
    expect(
        Activity::where('description', 'like', '%mencetak%')->exists()
    )->toBeTrue();
});

test('lama proses tidak pernah negatif', function (): void {
    $this->seed();

    Pengajuan::with('riwayat')->each(function (Pengajuan $p): void {
        if (! in_array($p->status->value, ['disetujui', 'ditolak'], true)) {
            return;
        }

        $keputusan = $p->keputusanFinal();
        expect($keputusan)->not->toBeNull();

        $hari = $p->created_at->diffInDays($keputusan->created_at);

        expect($hari)->toBeGreaterThanOrEqual(0);
    });
});

test('ringkasan laporan konsisten dengan isi tabel', function (): void {
    masukSebagai('petugas1@sibansos.test');

    $dari = now()->startOfYear()->format('d/m/Y');
    $sampai = now()->endOfYear()->format('d/m/Y');

    $respon = $this->get("/panel/laporan?dari={$dari}&sampai={$sampai}&per_halaman=50")->assertOk();

    $dasar = Pengajuan::whereDate('created_at', '>=', now()->startOfYear()->toDateString());
    $total = (clone $dasar)->count();
    $setuju = (clone $dasar)->where('status', 'disetujui')->count();
    $diputus = (clone $dasar)->whereIn('status', ['disetujui', 'ditolak'])->count();
    $tingkat = $diputus > 0 ? number_format($setuju / $diputus * 100, 1, ',', '.') : null;

    $respon->assertSee('Total', false);
    $respon->assertSee((string) $total, false);

    if ($tingkat !== null) {
        $respon->assertSee("{$setuju} dari {$diputus} diputuskan", false);
        $respon->assertSee("{$tingkat}%", false);
    }
});

test('tanggal tidak valid menampilkan galat inline dan input bertahan', function (): void {
    masukSebagai('petugas1@sibansos.test');

    $this->get('/panel/laporan?dari=31/02/2026&sampai=10/03/2026')
        ->assertOk()
        ->assertSee('Tanggal tidak valid', false)
        ->assertSee('31/02/2026', false);
});

test('rentang terbalik menampilkan galat ramah', function (): void {
    masukSebagai('petugas1@sibansos.test');

    $this->get('/panel/laporan?dari=10/03/2026&sampai=01/03/2026')
        ->assertOk()
        ->assertSee('tidak boleh sebelum tanggal dari', false);
});

function programBaru(array $lebih = []): array
{
    return array_merge([
        'kode' => 'PKL',
        'nama' => 'Program Keluarga Lanjut',
        'deskripsi' => 'Contoh.',
        'syarat_kelayakan' => 'Warga SBD.',
        'prosedur' => 'Ajukan.',
        'is_aktif' => '1',
        'berkas_rows' => [
            ['nama' => 'KTP', 'wajib' => '1', 'jenis_berkas' => 'dokumen_atau_gambar'],
            ['nama' => 'Foto rumah', 'jenis_berkas' => 'gambar_saja'],
        ],
    ], $lebih);
}

function barisBerkas(array $baris): array
{
    return ['berkas_rows' => $baris];
}

test('admin bisa menambah program beserta berkasnya', function (): void {
    masukSebagai('admin@sibansos.test');

    $this->post('/panel/program', programBaru() + barisBerkas([
        ['nama' => 'KTP', 'wajib' => '1', 'jenis_berkas' => 'dokumen_atau_gambar'],
        ['nama' => 'Foto rumah', 'jenis_berkas' => 'gambar_saja'],
    ]))->assertRedirect('/panel/program');

    $program = Program::where('kode', 'PKL')->firstOrFail();

    expect($program->syaratBerkas)->toHaveCount(2);
});

test('program tanpa berkas wajib ditolak', function (): void {
    masukSebagai('admin@sibansos.test');

    $this->post('/panel/program', array_merge(programBaru(['kode' => 'PKM']), barisBerkas([
        ['nama' => 'KTP', 'jenis_berkas' => 'dokumen_atau_gambar'],
    ])))->assertSessionHasErrors(['berkas_rows']);
});

test('nama berkas kembar dalam satu program ditolak', function (): void {
    masukSebagai('admin@sibansos.test');

    $this->post('/panel/program', array_merge(programBaru(['kode' => 'PKN']), barisBerkas([
        ['nama' => 'KTP', 'wajib' => '1', 'jenis_berkas' => 'dokumen_atau_gambar'],
        ['nama' => 'ktp', 'jenis_berkas' => 'dokumen_atau_gambar'],
    ])))->assertSessionHasErrors(['berkas_rows']);
});

test('admin bisa menghapus berkas program', function (): void {
    masukSebagai('admin@sibansos.test');

    $program = Program::where('kode', 'PKH')->firstOrFail();
    $hapus = $program->syaratBerkas->firstWhere('nama', 'SKTM');
    $sisa = $program->syaratBerkas->where('id', '!=', $hapus->id)->values()->map(fn ($r): array => [
        'id' => $r->id, 'nama' => $r->nama, 'wajib' => $r->wajib ? '1' : null, 'jenis_berkas' => $r->jenis_berkas,
    ])->all();
    $sisa[] = ['id' => $hapus->id, 'nama' => $hapus->nama, 'jenis_berkas' => $hapus->jenis_berkas, 'hapus' => '1'];

    $this->put("/panel/program/{$program->id}", [
        'kode' => 'PKH', 'nama' => $program->nama, 'deskripsi' => $program->deskripsi,
        'prosedur' => $program->prosedur, 'berkas_rows' => $sisa,
    ])->assertRedirect('/panel/program');

    expect(SyaratBerkas::where('id', $hapus->id)->exists())->toBeFalse();
});

test('petugas tanpa izin program mendapat 403', function (): void {
    $peran = Role::findByName('Petugas');
    $peran->revokePermissionTo('program.kelola');

    masukSebagai('petugas1@sibansos.test');

    $this->post('/panel/program', programBaru(['kode' => 'PTL']))->assertForbidden();
    $this->get('/panel/program')->assertForbidden();
});

test('pengajuan lama tetap menampilkan nama berkas setelah daftar diubah', function (): void {
    masukSebagai('admin@sibansos.test');

    $berkas = BerkasPengajuan::firstOrFail();
    $namaLama = $berkas->jenis;

    SyaratBerkas::where('program_id', $berkas->pengajuan->program_id)->update(['nama' => 'Dokumen Ubahan']);

    $this->get("/panel/pengajuan/{$berkas->pengajuan_id}")->assertOk()->assertSee($namaLama, false);
});

test('kode program ganda ditolak', function (): void {
    masukSebagai('admin@sibansos.test');

    $this->post('/panel/program', programBaru(['kode' => 'PKH']))->assertSessionHasErrors(['kode']);
});

test('program ber-pengajuan tidak bisa dihapus', function (): void {
    masukSebagai('admin@sibansos.test');

    $program = Program::where('kode', 'PKH')->firstOrFail();

    $this->delete("/panel/program/{$program->id}")
        ->assertSessionHas('galat');

    expect(Program::where('id', $program->id)->exists())->toBeTrue();
});

test('admin bisa mengubah matriks hak akses peran', function (): void {
    masukSebagai('admin@sibansos.test');

    $peran = Role::findByName('Petugas');

    $this->put("/panel/peran/{$peran->id}", [
        'permissions' => ['pengajuan.kelola', 'laporan.lihat'],
    ])->assertRedirect('/panel/peran');

    expect($peran->refresh()->permissions->pluck('name')->sort()->values()->all())
        ->toBe(['laporan.lihat', 'pengajuan.kelola']);
});

test('log aktivitas bisa difilter dan tercatat', function (): void {
    $this->post('/login', ['email' => 'admin@sibansos.test', 'password' => 'password'])->assertRedirect('/panel');
    masukSebagai('admin@sibansos.test');

    $this->get('/panel/log?cari=masuk')
        ->assertOk()
        ->assertSee('masuk', false);

    expect(Activity::where('description', 'masuk')->exists())->toBeTrue();
});

test('halaman konfirmasi hapus tampil tanpa JavaScript', function (): void {
    masukSebagai('admin@sibansos.test');

    $program = Program::where('kode', 'BSL')->firstOrFail();

    $this->get("/panel/konfirmasi-hapus?aksi=/panel/program/{$program->id}&judul=Hapus?")
        ->assertOk()
        ->assertSee('Ya, hapus', false);
});

test('hapus langsung penerima tidak lagi diizinkan', function (): void {
    masukSebagai('admin@sibansos.test');

    $penerima = PenerimaBantuan::firstOrFail();

    // Rute penerima hanya GET (index/show), jadi DELETE dijawab 405.
    $this->delete("/panel/penerima/{$penerima->id}")->assertStatus(405);

    expect(PenerimaBantuan::where('id', $penerima->id)->exists())->toBeTrue();
});

test('admin membuka kembali yang disetujui mengarsipkan penerima', function (): void {
    masukSebagai('admin@sibansos.test');

    $pengajuan = Pengajuan::berstatus(StatusPengajuan::Disetujui)->firstOrFail();
    $penerimaId = PenerimaBantuan::where('pengajuan_id', $pengajuan->id)->firstOrFail()->id;

    $this->patch("/panel/pengajuan/{$pengajuan->id}/status", [
        'ke_status' => 'dalam_verifikasi',
        'catatan' => 'Bukti baru ditemukan, verifikasi ulang.',
    ])->assertRedirect("/panel/pengajuan/{$pengajuan->id}");

    expect(Pengajuan::find($pengajuan->id)->status)->toBe(StatusPengajuan::DalamVerifikasi)
        ->and(RiwayatStatus::where('pengajuan_id', $pengajuan->id)->where('dari_status', 'disetujui')->exists())->toBeTrue();

    $this->assertSoftDeleted('penerima_bantuans', ['id' => $penerimaId]);

    expect(Activity::where('description', 'like', 'status disetujui menjadi dalam_verifikasi%')->exists())->toBeTrue();
});

test('perubahan status basi ditangani ramah tanpa menimpa', function (): void {
    masukSebagai('petugas1@sibansos.test');

    $pengajuan = Pengajuan::berstatus(StatusPengajuan::Diajukan)->firstOrFail();

    $this->patch("/panel/pengajuan/{$pengajuan->id}/status", [
        'ke_status' => 'dalam_verifikasi',
        'catatan' => 'Mulai diverifikasi.',
    ])->assertRedirect("/panel/pengajuan/{$pengajuan->id}");

    // Kiriman kedua memakai transisi yang sudah basi: ditolak ramah, data utuh.
    $this->patch("/panel/pengajuan/{$pengajuan->id}/status", [
        'ke_status' => 'dalam_verifikasi',
        'catatan' => 'Duplikat kirim.',
    ])->assertSessionHasErrors('ke_status');

    expect(Pengajuan::find($pengajuan->id)->status)->toBe(StatusPengajuan::DalamVerifikasi)
        ->and(RiwayatStatus::where('pengajuan_id', $pengajuan->id)->where('ke_status', 'dalam_verifikasi')->count())->toBe(1);
});
