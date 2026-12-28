<?php
declare(strict_types=1);

    // Name: FREDERICK KWAKU BOADU | Student ID: 22487326 | Question 3: Polymorphism

require_once 'Network.php';
require_once 'PaymentMethod.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(

        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            
            throw new InvalidArgumentException("Mobile money number must be 10 digits starting with 0.");
        }
    }

    public function getName(): string
    {
        return "{$this->network->value} Mobile Money ({$this->phone})";
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.01, 2);
    }