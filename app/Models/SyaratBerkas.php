<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SyaratBerkas extends Model
{
    /** @use HasFactory<SyaratBerkas> */
    use HasFactory;

    public const JENIS_DOKUMEN_ATAU_GAMBAR = 'dokumen_atau_gambar';

    public const JENIS_GAMBAR_SAJA = 'gambar_saja';

    /** @return array<int, string> */
    public static function daftarJenis(): array
    {
        return [self::JENIS_DOKUMEN_ATAU_GAMBAR, self::JENIS_GAMBAR_SAJA];
    }

    public static function labelJenis(string $jenis): string
    {
        return match ($jenis) {
            self::JENIS_GAMBAR_SAJA => 'Foto saja (JPG/PNG)',
            default => 'Dokumen atau foto (JPG/PNG/PDF)',
        };
    }

    /** @var array<int, string> */
    protected $fillable = ['program_id', 'nama', 'wajib', 'jenis_berkas', 'urutan', 'keterangan'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'wajib' => 'boolean',
        ];
    }

    /** @return BelongsTo<Program, $this> */
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }
}
