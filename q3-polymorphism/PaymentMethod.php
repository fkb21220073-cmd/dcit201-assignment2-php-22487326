<?php
declare(strict_types=1);

    // Name: FREDERICK KWAKU BOADU | Student ID: 22487326 | Question 3: Polymorphism

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}