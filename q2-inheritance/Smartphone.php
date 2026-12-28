<?php

declare(strict_types=1);

// NAME: PRISCILLA EFUA NKRUMAH
// STUDENT ID: 22475540
// QUESTION 2: INHERITANCE (SmartPhone)

require_once __DIR__ . '/ElectronicItem.php';
class SmartPhone extends ElectronicItem
{public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb, // Storage size is in GB, dont want to add TB
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }
 public function getSummary(): string
    {
        return parent::getSummary() . " ({$this->storageGb}GB)";
    }
}