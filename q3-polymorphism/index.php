<?php
declare(strict_types=1);

// Name: FREDERICK KWAKU BOADU | Student ID: 22487326 | Question 3: Polymorphism

require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);

    $total = $amount + $fee;
    return sprintf(

        "Method: %s | Amount: GHS %.2f | Fee: GHS %.2f | Total: GHS %.2f",
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}

$methods = [

    new MobileMoney(Network::MTN, "0241564567"),
    new CardPayment("4771229816334544"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$amount = 200.00;
$totalFees = 0.0;

echo "=== Checkout Transactions (Amount: GHS 200.00) ===\n";
foreach ($methods as $method) {

    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

printf("\nTotal Fees Across All Methods: GHS %.2f\n", $totalFees);

echo "\n=== Invalid Mobile Money Number Test ===\n";
try {

    $invalidMoMo = new MobileMoney(Network::Telecel, "12345");
    
} catch (InvalidArgumentException $e) {
    echo "Caught expected exception: {$e->getMessage()}\n";
}