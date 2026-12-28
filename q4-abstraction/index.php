<?php
declare(strict_types=1);
// Name: Ayizanga Maureen Anuwe
// Student ID: 22466726
// Question 4: Abstraction (Report Exporters)

require_once __DIR__ . '/Report.php';

$rows = [
    ['ID' => '10000001', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['ID' => '10000002', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['ID' => '10000003', 'Name' => 'Efua Owusu', 'Score' => 64],
];

$date = '2026-12-28';
$exporters = [
    new CsvExporter('Lab Scores', $date),
    new MarkdownExporter('Lab Scores', $date),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab_scores') . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter('Lab Scores', $date);
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}
