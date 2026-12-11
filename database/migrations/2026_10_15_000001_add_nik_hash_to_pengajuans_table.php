<?php

use App\Models\Pengajuan;
use App\Support\NikHelper;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengajuans', function (Blueprint $table): void {
            $table->string('nik_hash', 64)->nullable()->after('nik_terakhir')
                ->comment('HMAC-SHA256 NIK untuk cek ganda tanpa dekripsi massal');
            $table->index('nik_hash');
        });

        // Isi untuk pengajuan lama (dekripsi per baris memakai APP_KEY).
        // saveQuietly agar tidak memicu event; indeks diisi eksplisit.
        Pengajuan::query()->whereNull('nik_hash')->chunkById(200, function ($baris): void {
            foreach ($baris as $pengajuan) {
                $pengajuan->nik_hash = NikHelper::indeks($pengajuan->nik);
                $pengajuan->saveQuietly();
            }
        });
    }

    public function down(): void
    {
        Schema::table('pengajuans', function (Blueprint $table): void {
            $table->dropIndex(['nik_hash']);
            $table->dropColumn('nik_hash');
        });
    }
};
