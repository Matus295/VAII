<?php

namespace App\Auth;

use App\Models\User;
use Framework\Core\IIdentity;

/**
 * Identity of the logged-in user stored in the session (only id, name and role - never the password hash).
 */
class UserIdentity implements IIdentity
{
    private int $id;
    private string $name;
    private string $role;

    public function __construct(int $id, string $name, string $role)
    {
        $this->id = $id;
        $this->name = $name;
        $this->role = $role;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function isAdmin(): bool
    {
        return $this->role === User::ROLE_ADMIN;
    }

    /**
     * Human readable role (e.g. "Správca").
     */
    public function getRoleLabel(): string
    {
        return User::ROLES[$this->role] ?? $this->role;
    }
}