<?php
declare(strict_types=1);
// NAME: PRISCILLA EFUA NKRUMAH
// STUDENT ID: 22475540
// QUESTION 3: POLYMORPHISM (Test Script)

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';
// i'm making the array of different payment types to be treated as PaymentMethod.
$methods = [
    new MobileMoney(Network::MTN, '0531564587'),
    new CardPayment('4101230245764444'),
    new CashPayment(),
    new BankTransfer('CalBank'),
];
$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, 200.0) . "\n";
    $totalFees += $method->getFee(200.0);
}
// nb: rounding up to 2 decimal places
echo 'Your total fees: ' . number_format($totalFees, 2) . "\n";

//  InvalidArgumentException test
try {
 new MobileMoney(Network::Telecel, '15445');
} catch (InvalidArgumentException $e) {
echo 'Invalid phone has been rejected: ' . $e->getMessage() . "\n";
}