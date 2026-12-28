<?php
declare(strict_types=1);

// Ernest Frimpong Junior
// 22474231
// Question 3: Polymorphism

require_once 'Network.php';
require_once 'PaymentMethod.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (strlen($phone) !== 10 || $phone[0] !== '0' || !ctype_digit($phone)) {
            throw new InvalidArgumentException('Phone number must be 10 digits starting with 0.');
        }
    }

    public function getName(): string
    {
        return $this->network->value . ' MoMo (' . $this->phone . ')';
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}