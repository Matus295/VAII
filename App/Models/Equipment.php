<?php

namespace App\Models;

use Framework\Core\Model;

/**
 * Class Equipment
 * Model of one piece of rental equipment (table `equipment`).
 *
 * Column names are mapped by SnakeConventions (price_per_day <-> pricePerDay).
 *
 * @package App\Models
 */
class Equipment extends Model
{
    /** Allowed categories (stored in the DB as text). */
    public const CATEGORIES = ['Bicykle', 'Zimné športy', 'Vodné športy', 'Kemping'];

    /** Allowed statuses (value stored in DB => label shown to the user). */
    public const STATUSES = [
        'available' => 'Dostupné',
        'maintenance' => 'V údržbe',
    ];

    /** Attributes which can be set from a form by setFromRequest(). */
    protected static ?array $fillable = ['name', 'category', 'description', 'pricePerDay', 'status'];

    protected ?int $id = null;
    protected ?string $name = null;
    protected ?string $category = null;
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

    public function getCategory(): ?string
    {
        return $this->category;
    }

    public function setCategory(?string $category): void
    {
        $this->category = $category;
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
