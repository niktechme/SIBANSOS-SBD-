<?php

namespace App\Policies;

use App\Models\PenerimaBantuan;
use App\Models\User;

class PenerimaBantuanPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('penerima.kelola') || $user->hasRole('Masyarakat');
    }

    public function view(User $user, PenerimaBantuan $penerima): bool
    {
        return $user->can('penerima.kelola') || $penerima->pengajuan->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, PenerimaBantuan $penerima): bool
    {
        return false;
    }

    public function delete(User $user, PenerimaBantuan $penerima): bool
    {
        return $user->can('penerima.kelola');
    }
}
