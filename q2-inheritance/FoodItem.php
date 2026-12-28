<?php

declare(strict_types=1);
// NAME: PRISCILLA EFUA NKRUMAH
// STUDENT ID: 22475540
// QUESTION 2: INHERITANCE
require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate,
    ) {
        parent::__construct($name, $price, $sku);
    }
    //isExpired works for yyyy-mm-dd
    public function isExpired(string $today): bool
    { 
        return $today > $this->expiryDate;
    }
    public function getSummary(): string
    {
        return parent::getSummary() . " (Its Expiry date: {$this->expiryDate})";
    }
}