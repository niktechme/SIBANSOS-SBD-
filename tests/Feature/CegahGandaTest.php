<?php

use App\Enums\StatusPengajuan;
use App\Models\Pengajuan;
use App\Models\Program;
use App\Models\User;
use App\Support\NikHelper;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Models\Activity;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    Storage::fake('berkas');
    $this->seed();
});

function kirimGanda(string $email, int $programId, string $nik)
{
    $user = User::where('email', $email)->firstOrFail();
    test()->actingAs($user);

    $program = Program::findOrFail($programId);
    $berkas = [];

    foreach ($program->syaratBerkas->where('wajib', true)->values() as $i => $row) {
        $berkas[$row->id] = UploadedFile::fake()->create('dok'.$i.'.pdf', 200, 'application/pdf');
    }

    return test()->post('/pengajuan', [
        'nama_lengkap' => 'Warga Uji Ganda',
        'nik' => $nik,
        'no_kk' => '5399010101900099',
        'tempat_lahir' => 'Tambolaka',
        'lahir_hari' => '1',
        'lahir_bulan' => '5',
        'lahir_tahun' => '1990',
        'alamat' => 'Jl. Contoh No. 1',
        'desa' => 'Desa Contoh',
        'kecamatan' => 'Kota Tambolaka',
        'no_hp' => '081234567890',
        'anggota_keluarga' => '4',
        'penghasilan_bulanan' => '500000',
        'alasan' => 'Butuh bantuan.',
        'program_id' => $programId,
        'pernyataan' => '1',
        'berkas' => $berkas,
    ]);
}

function sekelompokkanTunai(): void
{
    Program::where('kode', 'BLTDD')->update(['kelompok_bantuan' => 'tunai']);
    Program::where('kode', 'BSL')->update(['kelompok_bantuan' => 'tunai', 'is_aktif' => true]);
}

test('pkh lalu pkh akun sama ditolak dan menyebut nomor sendiri', function (): void {
    $nik = '5399010101900091';
    $pkh = Program::where('kode', 'PKH')->firstOrFail()->id;

    kirimGanda('warga1@sibansos.test', $pkh, $nik)->assertRedirect();

    $nomor = Pengajuan::where('nik_hash', NikHelper::indeks($nik))->firstOrFail()->nomor;

    kirimGanda('warga1@sibansos.test', $pkh, $nik)->assertSessionHasErrors('program_id');

    $pesan = session('errors')->get('program_id')[0];

    expect($pesan)->toContain('program ini')
        ->and($pesan)->toContain($nomor)
        ->and(Pengajuan::where('nik_hash', NikHelper::indeks($nik))->count())->toBe(1);
});

test('akun berbeda nik sama program sama ditolak tanpa membocorkan nomor', function (): void {
    $nik = '5399020202900092';
    $pkh = Program::where('kode', 'PKH')->firstOrFail()->id;

    kirimGanda('warga1@sibansos.test', $pkh, $nik)->assertRedirect();

    $nomorLain = Pengajuan::where('nik_hash', NikHelper::indeks($nik))->firstOrFail()->nomor;

    kirimGanda('warga2@sibansos.test', $pkh, $nik)->assertSessionHasErrors('program_id');

    $pesan = session('errors')->get('program_id')[0];

    expect($pesan)->not->toContain($nomorLain)
        ->and(Pengajuan::where('nik_hash', NikHelper::indeks($nik))->count())->toBe(1);
});

test('pkh lalu bpnt tanpa kelompok diterima', function (): void {
    $nik = '5399030303900093';
    $pkh = Program::where('kode', 'PKH')->firstOrFail()->id;
    $bpnt = Program::where('kode', 'BPNT')->firstOrFail()->id;

    kirimGanda('warga1@sibansos.test', $pkh, $nik)->assertRedirect();
    kirimGanda('warga1@sibansos.test', $bpnt, $nik)->assertRedirect();

    expect(Pengajuan::where('nik_hash', NikHelper::indeks($nik))->count())->toBe(2);
});

test('bltdd lalu bsl sekelompok ditolak dengan nama program', function (): void {
    sekelompokkanTunai();

    $nik = '5399040404900094';
    $bltdd = Program::where('kode', 'BLTDD')->firstOrFail()->id;
    $bsl = Program::where('kode', 'BSL')->firstOrFail()->id;

    kirimGanda('warga1@sibansos.test', $bltdd, $nik)->assertRedirect();
    kirimGanda('warga1@sibansos.test', $bsl, $nik)->assertSessionHasErrors('program_id');

    $pesan = session('errors')->get('program_id')[0];

    expect($pesan)->toContain('sejenis')
        ->and($pesan)->toContain('Bantuan Langsung Tunai')
        ->and(Pengajuan::where('nik_hash', NikHelper::indeks($nik))->count())->toBe(1);
});

test('ditolak lalu ajukan ulang diterima', function (): void {
    $nik = '5399050505900095';
    $pkh = Program::where('kode', 'PKH')->firstOrFail();
    $warga = User::where('email', 'warga1@sibansos.test')->firstOrFail();

    Pengajuan::factory()->create([
        'user_id' => $warga->id,
        'program_id' => $pkh->id,
        'nik' => $nik,
        'nik_terakhir' => substr($nik, -4),
        'status' => StatusPengajuan::Ditolak,
    ]);

    kirimGanda('warga1@sibansos.test', $pkh->id, $nik)->assertRedirect();

    expect(Pengajuan::where('nik_hash', NikHelper::indeks($nik))->count())->toBe(2);
});

test('periode berbeda diterima', function (): void {
    $nik = '5399060606900096';
    $pkh = Program::where('kode', 'PKH')->firstOrFail()->id;

    kirimGanda('warga1@sibansos.test', $pkh, $nik)->assertRedirect();

    $pkh27 = Program::factory()->create([
        'kode' => 'PKH27',
        'tanggal_mulai' => '2027-01-01',
        'tanggal_selesai' => '2027-12-31',
    ]);

    kirimGanda('warga1@sibansos.test', $pkh27->id, $nik)->assertRedirect();

    expect(Pengajuan::where('nik_hash', NikHelper::indeks($nik))->count())->toBe(2);
});

test('kirim ganda berurutan program sama hanya satu tersimpan', function (): void {
    $nik = '5399070707900097';
    $pkh = Program::where('kode', 'PKH')->firstOrFail()->id;

    kirimGanda('warga1@sibansos.test', $pkh, $nik)->assertRedirect();
    kirimGanda('warga1@sibansos.test', $pkh, $nik)->assertSessionHasErrors('program_id');

    expect(Pengajuan::where('nik_hash', NikHelper::indeks($nik))->count())->toBe(1);
});

test('kirim ganda berurutan lintas program sekelompok hanya satu tersimpan', function (): void {
    sekelompokkanTunai();

    $nik = '5399080808900098';
    $bltdd = Program::where('kode', 'BLTDD')->firstOrFail()->id;
    $bsl = Program::where('kode', 'BSL')->firstOrFail()->id;

    kirimGanda('warga1@sibansos.test', $bltdd, $nik)->assertRedirect();
    kirimGanda('warga2@sibansos.test', $bsl, $nik)->assertSessionHasErrors('program_id');

    expect(Pengajuan::where('nik_hash', NikHelper::indeks($nik))->count())->toBe(1);
});

test('nik hash terisi nik terenkripsi dan log bebas nik', function (): void {
    $nik = '5399090909900099';
    $pkh = Program::where('kode', 'PKH')->firstOrFail()->id;

    kirimGanda('warga1@sibansos.test', $pkh, $nik)->assertRedirect();
    kirimGanda('warga1@sibansos.test', $pkh, $nik)->assertSessionHasErrors('program_id');

    $pengajuan = Pengajuan::where('nik_hash', NikHelper::indeks($nik))->firstOrFail();

    expect($pengajuan->nik_hash)->toMatch('/^[0-9a-f]{64}$/')
        ->and($pengajuan->getAttributes()['nik'])->not->toBe($nik)
        ->and($pengajuan->nik)->toBe($nik);

    Activity::all()->each(function ($log) use ($nik): void {
        expect($log->description.$log->properties->toJson())->not->toContain($nik);
    });
});

test('migrasi mengisi nik hash data lama dan rollback bekerja', function (): void {
    expect(Schema::hasColumn('pengajuans', 'nik_hash'))->toBeTrue()
        ->and(Pengajuan::whereNull('nik_hash')->count())->toBe(0);

    $migrasi = require database_path('migrations/2026_10_15_000001_add_nik_hash_to_pengajuans_table.php');
    $migrasi->down();

    expect(Schema::hasColumn('pengajuans', 'nik_hash'))->toBeFalse();

    $migrasi->up();

    expect(Schema::hasColumn('pengajuans', 'nik_hash'))->toBeTrue()
        ->and(Pengajuan::whereNull('nik_hash')->count())->toBe(0);
});
