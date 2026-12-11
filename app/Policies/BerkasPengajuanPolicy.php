<?php

namespace App\Policies;

use App\Models\BerkasPengajuan;
use App\Models\User;

class BerkasPengajuanPolicy
{
    public function view(User $user, BerkasPengajuan $berkas): bool
    {
        return $user->can('pengajuan.kelola') || $berkas->pengajuan->user_id === $user->id;
    }

    public function delete(User $user, BerkasPengajuan $berkas): bool
    {
        return $user->can('pengajuan.kelola') || $user->can('update', $berkas->pengajuan);
    }
}
