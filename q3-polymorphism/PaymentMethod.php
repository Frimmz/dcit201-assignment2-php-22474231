<?php
declare(strict_types=1);

// Ernest Frimpong Junior
// 22474231
// Question 3: Polymorphism

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}