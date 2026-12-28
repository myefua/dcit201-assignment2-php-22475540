<?php
declare(strict_types=1);

// NAME: PRISCILLA EFUA NKRUMAH
// STUDENT ID: 22475540
// QUESTION 1: ENCAPSULATION

class StudentRecord
{
private array $scores = [];//you shouldnt be able to change scores directly

public function __construct(
public readonly string $studentId, 
    private string $name, 
    ) {
        if (!$this->isValidStudentId($studentId)) {
            throw new InvalidArgumentException('Student ID must be 8 digits.');
        }

        $this->setName($name);
    }
    //finally working on my code arrangements, still doesn't look neat though
public function setName(string $name): void
    {
    $trimmed = trim($name);
        if ($trimmed === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }
        $this->name = $trimmed;
    }
public function getName(): string
    {
        return $this->name;
    }
    public function addScore(string $courseCode, float $score): bool
    {
        if (!$this->isValidCourseCode($courseCode)) {
            return false;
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

    public function getScore(string $courseCode): float|null
    {
        return $this->scores[$courseCode] ?? null;
    }
    public function getCourseCount(): int
    {
        return count($this->scores);
    }
    public function getAverage(): float
    {
        $count = count($this->scores);
        if ($count === 0) {
            return 0.0;
        }

        $sum = 0.0;
        foreach ($this->scores as $score) {
            $sum += $score;
        }

        return round($sum / $count, 2);
    }

    public function getGrade(string $courseCode): string
    {
    if (!array_key_exists($courseCode, $this->scores)) {
            return 'N/A';
        }
        $score = (int) $this->scores[$courseCode];
        return match (true) {
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default => 'F',
        };
    }
    private function isValidStudentId(string $id): bool
    {
        return strlen($id) === 8 && ctype_digit($id);
    }
    private function isValidCourseCode(string $code): bool
    {
        if (strlen($code) !== 8) {
            return false;
        }

        $letters = substr($code, 0, 4);
        $space = $code[4];
        $digits = substr($code, 5, 3);

        return ctype_upper($letters) && $space === ' ' && ctype_digit($digits);
    }
}