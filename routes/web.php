<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Panel\BerkasController;
use App\Http\Controllers\Panel\DashboardController;
use App\Http\Controllers\Panel\InformasiController;
use App\Http\Controllers\Panel\KonfirmasiHapusController;
use App\Http\Controllers\Panel\LaporanController;
use App\Http\Controllers\Panel\LogController;
use App\Http\Controllers\Panel\PenerimaController;
use App\Http\Controllers\Panel\PengajuanController;
use App\Http\Controllers\Panel\PengaturanController;
use App\Http\Controllers\Panel\PenggunaController;
use App\Http\Controllers\Panel\PeranController;
use App\Http\Controllers\Panel\ProgramController;
use App\Http\Controllers\Portal\BerandaController;
use App\Http\Controllers\Portal\BuktiController;
use App\Http\Controllers\Portal\CekStatusController;
use App\Http\Controllers\Portal\InformasiPublikController;
use App\Http\Controllers\Portal\PengajuanPublikController;
use App\Http\Controllers\Portal\ProgramPublikController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');

Route::get('/program', [ProgramPublikController::class, 'index'])->name('program.index');
Route::get('/program/{program:kode}', [ProgramPublikController::class, 'show'])->name('program.show');

Route::get('/cek-status', [CekStatusController::class, 'show'])->name('cek-status.show');
Route::post('/cek-status', [CekStatusController::class, 'lookup'])->name('cek-status.lookup');

Route::get('/informasi', [InformasiPublikController::class, 'index'])->name('informasi.index');
Route::get('/informasi/{informasi:slug}', [InformasiPublikController::class, 'show'])->name('informasi.show');

Route::middleware('auth')->group(function (): void {
    Route::get('/pengajuan/buat', [PengajuanPublikController::class, 'create'])->name('pengajuan.buat');
    Route::post('/pengajuan', [PengajuanPublikController::class, 'store'])->middleware('throttle:10,1')->name('pengajuan.simpan');
    Route::get('/pengajuan-saya', [PengajuanPublikController::class, 'milik'])->name('pengajuan.milik');
    Route::get('/pengajuan-saya/{pengajuan}', [PengajuanPublikController::class, 'lihat'])->name('pengajuan.lihat');
    Route::get('/pengajuan-saya/{pengajuan}/perbaiki', [PengajuanPublikController::class, 'perbaiki'])->name('pengajuan.perbaiki');
    Route::put('/pengajuan-saya/{pengajuan}/perbaiki', [PengajuanPublikController::class, 'kirimPerbaikan'])->name('pengajuan.kirim-perbaikan');
    Route::get('/pengajuan-saya/{pengajuan}/bukti', [BuktiController::class, 'unduh'])->name('pengajuan.bukti');
    Route::get('/berkas/{berkas}', [BerkasController::class, 'unduh'])->name('berkas.unduh');
});

Route::get('/design', function () {
    abort_unless(app()->environment(['local', 'testing']), 404);

    return view('design');
})->name('design');

Route::get('/design/panel', function () {
    abort_unless(app()->environment(['local', 'testing']), 404);

    return view('design.panel');
})->name('design.panel');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1');
    Route::get('/register', [RegisterController::class, 'show'])->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:5,1');
});

Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:Administrator|Petugas'])->prefix('panel')->name('panel.')->group(function (): void {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('konfirmasi-hapus', KonfirmasiHapusController::class)->name('konfirmasi-hapus');

    Route::resource('program', ProgramController::class)->except(['show'])->middleware('permission:program.kelola');

    Route::middleware('permission:pengajuan.kelola')->group(function (): void {
        Route::get('pengajuan', [PengajuanController::class, 'index'])->name('pengajuan.index');
        Route::get('pengajuan/{pengajuan}', [PengajuanController::class, 'show'])->name('pengajuan.show');
        Route::patch('pengajuan/{pengajuan}/status', [PengajuanController::class, 'ubahStatus'])->name('pengajuan.status');
        Route::delete('pengajuan/{pengajuan}', [PengajuanController::class, 'destroy'])->name('pengajuan.destroy');
    });

    Route::middleware('permission:penerima.kelola')->group(function (): void {
        Route::get('penerima', [PenerimaController::class, 'index'])->name('penerima.index');
        Route::get('penerima/{penerima}', [PenerimaController::class, 'show'])->name('penerima.show');
    });

    Route::resource('pengguna', PenggunaController::class)->except(['show'])->middleware('permission:pengguna.kelola');

    Route::middleware('permission:peran.kelola')->group(function (): void {
        Route::get('peran', [PeranController::class, 'index'])->name('peran.index');
        Route::get('peran/{peran}/edit', [PeranController::class, 'edit'])->name('peran.edit');
        Route::put('peran/{peran}', [PeranController::class, 'update'])->name('peran.update');
    });

    Route::get('log', [LogController::class, 'index'])->middleware('permission:log.lihat')->name('log.index');

    Route::resource('informasi', InformasiController::class)->except(['show'])->middleware('permission:informasi.kelola');

    Route::middleware('permission:pengaturan.kelola')->group(function (): void {
        Route::get('pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::put('pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');
        Route::delete('pengaturan/logo', [PengaturanController::class, 'hapusLogo'])->name('pengaturan.logo.hapus');
    });

    Route::middleware('permission:laporan.lihat')->group(function (): void {
        Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');
        Route::get('laporan/excel', [LaporanController::class, 'excel'])->name('laporan.excel');
        Route::post('laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
    });
});
