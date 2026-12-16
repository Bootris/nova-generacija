<?php

namespace App\Policies;

use App\Models\Page;
use App\Models\User;

/**
 * Who may do what is decided by the resource (EditorsOnly); this policy only
 * keeps the privacy and cookie policy pages from being deleted, wherever the
 * delete comes from (table row, edit page, or anything added later).
 */
class PagePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Page $page): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Page $page): bool
    {
        return true;
    }

    public function delete(User $user, Page $page): bool
    {
        return ! $page->isFixed();
    }
}
