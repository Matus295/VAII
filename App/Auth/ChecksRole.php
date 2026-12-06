<?php

namespace App\Auth;

/**
 * Helper for controllers: server-side check of the role of the current user.
 * The controller using it must have the $user property (it is defined in BaseController).
 */
trait ChecksRole
{
    /**
     * True only for a logged-in user with the admin role.
     */
    protected function isAdmin(): bool
    {
        return $this->user->isLoggedIn() && $this->user->isAdmin();
    }
}