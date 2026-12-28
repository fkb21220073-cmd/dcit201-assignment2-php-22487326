<?php
declare(strict_types=1);

// Name: FREDERICK KWAKU BOADU | Student ID: 22487326 | Question 2: Inheritance

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

$expiredMilk = new FoodItem("Fresh Milk 1L", 28.00, "FD-001", "2026-10-01");

$rice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-002", "2027-06-15");

$kettle = new ElectronicItem("Electric Kettle", 180.00, "EL-101", 12);

$phone = new SmartPhone("Samsung Galaxy A55", 4500.00, "SP-201", 24, 256);

$today = "2026-12-25";

echo "=== Product Summaries ===\n";
echo $expiredMilk->getSummary() . "\n";
echo $rice->getSummary() . "\n";
echo $kettle->getSummary() . "\n";
echo $phone->getSummary() . "\n";

echo "\n=== Expiry Checks (Today: $today) ===\n";

echo "Is Milk expired? " . ($expiredMilk->isExpired($today) ? "Yes" : "No") . "\n";

echo "Is Rice expired? " . ($rice->isExpired($today) ? "Yes" : "No") . "\n";

echo "\n=== Applying 10% Discount to SmartPhone ===\n";
$phone->applyDiscount(10.0);
echo $phone->getSummary() . "\n";

echo "\n=== Inheritance Verification ===\n";
echo "SmartPhone instanceof Product: " . ($phone instanceof Product ? "true" : "false") . "\n";
echo "Parent class of SmartPhone: " . get_parent_class($phone) . "\n";