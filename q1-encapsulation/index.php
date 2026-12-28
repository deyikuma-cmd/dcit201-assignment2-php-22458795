<?php
declare(strict_types=1);

// Name: Deana Eyram Kuma
// Student ID: 22458795
// Question 1: Encapsulation

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^[0-9]{8}$/', $studentId)) {
            throw new InvalidArgumentException(
                "Student ID must contain exactly 8 digits."
            );
        }

        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidArgumentException(
                "Name cannot be empty."
            );
        }

        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} [0-9]{3}$/', $courseCode)) {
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

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if (count($this->scores) === 0) {
            return 0.0;
        }

        return round(
            array_sum($this->scores) / count($this->scores),
            2
        );
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);

        if ($score === null) {
            return "N/A";
        }

        return match (true) {
            $score >= 80 => "A",
            $score >= 75 => "B+",
            $score >= 70 => "B",
            $score >= 65 => "C+",
            $score >= 60 => "C",
            $score >= 55 => "D+",
            $score >= 50 => "D",
            $score >= 45 => "E",
            default => "F"
        };
    }
}

// ======================================
// TEST PROGRAM
// ======================================

echo "QUESTION 1: ENCAPSULATION\n\n";

$student = new StudentRecord(
    "22458795",
    "Deana Eyram Kuma"
);

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n\n";

echo "Adding valid scores:\n";

var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("DCIT 203", 76));
var_dump($student->addScore("MATH 121", 68));

echo "\nTesting invalid scores:\n";

var_dump($student->addScore("DCIT 205", 105));
var_dump($student->addScore("DCIT 201", 90));
var_dump($student->addScore("DCIT201", 75));

echo "\nCourse count: " . $student->getCourseCount() . "\n";
echo "Average: " . $student->getAverage() . "\n";

echo "\nGrades:\n";

echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
echo "DCIT 203: " . $student->getGrade("DCIT 203") . "\n";
echo "MATH 121: " . $student->getGrade("MATH 121") . "\n";
echo "DCIT 205: " . $student->getGrade("DCIT 205") . "\n";

echo "\nTesting empty name:\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\nTesting private scores access:\n";

try {
    eval('$student->scores;');
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\nTesting readonly student ID:\n";

try {
    eval('$student->studentId = "12345678";');
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\nTesting invalid student ID:\n";

try {
    new StudentRecord("123", "Test Student");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\nTesting empty course average:\n";

$emptyRecord = new StudentRecord("12345678", "Another Student");

echo "Average: " . $emptyRecord->getAverage() . "\n";
