<?php

namespace App\Policies;

use App\Models\User;

/**
 * Accounts are managed by admins only (UserResource::canViewAny). Nobody can
 * delete their own account: that also guarantees the last admin stays.
 */
class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function view(User $user, User $model): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, User $model): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, User $model): bool
    {
        return $user->isAdmin() && $model->isNot($user);
    }

    public function deleteAny(User $user): bool
    {
        return $user->isAdmin();
    }
}
