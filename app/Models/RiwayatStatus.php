<?php

namespace App\Models;

use App\Enums\StatusPengajuan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatStatus extends Model
{
    /** @use HasFactory<RiwayatStatus> */
    use HasFactory;

    /** @var array<int, string> */
    protected $fillable = ['pengajuan_id', 'dari_status', 'ke_status', 'user_id', 'catatan'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'dari_status' => StatusPengajuan::class,
            'ke_status' => StatusPengajuan::class,
        ];
    }

    /** @return BelongsTo<Pengajuan, $this> */
    public function pengajuan(): BelongsTo
    {
        return $this->belongsTo(Pengajuan::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
