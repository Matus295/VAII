<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

/**
 * Authenticator which checks the credentials (e-mail + password) against the `users` table.
 * Session handling (login, logout, getUser) is inherited from the framework's SessionAuthenticator.
 */
class DbAuthenticator extends SessionAuthenticator
{
    /**
     * Hash of an unused password. It is verified when the e-mail does not exist, so a login attempt takes
     * the same time for existing and non-existing accounts (the attacker cannot guess which e-mails are registered).
     */
    private const FAKE_HASH = '$2y$10$Je6OkUtBXP5OAevEJVfaJuUIgJc8RtTaf7GX1AFJbsxJVTOtchpXS';

    protected function authenticate(string $username, string $password): ?IIdentity
    {
        $user = User::findByEmail(trim($username));

        if ($user === null) {
            password_verify($password, self::FAKE_HASH);
            return null;
        }
        if (!$user->verifyPassword($password)) {
            return null;
        }

        return new UserIdentity($user->getId(), (string)$user->getName(), (string)$user->getRole());
    }

    /**
     * Logs the user in and creates a new session id (protection against session fixation).
     */
    public function login(string $username, string $password): bool
    {
        $success = parent::login($username, $password);
        if ($success) {
            session_regenerate_id(true);
        }

        return $success;
    }
}