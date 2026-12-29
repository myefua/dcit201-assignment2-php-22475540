<?php
declare(strict_types=1);

// NAME: PRISCILLA EFUA NKRUMAH
// STUDENT ID: 22475540
// QUESTION 3: POLYMORPHISM

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
public function __construct(
     private string $cardNumber,
    ) {}
public function getName(): string
    {
//  remember that you only show the last 4 digits of the card number.
        $last4 = substr($this->cardNumber, -4);
        return "Card (*{$last4})";
    }
public function getFee(float $amount): float
    {
        //  nb: 2.5% card fee
        return $amount * 0.025;
    }
}