<?php
declare(strict_types=1);

// NAME: PRISCILLA EFUA NKRUMAH
// STUDENT ID: 22475540
// QUESTION 3: POLYMORPHISM 

require_once __DIR__ . '/PaymentMethod.php';
//nb: dont forget that bank transfer uses a private bank name and also a flat GHS 3.50 fee.
class BankTransfer implements PaymentMethod
{
 public function __construct(
        private string $bankName,
    ) {}
 public function getName(): string
    {
        return "Bank Transfer ({$this->bankName})";
    }
public function getFee(float $amount): float
    {
        return 3.50;
    }
}