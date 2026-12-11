<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturans', function (Blueprint $table): void {
            $table->id();
            $table->string('kunci', 80)->unique()->comment('Kunci pengaturan, mis. app.nama');
            $table->text('nilai')->nullable()->comment('Nilai mentah (string); tipe asli di kolom tipe');
            $table->string('tipe', 20)->default('string')->comment('string | teks | integer | boolean | gambar');
            $table->string('grup', 30)->comment('identitas | penandatangan | aturan | kontak | layanan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturans');
    }
};
