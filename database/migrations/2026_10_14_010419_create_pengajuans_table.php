<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuans', function (Blueprint $table): void {
            $table->id();
            $table->string('nomor', 30)->nullable()->unique()->comment('Format BS-TAHUN-KODE_PROGRAM-URUT5');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('program_id')->constrained()->restrictOnDelete();
            $table->string('nama_lengkap', 120);
            $table->text('nik')->comment('Terenkripsi (cast encrypted)');
            $table->char('nik_terakhir', 4)->comment('4 digit terakhir NIK untuk cek status publik');
            $table->string('no_kk', 20)->nullable();
            $table->string('tempat_lahir', 60)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->text('alamat');
            $table->string('desa', 80);
            $table->string('kecamatan', 80);
            $table->string('no_hp', 20);
            $table->unsignedSmallInteger('anggota_keluarga')->default(1);
            $table->unsignedInteger('penghasilan_bulanan')->nullable();
            $table->text('alasan')->nullable();
            $table->string('status', 20)->default('diajukan');
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('user_id');
            $table->index('program_id');
            $table->index('nik_terakhir');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuans');
    }
};
