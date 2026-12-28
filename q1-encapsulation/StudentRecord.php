<?php
declare(strict_types=1);

// Ernest Frimpong Junior
// 22474231
//Question 1 : Encapsulation

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (strlen($studentId) !== 8) {
            throw new InvalidArgumentException("Student Id must be exactly 8 digits.");
        }

        for ($i = 0; $i < strlen($studentId); $i++) {
            if (!ctype_digit($studentId[$i])) {
                throw new InvalidArgumentException("Student Id must be exactly 8 digits.");
            }
        }

        $this->setName($name);
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {    $trimmedName = trim($name);

        if ($trimmedName === '') {
            throw new InvalidArgumentException("Name cannot be empty.");
        
        }
        $this->name = $trimmedName;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (strlen($courseCode) !== 8) {
            return false;
        }

        for ($i = 0; $i < 4; $i++) {
            if (!ctype_upper($courseCode[$i])) {
                return false;
            }
        }

        if($courseCode[4] !== ' ') {
            return false;
        }

        for ($i = 5; $i < 8; $i++) {
            if (!ctype_digit($courseCode[$i])) {
                return false;
            }
        }

        if ($score < 0 || $score > 100) {
            return false;
        }

        if (array_key_exists($courseCode, $this->scores)) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        if (array_key_exists($courseCode, $this->scores)) {
            return $this->scores[$courseCode];
        }
        return null;

    }

    public function getCourseCount(): int
    {
                return count($this->scores);
    }

    public function getAverage(): float
    {
        if(count($this->scores) === 0) {
            return 0.0;
        }

        $total = 0.0;
        foreach ($this->scores as $score) {
            $total = $total + $score;
        }

        $average = $total / count($this->scores);
        return round($average, 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!array_key_exists($courseCode, $this->scores)) {
            return "N/A";
        }

        $score = (int)  floor($this->scores[$courseCode]);

        return match (true) {
            $score >= 80 && $score <= 100 => 'A',
            $score >= 75 && $score <= 79 => 'B+',
            $score >= 70 && $score <= 74 => 'B',
            $score >= 65 && $score <= 69 => 'C+',
            $score >= 60 && $score <= 64 => 'C',
            $score >= 55 && $score <= 59 => 'D+',
            $score >= 50 && $score <= 54 => 'D',
            $score >= 45 && $score <= 49 => 'E',
            $score >= 0 && $score <= 44 => 'F',
            default => 'N/A',
        }; 
    }
}
