<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('halaman uji desain publik tampil lengkap tanpa JS', function () {
    $this->get('/design')
        ->assertOk()
        ->assertSee('Uji Desain Tenun Digital', false)
        ->assertSee('Diajukan', false)
        ->assertSee('Perlu Perbaikan', false)
        ->assertSee('Dalam Verifikasi', false)
        ->assertSee('Disetujui', false)
        ->assertSee('Ditolak', false)
        ->assertSee('12,47:1', false);
});

test('halaman uji desain panel tampil terang dan gelap berdampingan', function () {
    $this->get('/design/panel')
        ->assertOk()
        ->assertSee('Mode terang', false)
        ->assertSee('Mode gelap', false)
        ->assertSee('Dalam Verifikasi', false);
});

test('halaman login tampil dengan logo dan pengalih lihat sandi', function () {
    $this->get('/login')
        ->assertOk()
        ->assertSee('SIBANSOS SBD', false)
        ->assertSee('f-password', false)
        ->assertSee('Tampilkan kata sandi', false);
});
