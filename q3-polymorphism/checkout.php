<?php
declare(strict_types=1);

// NAME: PRISCILLA EFUA NKRUMAH
// STUDENT ID: 22475540
// QUESTION 3: POLYMORPHISM 

require_once __DIR__ . '/PaymentMethod.php';
function checkout(PaymentMethod $method, float $amount): string
{
$fee = $method->getFee($amount);
$total = $amount + $fee;
// amounts rounded to 2 dec. places
    return sprintf(
        '%s | Amount: %.2f | Fee: %.2f | Total: %.2f',
        $method->getName(),
        $amount,
        $fee,
        $total,
    );
}