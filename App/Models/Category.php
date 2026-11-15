<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Class Category
 * Model of an equipment category (table `categories`).
 *
 * Relation: one Category has more Equipment (1:N), the foreign key `category_id` is in the `equipment` table.
 *
 * @package App\Models
 */
class Category extends Model
{
    /** Attributes which can be set from a form by setFromRequest(). */
    protected static ?array $fillable = ['name', 'description'];

    protected ?int $id = null;
    protected ?string $name = null;
    protected ?string $description = null;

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

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    /**
     * All categories sorted by name and indexed by their id (used to show category names without extra queries).
     *
     * @return Category[]
     */
    public static function getAllIndexed(): array
    {
        $result = [];
        foreach (self::getAll(orderBy: '`name` asc') as $category) {
            $result[$category->getId()] = $category;
        }

        return $result;
    }

    /**
     * Equipment which belongs to this category (the "N" side of the 1:N relation).
     *
     * @return Equipment[]
     */
    public function getEquipment(): array
    {
        return Equipment::getAll('`category_id` = ?', [$this->id], orderBy: '`name` asc');
    }
}