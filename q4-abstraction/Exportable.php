<?php
declare(strict_types=1);

    // Name: FREDERICK KWAKU BOADU | Student ID: 22487326 | Question 4: Abstraction

interface Exportable
{
    
    public function export(array $rows): string;
    public function getFileExtension(): string;
}