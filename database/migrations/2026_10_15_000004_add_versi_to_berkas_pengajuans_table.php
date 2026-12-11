<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('berkas_pengajuans', function (Blueprint $table): void {
            $table->foreignId('syarat_berkas_id')->nullable()->after('pengajuan_id')
                ->constrained()->nullOnDelete()->comment('Slot syarat asal; null untuk data lama (cocok via nama)');
            $table->timestamp('diganti_pada')->nullable()->after('ukuran_byte')
                ->comment('Terisi bila diganti saat perbaikan; baris dipertahankan untuk audit');
        });
    }

    public function down(): void
    {
        Schema::table('berkas_pengajuans', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('syarat_berkas_id');
            $table->dropColumn('diganti_pada');
        });
    }
};
