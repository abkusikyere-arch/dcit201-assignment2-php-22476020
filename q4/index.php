<?php

require_once "ReportExporter.php";

$scores = [
    ["student" => "Akua Doe", "index" => "11223344", "lab" => 1, "score" => 18],
    ["student" => "Adowa mensah", "index" => "11223355", "lab" => 1, "score" => 15],
    ["student" => "yaa naa", "index" => "11223366", "lab" => 1, "score" => 20],
];

$today = date("Y-m-d");

$csv = new CsvExporter("DCIT201 Lab Scores", $today);
$markdown = new MarkdownExporter("DCIT201 Lab Scores", $today);

echo "<h2>CSV export</h2>";
echo "<pre>" . htmlspecialchars($csv->export($scores)) . "</pre>";

echo "<h2>Markdown export</h2>";
echo "<pre>" . htmlspecialchars($markdown->export($scores)) . "</pre>";

echo "Saved: " . saveReport($csv, $scores, "lab_scores") . "<br>\n";
echo "Saved: " . saveReport($markdown, $scores, "lab_scores") . "<br>\n";

try {
    $bad = new ReportExporter("Test", $today);
    echo "ReportExporter was created.<br>\n";
} catch (Error $e) {
    echo "ReportExporter cannot be instantiated: " .
        $e->getMessage() . "<br>\n";
}
