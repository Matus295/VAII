<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Class User
 * Model of an application user (table `users`).
 *
 * The password is never stored as plain text, only as a hash (see setPassword() and verifyPassword()).
 * The role is NOT in $fillable, so it can never be set from a form (protection against mass assignment).
 *
 * @package App\Models
 */
class User extends Model
{
    public const ROLE_CUSTOMER = 'customer';
    public const ROLE_ADMIN = 'admin';

    /** Allowed roles (value stored in DB => label shown to the user). */
    public const ROLES = [
        self::ROLE_CUSTOMER => 'Zákazník',
        self::ROLE_ADMIN => 'Správca',
    ];

    /** Attributes which can be set from a form by setFromRequest(). Role and password are set only in code. */
    protected static ?array $fillable = ['name', 'email'];

    protected ?int $id = null;
    protected ?string $name = null;
    protected ?string $email = null;
    protected ?string $passwordHash = null;
    protected ?string $role = self::ROLE_CUSTOMER;
    protected ?string $registrationDate = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function getPasswordHash(): ?string
    {
        return $this->passwordHash;
    }

    public function getRole(): ?string
    {
        return $this->role;
    }

    public function setRole(?string $role): void
    {
        $this->role = $role;
    }

    public function getRegistrationDate(): ?string
    {
        return $this->registrationDate;
    }

    public function setRegistrationDate(?string $registrationDate): void
    {
        $this->registrationDate = $registrationDate;
    }

    /**
     * Hashes the plain password (bcrypt with a random salt) and stores only the hash.
     */
    public function setPassword(string $plainPassword): void
    {
        $this->passwordHash = password_hash($plainPassword, PASSWORD_DEFAULT);
    }

    /**
     * Checks the plain password against the stored hash.
     */
    public function verifyPassword(string $plainPassword): bool
    {
        return $this->passwordHash !== null && password_verify($plainPassword, $this->passwordHash);
    }

    /**
     * Finds a user by the e-mail (parametrized query, e-mails are compared case-insensitively by the DB collation).
     */
    public static function findByEmail(string $email): ?User
    {
        $users = self::getAll('`email` = ?', [$email], limit: 1);

        return $users[0] ?? null;
    }
}