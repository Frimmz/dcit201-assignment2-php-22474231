<?php
declare(strict_types=1);

// Ernest Frimpong Junior
// 22474231
// Question 3: Polymorphism Test

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        'Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f',
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}

echo "=== Q3: Checkout Payment Methods Test ===" . PHP_EOL . PHP_EOL;

$amountToPay = 200.00;
$totalFees = 0.0;

$options = [
    new MobileMoney(Network::MTN, '0245678910'),
    new CardPayment('4532 8891 2044 7712'),
    new CashPayment(),
    new BankTransfer('Ecobank'),
];

foreach ($options as $option) {
    echo checkout($option, $amountToPay) . PHP_EOL;
    $totalFees += $option->getFee($amountToPay);
}

echo PHP_EOL . 'Total fees across all methods: GHS ' . number_format($totalFees, 2) . PHP_EOL . PHP_EOL;

echo "--- Invalid Mobile Money Test ---" . PHP_EOL;
try {
    $badMomo = new MobileMoney(Network::Telecel, '123456789');
} catch (InvalidArgumentException $e) {
    echo 'Rejected as expected: ' . $e->getMessage() . PHP_EOL;
}