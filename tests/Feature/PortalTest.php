<?php

use App\Models\Pengajuan;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    Storage::fake('berkas');
    $this->seed();
});

function pengajuanCair(): array
{
    $program = Program::where('kode', 'PKH')->firstOrFail();
    $berkas = [];
    foreach ($program->syaratBerkas->where('wajib', true)->values() as $i => $row) {
        $berkas[$row->id] = UploadedFile::fake()->create('dok'.$i.'.pdf', 200, 'application/pdf');
    }

    return [
        'nama_lengkap' => 'Warga Uji',
        'nik' => '1234567890123456',
        'no_kk' => '1234567890123456',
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
        'program_id' => $program->id,
        'pernyataan' => '1',
        'berkas' => $berkas,
    ];
}

function idBerkas(string $nama): int
{
    return Program::where('kode', 'PKH')->firstOrFail()->syaratBerkas->firstWhere('nama', $nama)->id;
}

test('tamu diarahkan masuk saat membuka form pengajuan', function (): void {
    $this->get('/pengajuan/buat')->assertRedirect('/login');
});

test('masyarakat bisa mengirim pengajuan lengkap', function (): void {
    $this->actingAs(User::where('email', 'warga1@sibansos.test')->firstOrFail());

    $respon = $this->post('/pengajuan', pengajuanCair());

    $pengajuan = Pengajuan::where('nik_terakhir', '3456')->firstOrFail();
    $respon->assertRedirect("/pengajuan-saya/{$pengajuan->id}");

    expect($pengajuan->nomor)->toMatch('/^BS-\d{4}-PKH-\d{5}$/')
        ->and($pengajuan->berkas)->toHaveCount(2)
        ->and($pengajuan->riwayat)->toHaveCount(1);
});

test('pengajuan tanpa berkas wajib ditolak validasi', function (): void {
    $this->actingAs(User::where('email', 'warga1@sibansos.test')->firstOrFail());

    $data = pengajuanCair();
    unset($data['berkas']);

    $this->post('/pengajuan', $data)->assertSessionHasErrors(['berkas.'.idBerkas('KTP'), 'berkas.'.idBerkas('Kartu Keluarga')]);
});

test('cek status cocok menampilkan linimasa', function (): void {
    $pengajuan = Pengajuan::firstOrFail();

    $this->post('/cek-status', ['nomor' => $pengajuan->nomor, 'nik_akhir' => $pengajuan->nik_terakhir])
        ->assertOk()
        ->assertSee($pengajuan->nomor, false);
});

test('cek status salah menampilkan pesan ramah', function (): void {
    $pengajuan = Pengajuan::firstOrFail();

    $this->post('/cek-status', ['nomor' => $pengajuan->nomor, 'nik_akhir' => '0000'])
        ->assertOk()
        ->assertSee('tidak cocok', false);
});

test('pemohon tidak bisa membuka milik orang lain', function (): void {
    $warga = User::where('email', 'warga1@sibansos.test')->firstOrFail();
    $this->actingAs($warga);

    $orang = Pengajuan::where('user_id', '!=', $warga->id)->firstOrFail();

    $this->get("/pengajuan-saya/{$orang->id}")->assertForbidden();
    $this->get("/pengajuan-saya/{$orang->id}/bukti")->assertForbidden();
});

test('form kosong ditolak dengan galat kolom wajib', function (): void {
    $this->actingAs(User::where('email', 'warga1@sibansos.test')->firstOrFail());

    $this->post('/pengajuan', [])->assertSessionHasErrors([
        'nama_lengkap', 'nik', 'no_kk', 'alamat', 'desa', 'kecamatan',
        'no_hp', 'anggota_keluarga', 'program_id', 'pernyataan',
    ]);

    $program = Program::where('kode', 'PKH')->firstOrFail();
    $wajib = $program->syaratBerkas->where('wajib', true)->values();

    $data = pengajuanCair();
    unset($data['berkas']);

    $this->post('/pengajuan', $data)
        ->assertSessionHasErrors($wajib->map(fn ($r): string => 'berkas.'.$r->id)->all());
});

test('nik 15 angka ditolak', function (): void {
    $this->actingAs(User::where('email', 'warga1@sibansos.test')->firstOrFail());

    $data = pengajuanCair();
    $data['nik'] = '123456789012345';

    $this->post('/pengajuan', $data)->assertSessionHasErrors(['nik']);
});

test('file teks berganti ekstensi pdf ditolak server', function (): void {
    $this->actingAs(User::where('email', 'warga1@sibansos.test')->firstOrFail());

    $path = tempnam(sys_get_temp_dir(), 'up').'.pdf';
    file_put_contents($path, 'ini teks biasa bukan pdf');

    $data = pengajuanCair();
    $data['berkas'][idBerkas('KTP')] = new UploadedFile($path, 'jahat.pdf', 'application/pdf', null, true);

    $this->post('/pengajuan', $data)->assertSessionHasErrors(['berkas.'.idBerkas('KTP')]);
});

test('berkas di atas 2 MB ditolak dengan pesan benar', function (): void {
    $this->actingAs(User::where('email', 'warga1@sibansos.test')->firstOrFail());

    $data = pengajuanCair();
    $data['berkas'][idBerkas('KTP')] = UploadedFile::fake()->create('besar.pdf', 3000, 'application/pdf');

    $this->post('/pengajuan', $data)
        ->assertSessionHasErrors(['berkas.'.idBerkas('KTP')]);
});

test('foto rumah berformat pdf ditolak', function (): void {
    $this->actingAs(User::where('email', 'warga1@sibansos.test')->firstOrFail());

    $data = pengajuanCair();
    $data['berkas'][idBerkas('Foto rumah')] = UploadedFile::fake()->create('rumah.pdf', 200, 'application/pdf');

    $this->post('/pengajuan', $data)->assertSessionHasErrors(['berkas.'.idBerkas('Foto rumah')]);
});

test('kirim tanpa centang pernyataan ditolak', function (): void {
    $this->actingAs(User::where('email', 'warga1@sibansos.test')->firstOrFail());

    $data = pengajuanCair();
    unset($data['pernyataan']);

    $this->post('/pengajuan', $data)->assertSessionHasErrors(['pernyataan']);
});

test('cek status dibatasi 10 kali dengan pesan ramah', function (): void {
    $pengajuan = Pengajuan::firstOrFail();

    for ($i = 0; $i < 10; $i++) {
        $this->post('/cek-status', ['nomor' => $pengajuan->nomor, 'nik_akhir' => '0000']);
    }

    $this->post('/cek-status', ['nomor' => $pengajuan->nomor, 'nik_akhir' => '0000'])
        ->assertOk()
        ->assertSee('Terlalu banyak percobaan, coba lagi beberapa menit lagi.', false);
});

test('wizard menampilkan kolom berkas sesuai data program', function (): void {
    $this->actingAs(User::where('email', 'warga1@sibansos.test')->firstOrFail());

    $this->get('/pengajuan/buat')
        ->assertOk()
        ->assertSee('Berkas untuk program', false)
        ->assertSee('Foto rumah', false);
});

test('pemilik bisa mengunduh bukti pdf', function (): void {
    $warga = User::where('email', 'warga1@sibansos.test')->firstOrFail();
    $this->actingAs($warga);

    $milik = Pengajuan::where('user_id', $warga->id)->firstOrFail();

    $this->get("/pengajuan-saya/{$milik->id}/bukti")
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
});

test('nik selalu disamarkan di portal publik', function (): void {
    $pengajuan = Pengajuan::firstOrFail();

    $this->post('/cek-status', ['nomor' => $pengajuan->nomor, 'nik_akhir' => $pengajuan->nik_terakhir])
        ->assertOk()
        ->assertSee('************', false)
        ->assertDontSee($pengajuan->nik, false);
});

test('navigasi publik menandai halaman aktif', function (): void {
    $this->get('/program')
        ->assertOk()
        ->assertSee('href="/program"', false)
        ->assertSee('aria-current="page"', false);

    $this->get('/cek-status')
        ->assertOk()
        ->assertSee('href="/cek-status"', false)
        ->assertSee('aria-current="page"', false);
});

test('langkah empat punya ringkasan berkas tanpa js', function (): void {
    $warga = User::where('email', 'warga1@sibansos.test')->firstOrFail();
    $this->actingAs($warga);

    $this->get('/pengajuan/buat')
        ->assertOk()
        ->assertSee('Berkas yang akan dikirim', false)
        ->assertSee('Berkas akan dikirim sesuai pilihan Anda', false)
        ->assertSee('Pratinjau berkas', false);
});
