<?php
declare(strict_types=1);

// Ernest Frimpong Junior
// 22474231
//Question 2 : Inheritance

require_once 'Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        if ($this->expiryDate < $today) {
            return true;
        }
        return false;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Expires: " . $this->expiryDate;
    }
}