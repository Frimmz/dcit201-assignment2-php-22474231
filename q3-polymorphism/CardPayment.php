<?php
declare(strict_types=1);

// Ernest Frimpong Junior
// 22474231
// Question 3: Polymorphism

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private string $lastFour;

    public function __construct(string $cardNumber)
    {
        $digitsOnly = str_replace([' ', '-'], '', $cardNumber);
        $this->lastFour = substr($digitsOnly, -4);
    }

    public function getName(): string
    {
        return 'Card ending in ' . $this->lastFour;
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}