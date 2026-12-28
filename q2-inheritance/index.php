<?php

declare(strict_types=1);

// NAME: PRISCILLA EFUA NKRUMAH
// STUDENT ID: 22475540
// QUESTION 2: INHERITANCE


require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';
$today = '2026-12-25';
//going to add rice and spaghetti sinc they are staple products
$rice = new FoodItem('Cindibell Jasmine Rice 5kg', 120.0, 'CB-101', '2029-05-01');
$pasta = new FoodItem('Oba Spaghetti', 25.0, 'OS-112', '2026-07-04');
$tv = new ElectronicItem('Hisense TV 32"', 1800.0, 'HI-201', 12);
$phone = new SmartPhone('iPhone 18 Pro Glacierr', 28200.0, 'IP-001', 18, 512);

echo $rice->getSummary() . "\n";
echo $pasta->getSummary() . "\n";
echo $tv->getSummary() . "\n";
echo $phone->getSummary() . "\n";
echo 'Rice has sadly expired: ' . ($rice->isExpired($today) ? 'yes' : 'no') . "\n";
echo 'Pasta has sadly expired: ' . ($pasta->isExpired($today) ? 'yes' : 'no') . "\n";

$phone->applyDiscount(13.0);
echo 'This is your iPhone after 13% discount: ' . $phone->getSummary() . "\n";


echo 'instanceof Product: ' . ($phone instanceof Product ? 'yes' : 'no') . "\n";
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . "\n";