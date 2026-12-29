<?php
declare(strict_types=1);

// NAME: PRISCILLA EFUA NKRUMAH
// STUDENT ID: 22475540
// QUESTION 3: POLYMORPHISM 

require_once __DIR__ . '/PaymentMethod.php';

// nb: this has no properties or constructor since we don't need extra details
class CashPayment implements PaymentMethod
{
public function getName(): string
    { return 'Cash';
    }
public function getFee(float $amount): float
    {
        // cash has no fee
        return 0.0;
    }
}