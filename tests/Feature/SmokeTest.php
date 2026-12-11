<?php

// Asap: kunjungi SEMUA rute GET sebagai 4 peran. Tidak boleh 500.

use App\Models\BerkasPengajuan;
use App\Models\InformasiPelayanan;
use App\Models\PenerimaBantuan;
use App\Models\Pengajuan;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    Storage::fake('berkas');
    $this->seed();
});

function sebagai(string $email): void
{
    test()->actingAs(User::where('email', $email)->firstOrFail());
}

test('tamu: publik 200, proteksi redirect, tanpa 500', function (): void {
    $program = Program::where('kode', 'PKH')->firstOrFail();
    $info = InformasiPelayanan::tayang()->firstOrFail();
    $pengajuan = Pengajuan::firstOrFail();

    foreach (['/', '/program', '/program/PKH', '/cek-status', '/informasi', "/informasi/{$info->slug}", '/login', '/register'] as $url) {
        $this->get($url)->assertOk();
    }

    expect($program->kode)->toBe('PKH');

    foreach (['/pengajuan/buat', '/pengajuan-saya', "/pengajuan-saya/{$pengajuan->id}", '/panel', '/panel/pengajuan', '/berkas/1'] as $url) {
        $this->get($url)->assertRedirect('/login');
    }
});

test('masyarakat: milik 200, panel 403, tanpa 500', function (): void {
    sebagai('warga1@sibansos.test');
    $warga = User::where('email', 'warga1@sibansos.test')->firstOrFail();
    $milik = Pengajuan::where('user_id', $warga->id)->firstOrFail();
    $orangLain = Pengajuan::where('user_id', '!=', $warga->id)->firstOrFail();

    $this->get('/pengajuan/buat')->assertOk();
    $this->get('/pengajuan-saya')->assertOk();
    $this->get("/pengajuan-saya/{$milik->id}")->assertOk();
    $this->get("/pengajuan-saya/{$milik->id}/bukti")->assertOk();
    $this->get("/pengajuan-saya/{$orangLain->id}")->assertForbidden();
    $this->get("/pengajuan-saya/{$orangLain->id}/perbaiki")->assertForbidden();

    foreach (['/panel', '/panel/pengajuan', '/panel/penerima', '/panel/program', '/panel/laporan', '/panel/log', '/panel/pengguna', '/panel/peran', '/panel/informasi', '/panel/pengaturan'] as $url) {
        $this->get($url)->assertForbidden();
    }
});

test('petugas: modul kerja 200, administrasi 403, tanpa 500', function (): void {
    sebagai('petugas1@sibansos.test');

    $pengajuan = Pengajuan::firstOrFail();
    $penerima = PenerimaBantuan::firstOrFail();
    $program = Program::firstOrFail();
    $peran = Role::where('name', 'Petugas')->firstOrFail();
    $berkasMilik = BerkasPengajuan::firstOrFail();

    foreach (['/panel', '/panel/konfirmasi-hapus', '/panel/pengajuan', "/panel/pengajuan/{$pengajuan->id}", '/panel/penerima', "/panel/penerima/{$penerima->id}", '/panel/program', '/panel/program/create', "/panel/program/{$program->id}/edit", '/panel/laporan', '/panel/informasi', '/panel/informasi/create'] as $url) {
        $this->get($url)->assertOk();
    }

    $this->get("/berkas/{$berkasMilik->id}")->assertOk();

    foreach (['/panel/pengguna', '/panel/peran', "/panel/peran/{$peran->id}/edit", '/panel/pengaturan', '/panel/log'] as $url) {
        $this->get($url)->assertForbidden();
    }
});

test('administrator: semua halaman 200, tanpa 500', function (): void {
    sebagai('admin@sibansos.test');

    $pengguna = User::where('email', 'petugas1@sibansos.test')->firstOrFail();
    $peran = Role::where('name', 'Petugas')->firstOrFail();
    $info = InformasiPelayanan::firstOrFail();
    $pengajuan = Pengajuan::firstOrFail();
    $berkas = BerkasPengajuan::firstOrFail();

    foreach ([
        '/panel', '/panel/pengajuan', "/panel/pengajuan/{$pengajuan->id}",
        '/panel/penerima', '/panel/program', '/panel/program/create',
        '/panel/pengguna', '/panel/pengguna/create', "/panel/pengguna/{$pengguna->id}/edit",
        '/panel/peran', "/panel/peran/{$peran->id}/edit",
        '/panel/log', '/panel/laporan', '/panel/informasi', '/panel/informasi/create',
        "/panel/informasi/{$info->id}/edit", '/panel/pengaturan',
        "/berkas/{$berkas->id}",
    ] as $url) {
        $this->get($url)->assertOk();
    }
});

test('halaman uji desain hanya di local dan testing', function (): void {
    $this->get('/design')->assertOk();
    $this->get('/design/panel')->assertOk();

    expect(app()->environment())->toBe('testing');
});
