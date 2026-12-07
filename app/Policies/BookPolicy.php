<?php

namespace App\Policies;

use App\Models\Book;
use App\Models\User;

class BookPolicy
{
    /**
     * Determine whether the user can view the admin catalogue.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('catalogue.view');
    }

    /**
     * Determine whether the user can view a book in admin context.
     */
    public function view(User $user, Book $book): bool
    {
        return $user->can('catalogue.view');
    }

    /**
     * Determine whether the user can create publications.
     */
    public function create(User $user): bool
    {
        return $user->can('catalogue.create');
    }

    /**
     * Determine whether the user can update the publication.
     */
    public function update(User $user, Book $book): bool
    {
        return $user->can('catalogue.update');
    }

    /**
     * Determine whether the user can delete the publication.
     */
    public function delete(User $user, Book $book): bool
    {
        return $user->can('catalogue.delete');
    }
}
