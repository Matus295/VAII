<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Class Equipment
 * Model of one piece of rental equipment (table `equipment`).
 *
 * Column names are mapped by SnakeConventions (price_per_day <-> pricePerDay, category_id <-> categoryId).
 * Relation: every Equipment belongs to one Category (N:1), see the foreign key `category_id`.
 *
 * @package App\Models
 */
class Equipment extends Model
{
    /** Allowed statuses (value stored in DB => label shown to the user). */
    public const STATUSES = [
        'available' => 'Dostupné',
        'maintenance' => 'V údržbe',
    ];

    /**
     * Attributes which can be set from a form by setFromRequest().
     * The foreign key `categoryId` is intentionally missing: the controller sets and checks it explicitly.
     */
    protected static ?array $fillable = ['name', 'description', 'pricePerDay', 'status'];

    protected ?int $id = null;
    protected ?int $categoryId = null; // foreign key -> categories.id (relation Category 1:N Equipment)
    protected ?string $name = null;
    protected ?string $description = null;
    protected ?string $pricePerDay = null; // DECIMAL columns are loaded as strings
    protected ?string $status = 'available';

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

    public function getCategoryId(): ?int
    {
        return $this->categoryId;
    }

    public function setCategoryId(?int $categoryId): void
    {
        $this->categoryId = $categoryId;
    }

    /**
     * The category this equipment belongs to (the "1" side of the 1:N relation).
     */
    public function getCategory(): ?Category
    {
        return $this->categoryId === null ? null : Category::getOne($this->categoryId);
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    public function getPricePerDay(): ?string
    {
        return $this->pricePerDay;
    }

    public function setPricePerDay(?string $pricePerDay): void
    {
        $this->pricePerDay = $pricePerDay;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): void
    {
        $this->status = $status;
    }

    /**
     * Human readable status (e.g. "Dostupné").
     */
    public function getStatusLabel(): string
    {
        return self::STATUSES[$this->status] ?? (string)$this->status;
    }

    /**
     * Price for the given number of days in format "18" or "18,50" (without currency).
     */
    public function getFormattedPrice(int $days = 1): string
    {
        $price = number_format((float)$this->pricePerDay * $days, 2, ',', '');
        return str_ends_with($price, ',00') ? substr($price, 0, -3) : $price;
    }
}