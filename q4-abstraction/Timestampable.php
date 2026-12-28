<?php
declare(strict_types=1);

// Name: FREDERICK KWAKU BOADU | Student ID: 22487326 | Question 4: Abstraction

trait Timestampable
{
    public function stamp(string $date): string
    
    {
        return "Generated on {$date}";
    }
}