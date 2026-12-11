<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('informasi_pelayanans', function (Blueprint $table): void {
            $table->id();
            $table->string('judul', 160);
            $table->string('slug', 180)->unique();
            $table->text('isi')->comment('Teks biasa; dirender escape + paragraf, tanpa HTML mentah');
            $table->string('jenis', 20)->comment('pengumuman | jadwal_pelayanan | jadwal_penyaluran | libur_layanan | panduan');
            $table->foreignId('program_id')->nullable()->constrained()->nullOnDelete();
            $table->date('tanggal_tayang');
            $table->date('tanggal_berakhir')->nullable();
            $table->boolean('diterbitkan')->default(false);
            $table->foreignId('dibuat_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('jenis');
            $table->index('tanggal_tayang');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('informasi_pelayanans');
    }
};
