<?php

use App\Models\User;
use App\Support\AmbangSla;
use App\Support\Pengaturan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Activitylog\Models\Activity;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    Storage::fake('berkas');
    Storage::fake('public');
    $this->seed();
});

function masukPengaturan(string $email): User
{
    $user = User::where('email', $email)->firstOrFail();
    test()->actingAs($user);

    return $user;
}

test('hanya administrator yang bisa membuka pengaturan', function (): void {
    $this->get('/panel/pengaturan')->assertRedirect('/login');

    masukPengaturan('warga1@sibansos.test');
    $this->get('/panel/pengaturan')->assertForbidden();

    masukPengaturan('petugas1@sibansos.test');
    $this->get('/panel/pengaturan')->assertForbidden();

    masukPengaturan('admin@sibansos.test');
    $this->get('/panel/pengaturan')->assertOk()->assertSee('Pengaturan');
});

test('petugas dan masyarakat tidak bisa menyimpan pengaturan', function (): void {
    masukPengaturan('petugas1@sibansos.test');
    $this->put('/panel/pengaturan', ['tab' => 'identitas', 'app_nama' => 'X', 'instansi_nama' => 'Y'])
        ->assertForbidden();

    masukPengaturan('warga1@sibansos.test');
    $this->put('/panel/pengaturan', ['tab' => 'identitas', 'app_nama' => 'X', 'instansi_nama' => 'Y'])
        ->assertForbidden();

    expect(Pengaturan::get('app.nama'))->toBe('SIBANSOS SBD');
});

test('administrator bisa menyimpan identitas dan tercatat di log', function (): void {
    masukPengaturan('admin@sibansos.test');

    $this->put('/panel/pengaturan', [
        'tab' => 'identitas',
        'app_nama' => 'SIBANSOS Tambolaka',
        'instansi_nama' => 'Dinas Sosial SBD',
        'instansi_alamat' => 'Jl. Contoh No. 1',
        'instansi_telepon' => '(0387) 123456',
        'instansi_email' => 'dinsos@example.com',
    ])->assertRedirect('/panel/pengaturan?tab=identitas');

    Pengaturan::flush();

    expect(Pengaturan::get('app.nama'))->toBe('SIBANSOS Tambolaka')
        ->and(Activity::where('description', 'like', 'mengubah pengaturan app.nama%')->exists())->toBeTrue();
});

test('logo palsu hasil ganti nama ditolak', function (): void {
    masukPengaturan('admin@sibansos.test');

    $palsu = UploadedFile::fake()->create('logo.png', 100, 'text/plain');

    $this->put('/panel/pengaturan', [
        'tab' => 'identitas',
        'app_nama' => 'SIBANSOS SBD',
        'instansi_nama' => 'Dinas Sosial',
        'logo' => $palsu,
    ])->assertSessionHasErrors('logo');

    expect(Pengaturan::mentah('instansi.logo'))->toBeNull();
});

test('logo asli bisa diunggah lalu dihapus kembali ke bawaan', function (): void {
    masukPengaturan('admin@sibansos.test');

    $asli = UploadedFile::fake()->image('logo.png');

    $this->put('/panel/pengaturan', [
        'tab' => 'identitas',
        'app_nama' => 'SIBANSOS SBD',
        'instansi_nama' => 'Dinas Sosial',
        'logo' => $asli,
    ])->assertRedirect();

    Pengaturan::flush();
    $path = Pengaturan::mentah('instansi.logo');

    expect($path)->not->toBeNull();
    Storage::disk('public')->assertExists($path);

    $this->delete('/panel/pengaturan/logo')->assertRedirect('/panel/pengaturan?tab=identitas');

    Pengaturan::flush();

    expect(Pengaturan::mentah('instansi.logo'))->toBeNull()
        ->and(Pengaturan::logoUrl())->toBeNull();
});

test('perubahan ambang sla memengaruhi penanda sla', function (): void {
    masukPengaturan('admin@sibansos.test');

    expect(AmbangSla::peringatan())->toBe(3)->and(AmbangSla::terlambat())->toBe(7);

    $this->put('/panel/pengaturan', [
        'tab' => 'aturan',
        'sla_peringatan' => 1,
        'sla_terlambat' => 2,
        'berkas_maks_mb' => 5,
    ])->assertRedirect();

    Pengaturan::flush();

    expect(AmbangSla::peringatan())->toBe(1)
        ->and(AmbangSla::terlambat())->toBe(2)
        ->and(Pengaturan::get('berkas.maks_mb'))->toBe(5);
});

test('batas terlambat di bawah peringatan ditolak', function (): void {
    masukPengaturan('admin@sibansos.test');

    $this->put('/panel/pengaturan', [
        'tab' => 'aturan',
        'sla_peringatan' => 5,
        'sla_terlambat' => 2,
        'berkas_maks_mb' => 2,
    ])->assertSessionHasErrors('sla_terlambat');
});

test('registrasi ditutup menolak pendaftaran baru dengan pesan ramah', function (): void {
    masukPengaturan('admin@sibansos.test');

    $this->put('/panel/pengaturan', ['tab' => 'layanan'])->assertRedirect();

    Pengaturan::flush();

    expect(Pengaturan::registrasiBuka())->toBeFalse();

    // Halaman register khusus tamu; keluar dulu dari akun admin pengujian.
    $this->post('/logout');

    $this->get('/register')->assertOk()->assertSee('Pendaftaran sedang ditutup');

    $this->post('/register', [
        'name' => 'Calon Baru',
        'email' => 'baru@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect('/register')->assertSessionHas('galat');

    expect(User::where('email', 'baru@example.com')->exists())->toBeFalse();
});
