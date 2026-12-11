<?php

use App\Models\PenerimaBantuan;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    Storage::fake('berkas');
    $this->seed();
});

test('admin masuk lalu diarahkan ke panel', function (): void {
    $this->post('/login', ['email' => 'admin@sibansos.test', 'password' => 'password'])
        ->assertRedirect('/panel');

    $this->get('/panel')->assertOk()->assertSee('Meja kerja verifikator');
});

test('petugas masuk lalu diarahkan ke panel', function (): void {
    $this->post('/login', ['email' => 'petugas1@sibansos.test', 'password' => 'password'])
        ->assertRedirect('/panel');
});

test('masyarakat masuk lalu diarahkan ke beranda', function (): void {
    $this->post('/login', ['email' => 'warga1@sibansos.test', 'password' => 'password'])
        ->assertRedirect('/');
});

test('kredensial salah ditolak dengan pesan ramah', function (): void {
    $this->post('/login', ['email' => 'warga1@sibansos.test', 'password' => 'salah-sandi'])
        ->assertSessionHasErrors('email');
});

test('tamu tidak bisa membuka panel', function (): void {
    $this->get('/panel')->assertRedirect('/login');
});

test('masyarakat tidak bisa membuka panel', function (): void {
    $this->actingAs(User::where('email', 'warga1@sibansos.test')->firstOrFail())
        ->get('/panel')
        ->assertForbidden();
});

test('pendaftaran membuat akun masyarakat dan masuk otomatis', function (): void {
    $this->post('/register', [
        'name' => 'Warga Baru',
        'email' => 'baru@sibansos.test',
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
    ])->assertRedirect('/');

    $user = User::where('email', 'baru@sibansos.test')->firstOrFail();

    expect($user->hasRole('Masyarakat'))->toBeTrue();
    $this->assertAuthenticatedAs($user);
});

test('pemohon hanya boleh melihat miliknya sendiri', function (): void {
    $milikOrang = Pengajuan::whereHas('user', fn ($q) => $q->where('email', 'warga2@sibansos.test'))->firstOrFail();
    $warga1 = User::where('email', 'warga1@sibansos.test')->firstOrFail();

    expect($warga1->can('view', $milikOrang))->toBeFalse();

    $milikSendiri = Pengajuan::where('user_id', $warga1->id)->firstOrFail();

    expect($warga1->can('view', $milikSendiri))->toBeTrue();
});

test('penerima tidak bisa dibuat lewat policy', function (): void {
    $admin = User::where('email', 'admin@sibansos.test')->firstOrFail();

    expect($admin->can('create', PenerimaBantuan::class))->toBeFalse();
});

test('email ganda dan sandi pendek ditolak saat daftar', function (): void {
    $this->post('/register', [
        'name' => 'Duplikat',
        'email' => 'warga1@sibansos.test',
        'password' => 'rahasia123',
        'password_confirmation' => 'rahasia123',
    ])->assertSessionHasErrors(['email']);

    $this->post('/register', [
        'name' => 'Pendek',
        'email' => 'pendek@sibansos.test',
        'password' => '123',
        'password_confirmation' => '123',
    ])->assertSessionHasErrors(['password']);
});

test('admin dengan intended basi ke halaman warga diarahkan ke panel', function (): void {
    $this->get('/pengajuan-saya')->assertRedirect('/login');

    $this->post('/login', ['email' => 'admin@sibansos.test', 'password' => 'password'])
        ->assertRedirect('/panel');
});

test('staf dengan intended panel yang sah dihormati', function (): void {
    $this->get('/panel/laporan')->assertRedirect('/login');

    $this->post('/login', ['email' => 'petugas1@sibansos.test', 'password' => 'password'])
        ->assertRedirect('/panel/laporan');
});

test('masyarakat dengan intended basi ke panel diarahkan ke beranda', function (): void {
    $this->get('/panel/laporan')->assertRedirect('/login');

    $this->post('/login', ['email' => 'warga1@sibansos.test', 'password' => 'password'])
        ->assertRedirect('/');
});

test('membuka login saat sudah masuk kembali ke dasbor peran', function (): void {
    $this->actingAs(User::where('email', 'admin@sibansos.test')->firstOrFail())
        ->get('/login')->assertRedirect('/panel');

    $this->actingAs(User::where('email', 'warga1@sibansos.test')->firstOrFail())
        ->get('/login')->assertRedirect('/');
});
