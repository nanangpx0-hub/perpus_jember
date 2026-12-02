<?php

namespace App\Policies;

use App\Models\Book;
use App\Models\User;

class BookPolicy
{
    /**
     * Grant administrators full access to all books.
     */
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    /**
     * Determine whether the user can view the books list.
     */
    public function viewAny(User $user): bool
    {
        return $user->isOrganik();
    }

    /**
     * Determine whether the user can view the book detail.
     */
    public function view(User $user, Book $book): bool
    {
        return $user->isOrganik();
    }

    /**
     * Determine whether the user can create books.
     */
    public function create(User $user): bool
    {
        return $user->isOrganik();
    }

    /**
     * Determine whether the user can update the book.
     */
    public function update(User $user, Book $book): bool
    {
        return $user->isOrganik() && (int) $book->created_by === (int) $user->id;
    }

    /**
     * Determine whether the user can delete the book.
     */
    public function delete(User $user, Book $book): bool
    {
        return $user->isOrganik() && (int) $book->created_by === (int) $user->id;
    }

    /**
     * Determine whether the user can toggle the book publication status.
     */
    public function toggleStatus(User $user, Book $book): bool
    {
        return $this->update($user, $book);
    }
}
