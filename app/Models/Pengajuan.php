<?php

namespace App\Models;

use App\Enums\StatusPengajuan;
use App\Support\NikHelper;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pengajuan extends Model
{
    /** @use HasFactory<Pengajuan> */
    use HasFactory, SoftDeletes;

    /** @var array<int, string> */
    protected $fillable = [
        'nomor', 'user_id', 'program_id', 'nama_lengkap', 'nik', 'nik_terakhir',
        'no_kk', 'tempat_lahir', 'tanggal_lahir', 'alamat', 'desa', 'kecamatan',
        'no_hp', 'anggota_keluarga', 'penghasilan_bulanan', 'alasan', 'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'nik' => 'encrypted',
            'tanggal_lahir' => 'date',
            'penghasilan_bulanan' => 'integer',
            'status' => StatusPengajuan::class,
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected static function booted(): void
    {
        // Indeks buta selalu mengikuti NIK (dekripsi dulu via cast).
        static::saving(function (Pengajuan $pengajuan): void {
            $pengajuan->nik_hash = $pengajuan->nik === null ? null : NikHelper::indeks($pengajuan->nik);
        });
    }

    /** @return BelongsTo<Program, $this> */
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    /** @return HasMany<BerkasPengajuan, $this> */
    public function berkas(): HasMany
    {
        return $this->hasMany(BerkasPengajuan::class);
    }

    /** @return HasMany<BerkasPengajuan, $this> */
    public function berkasAktif(): HasMany
    {
        return $this->hasMany(BerkasPengajuan::class)->whereNull('diganti_pada');
    }

    /** @return HasMany<BerkasPengajuan, $this> */
    public function berkasRiwayat(): HasMany
    {
        return $this->hasMany(BerkasPengajuan::class)->whereNotNull('diganti_pada')->latest('diganti_pada');
    }

    /** @return HasMany<RiwayatStatus, $this> */
    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatStatus::class)->oldest();
    }

    /** @return HasOne<PenerimaBantuan, $this> */
    public function penerima(): HasOne
    {
        return $this->hasOne(PenerimaBantuan::class);
    }

    /**
     * Keputusan final PERTAMA (untuk rata-rata lama proses).
     */
    public function keputusanFinal(): ?RiwayatStatus
    {
        return $this->riwayat->first(
            fn (RiwayatStatus $r): bool => in_array($r->ke_status->value, ['disetujui', 'ditolak'], true)
        );
    }

    /**
     * Nama petugas pemroses; null bila belum disentuh petugas.
     */
    public function verifikator(): ?User
    {
        $keputusan = $this->keputusanFinal();

        if ($keputusan?->user) {
            return $keputusan->user;
        }

        $terakhir = $this->riwayat->last();

        if ($terakhir?->user && $terakhir->user_id !== $this->user_id) {
            return $terakhir->user;
        }

        return null;
    }

    #[Scope]
    protected function berstatus(Builder $query, StatusPengajuan $status): void
    {
        $query->where('status', $status);
    }
}
