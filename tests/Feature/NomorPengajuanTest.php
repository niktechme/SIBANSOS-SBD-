<?php

use App\Models\Pengajuan;
use App\Models\Program;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('nomor berurutan per program dan dijamin unik', function (): void {
    $program = Program::factory()->create(['kode' => 'UJI']);

    $nomor = [];
    for ($i = 0; $i < 5; $i++) {
        $p = Pengajuan::factory()->create(['program_id' => $program->id]);
        $nomor[] = $p->nomor;
    }

    $tahun = now()->format('Y');
    expect($nomor)->toBe([
        "BS-{$tahun}-UJI-00001",
        "BS-{$tahun}-UJI-00002",
        "BS-{$tahun}-UJI-00003",
        "BS-{$tahun}-UJI-00004",
        "BS-{$tahun}-UJI-00005",
    ]);
});

test('urutan di-reset per program dan per tahun', function (): void {
    $a = Program::factory()->create(['kode' => 'AAA']);
    $b = Program::factory()->create(['kode' => 'BBB']);

    $pa = Pengajuan::factory()->create(['program_id' => $a->id]);
    $pb = Pengajuan::factory()->create(['program_id' => $b->id]);

    $tahun = now()->format('Y');
    expect($pa->nomor)->toBe("BS-{$tahun}-AAA-00001")
        ->and($pb->nomor)->toBe("BS-{$tahun}-BBB-00001");
});

test('pembuatan cepat beruntun tetap unik', function (): void {
    $program = Program::factory()->create(['kode' => 'LKS']);

    $daftar = Pengajuan::factory()->count(10)->create(['program_id' => $program->id]);

    expect($daftar->pluck('nomor')->unique())->toHaveCount(10);
    expect(Pengajuan::where('program_id', $program->id)->max('nomor'))->toEndWith('-00010');
});
