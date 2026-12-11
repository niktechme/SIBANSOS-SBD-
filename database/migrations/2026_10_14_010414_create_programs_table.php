<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table): void {
            $table->id();
            $table->string('kode', 10)->unique()->comment('Kode program, dipakai pada nomor pengajuan');
            $table->string('nama', 120);
            $table->text('deskripsi');
            $table->text('persyaratan');
            $table->text('prosedur');
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->boolean('is_aktif')->default(true);
            $table->timestamps();
            $table->softDeletes();

            $table->index('is_aktif');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
