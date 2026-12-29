<?php
declare(strict_types=1);

// Ernest Frimpong Junior
// 22474231
// Question 4: Abstraction

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}