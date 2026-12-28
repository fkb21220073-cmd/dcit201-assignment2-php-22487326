<?php
declare(strict_types=1);

   // Name: FREDERICK KWAKU BOADU | Student ID: 22487326 | Question 4: Abstraction

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{

    $dir = __DIR__ . '/output';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $path = "output/{$basename}.{$e->getFileExtension()}";
    file_put_contents(__DIR__ . '/' . $path, $e->export($rows));
    return $path;
}

$scores = [

    ["Student ID" => "22480001", "Name" => "Akua Mensah", "Score" => 88],
    ["Student ID" => "22480002", "Name" => "Kwaku Boadu", "Score" => 74],
    ["Student ID" => "22480003", "Name" => "Efua Asante", "Score" => 91],
];

$csvExporter = new CsvExporter("DCIT 201 Lab Scores", "2026-12-27");
$mdExporter = new MarkdownExporter("DCIT 201 Lab Scores", "2026-12-27");

echo "=== CSV Export ===\n";
echo $csvExporter->export($scores) . "\n\n";

echo "=== Markdown Export ===\n";
echo $mdExporter->export($scores) . "\n\n";

echo "=== Saving Files ===\n";

echo "Saved CSV to: " . saveReport($csvExporter, $scores, "lab_scores") . "\n";
echo "Saved Markdown to: " . saveReport($mdExporter, $scores, "lab_scores") . "\n";

echo "\n=== Abstract Class Instantiation Check ===\n";
try {

    $exporter = new ReportExporter("Test", "2026-12-27");
} catch (Error $e) {
    
    echo "Caught expected error: {$e->getMessage()}\n";
}