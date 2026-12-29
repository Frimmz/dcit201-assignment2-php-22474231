<?php
declare(strict_types=1);

// Ernest Frimpong Junior
// 22474231
// Question 4: Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}