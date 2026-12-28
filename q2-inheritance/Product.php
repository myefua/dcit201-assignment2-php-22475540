<?php
declare(strict_types=1);

// NAME: PRISCILLA EFUA NKRUMAH
// STUDENT ID: 22475540
// QUESTION 2: INHERITANCE
class Product
{
 public function __construct(
    protected string $name,
        protected float $price,
        private string $sku, // Private so subclasses can't bypass getSku().
    ) {}
final public function getSku(): string
    {
        return $this->sku;
    }

final public function getPrice(): float
    {
        return $this->price;
    }
public function getSummary(): string
    {
        $price = number_format($this->price, 2);
        return "{$this->name} ({$this->sku}) - GHS {$price}";
    }
 public function applyDiscount(float $percent): void
    {
// i should only apply valid percentage discounts
     if ($percent < 0 || $percent > 100) {
            return;
        }

    $this->price = $this->price - ($this->price * ($percent / 100));
    }
}