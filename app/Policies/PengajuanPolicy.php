<?php

namespace App\Policies;

use App\Enums\StatusPengajuan;
use App\Models\Pengajuan;
use App\Models\User;

class PengajuanPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('pengajuan.kelola') || $user->hasRole('Masyarakat');
    }

    public function view(User $user, Pengajuan $pengajuan): bool
    {
        return $user->can('pengajuan.kelola') || $pengajuan->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->can('pengajuan.kelola') || $user->hasRole('Masyarakat');
    }

    public function update(User $user, Pengajuan $pengajuan): bool
    {
        if ($user->can('pengajuan.kelola')) {
            return true;
        }

        return $pengajuan->user_id === $user->id && $pengajuan->status === StatusPengajuan::PerluPerbaikan;
    }

    public function delete(User $user, Pengajuan $pengajuan): bool
    {
        return $user->can('pengajuan.kelola');
    }
}
