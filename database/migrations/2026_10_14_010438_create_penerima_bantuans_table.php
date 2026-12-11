<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penerima_bantuans', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('pengajuan_id')->unique()->constrained()->cascadeOnDelete()->comment('Turunan pengajuan disetujui, bukan input terpisah');
            $table->foreignId('program_id')->constrained()->restrictOnDelete();
            $table->string('periode', 10)->comment('Mis. 2026');
            $table->foreignId('ditetapkan_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->text('keterangan')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('program_id');
            $table->index('periode');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penerima_bantuans');
    }
};
