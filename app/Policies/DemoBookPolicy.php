<?php

declare(strict_types=1);

namespace App\Policies;

use App\Demo\Library;
use App\Models\DemoBook;
use App\Models\User;

final class DemoBookPolicy
{
    public function viewAny(?User $user): bool
    {
        return !$user instanceof User && session()->has('demo.library');
    }

    public function create(?User $user): bool
    {
        return $this->viewAny($user);
    }

    public function view(?User $user, DemoBook $book): bool
    {
        return $this->viewAny($user) && $book->library === Library::key();
    }

    public function update(?User $user, DemoBook $book): bool
    {
        return $this->viewAny($user) && $book->library === Library::key() && !$book->trashed();
    }

    public function delete(?User $user, DemoBook $book): bool
    {
        return $this->viewAny($user) && $book->library === Library::key() && !$book->trashed();
    }

    public function restore(?User $user, DemoBook $book): bool
    {
        return $this->viewAny($user) && $book->library === Library::key() && $book->trashed();
    }

    public function forceDelete(?User $user, DemoBook $book): bool
    {
        return $this->viewAny($user) && $book->library === Library::key() && $book->trashed();
    }
}
