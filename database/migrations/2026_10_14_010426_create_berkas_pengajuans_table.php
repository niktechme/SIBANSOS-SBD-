<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('berkas_pengajuans', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained()->cascadeOnDelete();
            $table->string('jenis', 30)->comment('ktp, kk, sktm, foto_rumah, lainnya');
            $table->string('nama_file', 160);
            $table->string('path', 220)->comment('Path relatif pada disk privat berkas');
            $table->string('mime', 80);
            $table->unsignedInteger('ukuran_byte');
            $table->timestamps();

            $table->index(['pengajuan_id', 'jenis']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('berkas_pengajuans');
    }
};
