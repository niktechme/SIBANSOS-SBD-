<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_statuses', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('pengajuan_id')->constrained()->cascadeOnDelete();
            $table->string('dari_status', 20)->nullable();
            $table->string('ke_status', 20);
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete()->comment('Verifikator/pelaku perubahan');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index('pengajuan_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_statuses');
    }
};
