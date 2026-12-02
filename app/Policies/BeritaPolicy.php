<?php

namespace App\Policies;

use App\Models\Berita;
use App\Models\User;

class BeritaPolicy
{
    /**
     * Grant administrators full access to all news articles.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    /**
     * Determine whether the user can view the news list.
     */
    public function viewAny(User $user): bool
    {
        return $user->isOrganik();
    }

    /**
     * Determine whether the user can view the news detail.
     */
    public function view(User $user, Berita $berita): bool
    {
        return $user->isOrganik();
    }

    /**
     * Determine whether the user can create news articles.
     */
    public function create(User $user): bool
    {
        return $user->isOrganik();
    }

    /**
     * Determine whether the user can update the news article.
     */
    public function update(User $user, Berita $berita): bool
    {
        return $user->isOrganik() && (int) $berita->user_id === (int) $user->id;
    }

    /**
     * Determine whether the user can delete the news article.
     */
    public function delete(User $user, Berita $berita): bool
    {
        return $user->isOrganik() && (int) $berita->user_id === (int) $user->id;
    }

    /**
     * Determine whether the user can toggle the news publication status.
     */
    public function toggleStatus(User $user, Berita $berita): bool
    {
        return $this->update($user, $berita);
    }
}
