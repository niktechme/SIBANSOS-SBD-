<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class InformasiPelayanan extends Model
{
    /** @use HasFactory<InformasiPelayanan> */
    use HasFactory, SoftDeletes;

    public const JENIS_PENGUMUMAN = 'pengumuman';

    public const JENIS_JADWAL_PELAYANAN = 'jadwal_pelayanan';

    public const JENIS_JADWAL_PENYALURAN = 'jadwal_penyaluran';

    public const JENIS_LIBUR = 'libur_layanan';

    public const JENIS_PANDUAN = 'panduan';

    /** @return array<int, string> */
    public static function daftarJenis(): array
    {
        return [
            self::JENIS_PENGUMUMAN,
            self::JENIS_JADWAL_PELAYANAN,
            self::JENIS_JADWAL_PENYALURAN,
            self::JENIS_LIBUR,
            self::JENIS_PANDUAN,
        ];
    }

    public static function labelJenis(string $jenis): string
    {
        return match ($jenis) {
            self::JENIS_PENGUMUMAN => 'Pengumuman',
            self::JENIS_JADWAL_PELAYANAN => 'Jadwal Pelayanan',
            self::JENIS_JADWAL_PENYALURAN => 'Jadwal Penyaluran',
            self::JENIS_LIBUR => 'Libur Layanan',
            self::JENIS_PANDUAN => 'Panduan',
            default => $jenis,
        };
    }

    /** @var array<int, string> */
    protected $fillable = [
        'judul', 'slug', 'isi', 'jenis', 'program_id',
        'tanggal_tayang', 'tanggal_berakhir', 'diterbitkan', 'dibuat_oleh',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_tayang' => 'date',
            'tanggal_berakhir' => 'date',
            'diterbitkan' => 'boolean',
        ];
    }

    /** @return BelongsTo<Program, $this> */
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    /** @return BelongsTo<User, $this> */
    public function pembuat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuat_oleh');
    }

    /**
     * Sedang tayang: terbit + masuk rentang tanggal.
     *
     * @param  Builder<InformasiPelayanan>  $query
     */
    #[Scope]
    protected function tayang(Builder $query): void
    {
        $hariIni = now()->toDateString();

        $query->where('diterbitkan', true)
            ->whereDate('tanggal_tayang', '<=', $hariIni)
            ->where(fn (Builder $w) => $w->whereNull('tanggal_berakhir')->orWhereDate('tanggal_berakhir', '>=', $hariIni));
    }

    /**
     * Status tayang: draf | terjadwal | tayang | berakhir.
     */
    public function statusTayang(): string
    {
        if (! $this->diterbitkan) {
            return 'draf';
        }

        $hariIni = now()->toDateString();

        if ($this->tanggal_tayang->toDateString() > $hariIni) {
            return 'terjadwal';
        }

        if ($this->tanggal_berakhir !== null && $this->tanggal_berakhir->toDateString() < $hariIni) {
            return 'berakhir';
        }

        return 'tayang';
    }

    public static function labelStatus(string $status): string
    {
        return match ($status) {
            'draf' => 'Draf',
            'terjadwal' => 'Terjadwal',
            'berakhir' => 'Berakhir',
            default => 'Terbit',
        };
    }
}
