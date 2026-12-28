<?php
declare(strict_types=1);

      // Name: FREDERICK KWAKU BOADU | Student ID: 22487326 | Question 2: Inheritance

require_once 'ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    private int $storageGb;

    public function __construct(string $name, float $price, string $sku, int $warrantyMonths, int $storageGb)
    {
        parent::__construct($name, $price, $sku, $warrantyMonths);
        
        $this->storageGb = $storageGb;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Storage: {$this->storageGb}GB";
    }
}