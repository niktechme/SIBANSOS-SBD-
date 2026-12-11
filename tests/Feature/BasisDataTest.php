<?php

use App\Enums\StatusPengajuan;
use App\Models\BerkasPengajuan;
use App\Models\PenerimaBantuan;
use App\Models\Pengajuan;
use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    Storage::fake('berkas');
    $this->seed();
});

test('seed membuat peran program dan pengajuan contoh', function (): void {
    expect(Role::count())->toBe(3)
        ->and(Program::count())->toBe(4)
        ->and(Pengajuan::count())->toBe(20);
});

test('nomor pengajuan mengikuti format BS-TAHUN-KODE-URUT', function (): void {
    Pengajuan::each(function (Pengajuan $p): void {
        expect($p->nomor)->toMatch('/^BS-\d{4}-[A-Z]+-\d{5}$/');
    });
});

test('nik tersimpan terenkripsi dan empat digit terakhir cocok', function (): void {
    $pengajuan = Pengajuan::firstOrFail();

    expect($pengajuan->getAttributes()['nik'])->not->toBe($pengajuan->nik)
        ->and($pengajuan->nik_terakhir)->toBe(substr($pengajuan->nik, -4));
});

test('penerima hanya berasal dari pengajuan disetujui', function (): void {
    $disetujui = Pengajuan::berstatus(StatusPengajuan::Disetujui)->count();

    expect(PenerimaBantuan::count())->toBe($disetujui)
        ->and(BerkasPengajuan::count())->toBe(80);
});

test('entri riwayat pertama selalu pengajuan dibuat', function (): void {
    Pengajuan::with('riwayat')->each(function (Pengajuan $p): void {
        $pertama = $p->riwayat->firstOrFail();

        expect($pertama->dari_status)->toBeNull()
            ->and($pertama->ke_status)->toBe(StatusPengajuan::Diajukan);
    });
});

test('tidak ada dua transisi identik berturutan', function (): void {
    Pengajuan::with('riwayat')->each(function (Pengajuan $p): void {
        $jejak = $p->riwayat->map(fn ($r) => [
            $r->dari_status?->value,
            $r->ke_status->value,
        ])->all();

        foreach ($jejak as $i => $pasangan) {
            if ($i === 0) {
                continue;
            }

            expect($pasangan)->not->toBe($jejak[$i - 1]);
        }
    });
});

test('syarat berkas seed bersih dan lengkap', function (): void {
    Program::with('syaratBerkas')->each(function (Program $p): void {
        expect($p->syaratBerkas)->not->toBeEmpty();

        foreach ($p->syaratBerkas as $row) {
            expect($row->nama)->not->toMatch('/^\d+[.)]/');
        }

        expect($p->syaratBerkas->where('wajib', true))->not->toBeEmpty();
    });

    $bltdd = Program::where('kode', 'BLTDD')->firstOrFail();

    expect($bltdd->syaratBerkas->firstWhere('nama', 'SKTM')->wajib)->toBeTrue();
});
