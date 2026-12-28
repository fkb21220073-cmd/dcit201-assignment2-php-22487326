<?php
declare(strict_types=1);

    // Name: FREDERICK KWAKU BOADU | Student ID: 22487326 | Question 4: Abstraction

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return "csv";
    }

    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(",", array_values($row));
    }
}