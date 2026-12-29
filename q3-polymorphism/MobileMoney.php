<?php
declare(strict_types=1);

// NAME: PRISCILLA EFUA NKRUMAH
// STUDENT ID: 22475540
// QUESTION 3: POLYMORPHISM 

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
class MobileMoney implements PaymentMethod
{
public function __construct(
        private Network $network,
        private string $phone,
    ) {
    //using this instead of regex
        if (strlen($phone) !== 10 || $phone[0] !== '0' || !ctype_digit($phone)) {
            throw new InvalidArgumentException('Phone must be 10 digits starting with 0.');
        }
    }
public function getName(): string
 {
        return "MoMo ({$this->network->value} - {$this->phone})";
    }
public function getFee(float $amount): float
    {
    // 1 percent fee has been applied
        return $amount * 0.01;
    }
}