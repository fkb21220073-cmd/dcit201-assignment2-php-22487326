<?php
declare(strict_types=1);

// Name: FREDERICK KWAKU BOADU | Student ID: 22487326 | Question 2: Inheritance

  class Product
{
    
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    )   {}

    final public function getSku(): string
    {
        return $this->sku;
    }

     public function getPrice(): float
    {
        return $this->price;
    }

     public function applyDiscount(float $percent): void
    {
        if ($percent > 0 && $percent <= 100) {
            
            $this->price -= $this->price * ($percent / 100.0);
        }
    }

    public function getSummary(): string
    {
        return sprintf("%s (%s) - GHS %.2f", $this->name, $this->sku, $this->price);
    }
}