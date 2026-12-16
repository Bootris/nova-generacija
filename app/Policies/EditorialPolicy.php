<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Shared rules for content that authors may write (texts, activity reports):
 * editors and admins can do everything; an author sees and edits only their
 * own unpublished drafts. Publishing itself is enforced in the Filament pages.
 */
abstract class EditorialPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Model $record): bool
    {
        return $user->canPublish() || $record->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Model $record): bool
    {
        return $user->canPublish() || ($record->user_id === $user->id && ! $record->isPublished());
    }

    public function delete(User $user, Model $record): bool
    {
        return $this->update($user, $record);
    }

    public function deleteAny(User $user): bool
    {
        return $user->canPublish();
    }
}
