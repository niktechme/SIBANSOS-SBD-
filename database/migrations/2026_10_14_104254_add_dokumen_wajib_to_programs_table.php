<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('programs', function (Blueprint $table): void {
            $table->json('dokumen_wajib')->nullable()->after('prosedur')->comment('Daftar jenis berkas wajib, mis. ["ktp","kk"]');
        });
    }

    public function down(): void
    {
        Schema::table('programs', function (Blueprint $table): void {
            $table->dropColumn('dokumen_wajib');
        });
    }
};
