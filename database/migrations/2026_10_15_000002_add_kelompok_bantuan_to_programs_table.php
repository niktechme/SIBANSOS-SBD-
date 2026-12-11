<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('programs', function (Blueprint $table): void {
            $table->string('kelompok_bantuan', 30)->nullable()->after('is_aktif')
                ->comment('Program sekelompok tidak boleh diajukan bersamaan oleh satu NIK');
            $table->index('kelompok_bantuan');
        });
    }

    public function down(): void
    {
        Schema::table('programs', function (Blueprint $table): void {
            $table->dropIndex(['kelompok_bantuan']);
            $table->dropColumn('kelompok_bantuan');
        });
    }
};
