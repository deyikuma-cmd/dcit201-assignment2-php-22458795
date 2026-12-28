<?php
declare(strict_types=1);

// Name: Deana Eyram Kuma
// Student ID: 22458795
// Question 3: Polymorphism

enum Network: string
{
    case MTN = "MTN";
    case Telecel = "Telecel";
    case AirtelTigo = "AirtelTigo";
}

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0[0-9]{9}$/', $phone)) {
            throw new InvalidArgumentException(
                "Phone number must be 10 digits and start with 0."
            );
        }
    }

    public function getName(): string
    {
        return "Mobile Money (" . $this->network->value . ")";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {
    }

    public function getName(): string
    {
        return "Card ending " . substr($this->cardNumber, -4);
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.025;
    }
}

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}

class BankTransfer implements PaymentMethod
{
    public function __construct(
        private string $bankName
    ) {
    }

    public function getName(): string
    {
        return "Bank Transfer (" . $this->bankName . ")";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}

// ======================================
// TEST PROGRAM
// ======================================

echo "QUESTION 3: POLYMORPHISM\n\n";

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$amount = 200.00;
$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, $amount) . "\n";

    $totalFees += $payment->getFee($amount);
}

echo "\nTotal fees: GHS " . number_format($totalFees, 2) . "\n";

echo "\nTesting invalid mobile money number:\n";

try {
    new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}