<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BerkasPengajuan extends Model
{
    /** @use HasFactory<BerkasPengajuan> */
    use HasFactory;

    public const JENIS = ['ktp', 'kk', 'sktm', 'foto_rumah', 'lainnya'];

    /** @var array<int, string> */
    protected $fillable = ['pengajuan_id', 'syarat_berkas_id', 'jenis', 'nama_file', 'path', 'mime', 'ukuran_byte', 'diganti_pada'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'ukuran_byte' => 'integer',
            'diganti_pada' => 'datetime',
        ];
    }

    /** @return BelongsTo<Pengajuan, $this> */
    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(Pengajuan::class);
    }

    /** @return BelongsTo<SyaratBerkas, $this> */
    public function syarat(): BelongsTo
    {
        return $this->belongsTo(SyaratBerkas::class, 'syarat_berkas_id');
    }
}
