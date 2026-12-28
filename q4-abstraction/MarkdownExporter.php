<?php
declare(strict_types=1);

// Name: FREDERICK KWAKU BOADU | Student ID: 22487326 | Question 4: Abstraction

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return "md";
    }

    protected function formatHeader(array $columns): string
    {
        $heading = "# {$this->title}\n\n";
        $headerRow = "| " . implode(" | ", $columns) . " |";
        $separator = "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |";
        return $heading . $headerRow . "\n" . $separator;
    }

    protected function formatRow(array $row): string
    {

        return "| " . implode(" | ", array_values($row)) . " |";
    }

    protected function formatFooter(int $count): string
    {
        
        return "\n*" . parent::formatFooter($count) . "*";
    }
}