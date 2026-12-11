<?php

use App\Models\InformasiPelayanan;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Activitylog\Models\Activity;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed();
});

function masukInformasi(string $email): User
{
    $user = User::where('email', $email)->firstOrFail();
    test()->actingAs($user);

    return $user;
}

function dataInformasi(array $lebih = []): array
{
    return array_merge([
        'judul' => 'Jadwal pelayanan minggu ini',
        'isi' => "Loket buka Senin sampai Jumat.\n\nBawa KTP asli.",
        'jenis' => InformasiPelayanan::JENIS_PENGUMUMAN,
        'program_id' => '',
        'tanggal_tayang' => now()->toDateString(),
        'tanggal_berakhir' => now()->addDays(10)->toDateString(),
        'diterbitkan' => '1',
    ], $lebih);
}

test('petugas bisa crud informasi', function (): void {
    masukInformasi('petugas1@sibansos.test');

    $this->get('/panel/informasi')->assertOk();

    $this->post('/panel/informasi', dataInformasi())
        ->assertRedirect('/panel/informasi');

    $info = InformasiPelayanan::where('slug', 'jadwal-pelayanan-minggu-ini')->firstOrFail();

    expect($info->statusTayang())->toBe('tayang');

    $this->get("/panel/informasi/{$info->id}/edit")->assertOk();

    $this->put("/panel/informasi/{$info->id}", dataInformasi(['judul' => 'Jadwal pelayanan diubah']))
        ->assertRedirect('/panel/informasi');

    $this->delete("/panel/informasi/{$info->id}")->assertRedirect('/panel/informasi');

    $this->assertSoftDeleted('informasi_pelayanans', ['id' => $info->id]);
});

test('tanggal berakhir sebelum tayang ditolak', function (): void {
    masukInformasi('petugas1@sibansos.test');

    $this->post('/panel/informasi', dataInformasi([
        'tanggal_tayang' => now()->toDateString(),
        'tanggal_berakhir' => now()->subDay()->toDateString(),
    ]))->assertSessionHasErrors('tanggal_berakhir');
});

test('masyarakat tidak bisa membuka panel informasi', function (): void {
    $info = InformasiPelayanan::firstOrFail();

    masukInformasi('warga1@sibansos.test');

    $this->get('/panel/informasi')->assertForbidden();
    $this->post('/panel/informasi', dataInformasi())->assertForbidden();
    $this->put("/panel/informasi/{$info->id}", dataInformasi())->assertForbidden();
    $this->delete("/panel/informasi/{$info->id}")->assertForbidden();
});

test('draf dan yang berakhir tidak tampil di portal', function (): void {
    $draf = InformasiPelayanan::where('diterbitkan', false)->firstOrFail();
    $kadaluarsa = InformasiPelayanan::whereNotNull('tanggal_berakhir')
        ->whereDate('tanggal_berakhir', '<', now()->toDateString())
        ->firstOrFail();

    $this->get('/informasi')->assertOk()
        ->assertDontSee($draf->judul, false)
        ->assertDontSee($kadaluarsa->judul, false);

    $this->get("/informasi/{$draf->slug}")->assertNotFound();
    $this->get("/informasi/{$kadaluarsa->slug}")->assertNotFound();
});

test('informasi terkait program tampil di detail program', function (): void {
    $pkh = Program::where('kode', 'PKH')->firstOrFail();
    $terkait = InformasiPelayanan::tayang()->where('program_id', $pkh->id)->firstOrFail();

    $this->get('/program/PKH')->assertOk()->assertSee($terkait->judul, false);
});

test('beranda menampilkan tiga informasi terbaru', function (): void {
    $this->get('/')->assertOk()->assertSee('Informasi terbaru', false);

    $tiga = InformasiPelayanan::tayang()->latest('tanggal_tayang')->limit(3)->get();

    expect($tiga)->toHaveCount(3);

    foreach ($tiga as $info) {
        $this->get('/')->assertSee($info->judul, false);
    }
});

test('skrip pada isi tidak dieksekusi', function (): void {
    masukInformasi('petugas1@sibansos.test');

    $this->post('/panel/informasi', dataInformasi([
        'judul' => 'Uji skrip berbahaya',
        'isi' => '<script>alert("xss")</script> Waspada.',
    ]))->assertRedirect('/panel/informasi');

    $info = InformasiPelayanan::where('slug', 'uji-skrip-berbahaya')->firstOrFail();

    $this->get("/informasi/{$info->slug}")
        ->assertOk()
        ->assertDontSee('<script>', false)
        ->assertSee('&lt;script&gt;', false);
});

test('aksi informasi tercatat di log', function (): void {
    masukInformasi('petugas1@sibansos.test');

    $this->post('/panel/informasi', dataInformasi(['judul' => 'Untuk log aktivitas']));

    expect(Activity::where('description', 'like', '%informasi%')->exists())->toBeTrue();
});
