<?php
declare(strict_types=1);

// NAME: PRISCILLA EFUA NKRUMAH
// STUDENT ID: 22475540
// QUESTION 2: INHERITANCE (ElectronicItem)
require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product
{
public function __construct(
        string $name,
        float $price,
        string $sku,
protected int $warrantyMonths, // Protected so that smartphone can use it if the need arises
    ) {
        parent::__construct($name, $price, $sku);
    }
public function getSummary(): string
    {
        return parent::getSummary() . " (Warranty of product: {$this->warrantyMonths} months)";
    }
}