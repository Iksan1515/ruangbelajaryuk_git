<?php
// [FILE BARU] app/Policies/MaterialPolicy.php

namespace App\Policies;

use App\Models\Material;
use App\Models\User;

class MaterialPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Material $material): bool
    {
        if ($user->isAdmin() || $material->user_id === $user->id) {
            return true;
        }

        return $material->status === 'publish';
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isGuru();
    }

    public function update(User $user, Material $material): bool
    {
        return $user->isAdmin() || $material->user_id === $user->id;
    }

    public function delete(User $user, Material $material): bool
    {
        return $user->isAdmin() || $material->user_id === $user->id;
    }

    public function download(User $user, Material $material): bool
    {
        return $this->view($user, $material);
    }
}