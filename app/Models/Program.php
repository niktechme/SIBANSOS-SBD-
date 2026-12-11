<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Program extends Model
{
    /** @use HasFactory<Program> */
    use HasFactory, SoftDeletes;

    /** @var array<int, string> */
    protected $fillable = ['kode', 'nama', 'deskripsi', 'syarat_kelayakan', 'persyaratan', 'prosedur', 'tanggal_mulai', 'tanggal_selesai', 'is_aktif', 'kelompok_bantuan', 'dokumen_wajib'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'is_aktif' => 'boolean',
            'dokumen_wajib' => 'array',
        ];
    }

    /** @return HasMany<SyaratBerkas, $this> */
    public function syaratBerkas(): HasMany
    {
        return $this->hasMany(SyaratBerkas::class)->orderBy('urutan');
    }

    /** @return HasMany<Pengajuan, $this> */
    public function pengajuans(): HasMany
    {
        return $this->hasMany(Pengajuan::class);
    }

    /** @return HasMany<PenerimaBantuan, $this> */
    public function penerimaBantuans(): HasMany
    {
        return $this->hasMany(PenerimaBantuan::class);
    }
}
