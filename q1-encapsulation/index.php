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
}