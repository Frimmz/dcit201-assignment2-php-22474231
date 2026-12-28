<?php
declare(strict_types=1);

// Ernest Frimpong Junior
// 22474231
//Question 2 : Inheritance Test

require_once 'FoodItem.php';
require_once 'SmartPhone.php';

echo "=== Q2: Campus Shop Products Test ===" .PHP_EOL;

$today = '2026-12-28';


//Food Items
$milk = new FoodItem('Peak Milk 400g', 45.00, 'FD-001', '2026-11-15');
$rice = new FoodItem('Lele Rice 5kg', 120.00, 'FD-002', '2027-10-09');

//Electric Item and SmartPhone
$fan = new ElectronicItem('Binatone Ceiling Fan', 300.00, 'EL-101', 12);
$phone = new SmartPhone('Samsung Galaxy A03', 1500.00, 'SP-201', 24, 128);

//Printing Summaries
echo "--- Product Summaries ---" . PHP_EOL;
echo $milk->getSummary() .PHP_EOL;
echo $rice->getSummary() .PHP_EOL;
echo $fan->getSummary() .PHP_EOL;
echo $phone->getSummary() .PHP_EOL . PHP_EOL;

//Checking Expiry dates
echo "--- Expiry Checks (Today: " . $today . ") ---" . PHP_EOL;
if ($milk->isExpired($today)) {
    echo "Peak Milk expired: Yes" . PHP_EOL;
} else {
    echo "Peak Milk expired: No" . PHP_EOL;
}

if ($rice->isExpired($today)) {
    echo "Lele Rice expired: Yes" . PHP_EOL;
} else {
    echo "Lele Rice expired: No" . PHP_EOL;
}
echo PHP_EOL;


//Applying Discount for SmartPhone
echo "--- Discount Test---" . PHP_EOL;
echo "Before 10% dicount: " . $phone->getSummary() . PHP_EOL;
$phone->applyDiscount(10);
echo "After 10% discount: " . $phone->getSummary() . PHP_EOL . PHP_EOL;


//Checking  Inheritance Relationships
echo "--- Inheritance Checks ---" . PHP_EOL;
if ($phone instanceof Product) {
    echo "Smart Phone is an instance of Product: True" . PHP_EOL;
} else {
     echo "Smart Phone is an instance of Product: False" . PHP_EOL;
}

echo "Parent of SmartPhone: " .get_parent_class($phone) . PHP_EOL;
echo "Parent of ElectronicItem: " .get_parent_class(ElectronicItem::class) . PHP_EOL;


