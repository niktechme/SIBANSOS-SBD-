<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('syarat_berkas', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('program_id')->constrained()->cascadeOnDelete();
            $table->string('nama', 80);
            $table->boolean('wajib')->default(true);
            $table->string('jenis_berkas', 20)->default('dokumen_atau_gambar')->comment('dokumen_atau_gambar | gambar_saja');
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->string('keterangan', 160)->nullable();
            $table->timestamps();

            $table->index(['program_id', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('syarat_berkas');
    }
};
