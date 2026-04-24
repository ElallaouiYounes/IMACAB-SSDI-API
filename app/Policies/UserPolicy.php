<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $authUser): bool
    {
        return $authUser->role === 'super';
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $authUser, User $target): bool
    {
        if ($target->is_protected && ! $authUser->is_protected) {
            return false;
        }

        return true;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $authUser, string $role = 'sub', bool $isProtected = false): bool
    {
        if ($authUser->is_protected) {
            return true;
        }
        return $role === 'sub' && ! $isProtected;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $authUser, User $target): bool
    {
        if ($target->id === $authUser->id) {
            return false;
        }

        if ($target->is_protected && ! $authUser->is_protected) {
            return false;
        }

        return true;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $authUser, User $target): bool
    {
        if ($target->id === $authUser->id) {
            return false;
        }

        if ($target->is_protected && ! $authUser->is_protected) {
            return false;
        }

        return true;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, User $model): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, User $model): bool
    {
        return false;
    }
}
