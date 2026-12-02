<?php

namespace App\Policies;

use App\Models\Book;
use App\Models\User;

class BookPolicy
{
    public function view(?User $user, Book $book): bool
    {
        if ($book->is_available) {
            return true;
        }

        return $user !== null && $this->update($user, $book);
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Book $book): bool
    {
        return $user->isAdmin() || $user->id === $book->user_id;
    }

    public function delete(User $user, Book $book): bool
    {
        return $this->update($user, $book);
    }
}
