<?php
declare(strict_types=1);

// NAME: PRISCILLA EFUA NKRUMAH
// STUDENT ID: 22475540
// QUESTION 3: POLYMORPHISM 

interface PaymentMethod
{// nb: any payment class should give a name and also calculate fee
    public function getName(): string;
    public function getFee(float $amount): float;
}