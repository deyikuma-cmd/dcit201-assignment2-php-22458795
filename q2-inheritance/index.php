<?php
declare(strict_types=1);

// Name: Deana Eyram Kuma
// Student ID: 22458795
// Question 2: Inheritance

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return sprintf(
            "%s (%s) - GHS %.2f",
            $this->name,
            $this->getSku(),
            $this->price
        );
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException(
                "Discount must be between 0 and 100."
            );
        }

        $this->price -= $this->price * ($percent / 100);
    }
}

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
        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Expiry: " . $this->expiryDate;
    }
}

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Warranty: " . $this->warrantyMonths . " months";
    }
}

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGB
    ) {
        parent::__construct(
            $name,
            $price,
            $sku,
            $warrantyMonths
        );
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . " | Storage: " . $this->storageGB . "GB";
    }
}

// ======================================
// TEST PROGRAM
// ======================================

echo "QUESTION 2: INHERITANCE\n\n";

$food1 = new FoodItem(
    "Jasmine Rice 5kg",
    120.00,
    "FD-001",
    "2026-01-15"
);

$food2 = new FoodItem(
    "Corn Flakes",
    45.00,
    "FD-002",
    "2027-12-31"
);

$electronic = new ElectronicItem(
    "Bluetooth Speaker",
    250.00,
    "EL-001",
    12
);

$phone = new SmartPhone(
    "Samsung Galaxy",
    3500.00,
    "PH-001",
    24,
    256
);

$products = [
    $food1,
    $food2,
    $electronic,
    $phone
];

foreach ($products as $product) {
    echo $product->getSummary() . "\n";
}

echo "\nChecking expiry dates:\n";

$today = "2026-12-28";

echo "Rice expired: "
    . ($food1->isExpired($today) ? "Yes" : "No") . "\n";

echo "Corn Flakes expired: "
    . ($food2->isExpired($today) ? "Yes" : "No") . "\n";

echo "\nApplying 10% discount to smartphone:\n";

$phone->applyDiscount(10);

echo $phone->getSummary() . "\n";

echo "\nChecking inheritance:\n";

echo "SmartPhone is a Product: "
    . ($phone instanceof Product ? "Yes" : "No") . "\n";

echo "SmartPhone parent class: "
    . get_parent_class($phone) . "\n";

echo "ElectronicItem is a Product: "
    . ($phone instanceof ElectronicItem ? "Yes" : "No") . "\n";