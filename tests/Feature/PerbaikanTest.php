<?php

use App\Enums\StatusPengajuan;
use App\Models\BerkasPengajuan;
use App\Models\Pengajuan;
use App\Models\Program;
use App\Models\RiwayatStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Models\Activity;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    Storage::fake('berkas');
    $this->seed();
});

function buatPerluPerbaikan(string $email, string $nik, bool $denganBerkas = true): Pengajuan
{
    $warga = User::where('email', $email)->firstOrFail();
    $pkh = Program::where('kode', 'PKH')->firstOrFail();

    $pengajuan = Pengajuan::factory()->create([
        'user_id' => $warga->id,
        'program_id' => $pkh->id,
        'nik' => $nik,
        'nik_terakhir' => substr($nik, -4),
        'status' => StatusPengajuan::PerluPerbaikan,
    ]);

    $petugas = User::where('email', 'petugas1@sibansos.test')->firstOrFail();

    RiwayatStatus::create([
        'pengajuan_id' => $pengajuan->id,
        'dari_status' => StatusPengajuan::DalamVerifikasi,
        'ke_status' => StatusPengajuan::PerluPerbaikan,
        'user_id' => $petugas->id,
        'catatan' => 'Foto rumah kurang jelas, mohon unggah ulang yang lebih terang.',
    ]);

    if ($denganBerkas) {
        foreach (['KTP', 'Kartu Keluarga'] as $i => $jenis) {
            BerkasPengajuan::create([
                'pengajuan_id' => $pengajuan->id,
                'jenis' => $jenis,
                'nama_file' => strtolower(str_replace(' ', '-', $jenis)).'.pdf',
                'path' => $pengajuan->id.'/lama-'.$i.'.pdf',
                'mime' => 'application/pdf',
                'ukuran_byte' => 1024,
            ]);
        }
    }

    return $pengajuan;
}

function dataPerbaikan(int $programId, array $berkas = []): array
{
    return [
        'nama_lengkap' => 'Warga Perbaikan',
        'no_hp' => '081234567899',
        'alamat' => 'Jl. Perbaikan No. 2',
        'desa' => 'Desa Contoh',
        'kecamatan' => 'Kota Tambolaka',
        'anggota_keluarga' => '5',
        'penghasilan_bulanan' => '600000',
        'alasan' => 'Sudah dilengkapi.',
        'berkas' => $berkas,
    ];
}

function berkasWajib(int $programId): array
{
    $program = Program::findOrFail($programId);
    $berkas = [];

    foreach ($program->syaratBerkas->where('wajib', true)->values() as $i => $row) {
        $berkas[$row->id] = UploadedFile::fake()->create('baru'.$i.'.pdf', 200, 'application/pdf');
    }

    return $berkas;
}

test('pemilik bisa memperbaiki dan status kembali verifikasi', function (): void {
    $nik = '5399110101900091';
    $pengajuan = buatPerluPerbaikan('warga1@sibansos.test', $nik);
    test()->actingAs(User::where('email', 'warga1@sibansos.test')->firstOrFail());

    $ktpId = Program::where('kode', 'PKH')->firstOrFail()->syaratBerkas->firstWhere('nama', 'KTP')->id;

    $this->get("/pengajuan-saya/{$pengajuan->id}/perbaiki")
        ->assertOk()
        ->assertSee('Foto rumah kurang jelas', false);

    $this->put("/pengajuan-saya/{$pengajuan->id}/perbaiki", dataPerbaikan(
        $pengajuan->program_id,
        [$ktpId => UploadedFile::fake()->create('ktp-baru.pdf', 200, 'application/pdf')]
    ))->assertRedirect("/pengajuan-saya/{$pengajuan->id}");

    $pengajuan->refresh();

    expect($pengajuan->status)->toBe(StatusPengajuan::DalamVerifikasi)
        ->and($pengajuan->nama_lengkap)->toBe('Warga Perbaikan');

    $riwayat = RiwayatStatus::where('pengajuan_id', $pengajuan->id)
        ->where('ke_status', StatusPengajuan::DalamVerifikasi->value)
        ->firstOrFail();

    expect($riwayat->dari_status)->toBe(StatusPengajuan::PerluPerbaikan)
        ->and($riwayat->user_id)->toBe($pengajuan->user_id)
        ->and($riwayat->catatan)->toContain('KTP');

    expect(Activity::where('description', 'mengirim perbaikan pengajuan')->exists())->toBeTrue();

    // Berkas lama dipertahankan bertanda, berkas baru aktif.
    expect(BerkasPengajuan::where('pengajuan_id', $pengajuan->id)->whereNotNull('diganti_pada')->count())->toBe(1)
        ->and($pengajuan->berkasAktif()->where('nama_file', 'ktp-baru.pdf')->exists())->toBeTrue();
});

test('bukan pemilik tidak bisa membuka atau mengirim perbaikan', function (): void {
    $pengajuan = buatPerluPerbaikan('warga1@sibansos.test', '5399120202900092');
    test()->actingAs(User::where('email', 'warga2@sibansos.test')->firstOrFail());

    $this->get("/pengajuan-saya/{$pengajuan->id}/perbaiki")->assertForbidden();
    $this->put("/pengajuan-saya/{$pengajuan->id}/perbaiki", dataPerbaikan($pengajuan->program_id))
        ->assertForbidden();
});

test('status selain perlu perbaikan ditolak', function (): void {
    $warga = User::where('email', 'warga1@sibansos.test')->firstOrFail();
    test()->actingAs($warga);

    $diajukan = Pengajuan::factory()->create([
        'user_id' => $warga->id,
        'program_id' => Program::where('kode', 'PKH')->firstOrFail()->id,
        'nik' => '5399160606900096',
        'nik_terakhir' => '0096',
        'status' => StatusPengajuan::Diajukan,
    ]);

    $this->get("/pengajuan-saya/{$diajukan->id}/perbaiki")->assertForbidden();
    $this->put("/pengajuan-saya/{$diajukan->id}/perbaiki", dataPerbaikan($diajukan->program_id))
        ->assertForbidden();
});

test('program dan nik yang dikirim diabaikan', function (): void {
    $nik = '5399130303900093';
    $pengajuan = buatPerluPerbaikan('warga1@sibansos.test', $nik);
    test()->actingAs(User::where('email', 'warga1@sibansos.test')->firstOrFail());

    $bpnt = Program::where('kode', 'BPNT')->firstOrFail()->id;

    $this->put("/pengajuan-saya/{$pengajuan->id}/perbaiki", array_merge(
        dataPerbaikan($pengajuan->program_id),
        ['program_id' => $bpnt, 'nik' => '0000000000000000', 'nomor' => 'BS-9999-XX-99999']
    ))->assertRedirect();

    $pengajuan->refresh();

    expect($pengajuan->program_id)->not->toBe($bpnt)
        ->and($pengajuan->nik)->toBe($nik)
        ->and($pengajuan->nomor)->not->toBe('BS-9999-XX-99999');
});

test('berkas wajib kosong ditolak', function (): void {
    $pengajuan = buatPerluPerbaikan('warga1@sibansos.test', '5399140404900094', false);
    test()->actingAs(User::where('email', 'warga1@sibansos.test')->firstOrFail());

    $ktpId = Program::where('kode', 'PKH')->firstOrFail()->syaratBerkas->firstWhere('nama', 'KTP')->id;

    $this->put("/pengajuan-saya/{$pengajuan->id}/perbaiki", dataPerbaikan($pengajuan->program_id))
        ->assertSessionHasErrors('berkas.'.$ktpId);
});

test('kirim ganda hanya tercatat sekali', function (): void {
    $pengajuan = buatPerluPerbaikan('warga1@sibansos.test', '5399150505900095');
    test()->actingAs(User::where('email', 'warga1@sibansos.test')->firstOrFail());

    $payload = dataPerbaikan($pengajuan->program_id, berkasWajib($pengajuan->program_id));

    $this->put("/pengajuan-saya/{$pengajuan->id}/perbaiki", $payload)->assertRedirect();
    $this->put("/pengajuan-saya/{$pengajuan->id}/perbaiki", $payload)->assertForbidden();

    expect(RiwayatStatus::where('pengajuan_id', $pengajuan->id)
        ->where('ke_status', StatusPengajuan::DalamVerifikasi->value)->count())->toBe(1);
});
