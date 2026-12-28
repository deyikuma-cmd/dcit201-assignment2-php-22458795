<?php
declare(strict_types=1);

// Name: Deana Eyram Kuma
// Student ID: 22458795
// Question 4: Abstraction

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: " . $count . " | " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if (empty($rows)) {
            return $this->formatFooter(0);
        }

        $columns = array_keys($rows[0]);

        $output = $this->formatHeader($columns) . "\n";

        foreach ($rows as $row) {
            $output .= $this->formatRow($row) . "\n";
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }
}

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(",", $row);
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $heading = "# " . $this->title . "\n\n";

        $header = "| " . implode(" | ", $columns) . " |\n";

        $separator = "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |";

        return $heading . $header . $separator;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    $folder = __DIR__ . "/output";

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $path = $folder . "/" . $basename . "." . $e->getFileExtension();

    file_put_contents($path, $e->export($rows));

    return $path;
}

// ======================================
// TEST PROGRAM
// ======================================

echo "QUESTION 4: ABSTRACTION\n\n";

$rows = [
    [
        "Student ID" => "22458795",
        "Name" => "Deana Eyram Kuma",
        "Score" => 85
    ],
    [
        "Student ID" => "22458796",
        "Name" => "Student Two",
        "Score" => 76
    ],
    [
        "Student ID" => "22458797",
        "Name" => "Student Three",
        "Score" => 68
    ]
];

$csv = new CsvExporter(
    "DCIT 201 Lab Scores",
    "2026-12-28"
);

$markdown = new MarkdownExporter(
    "DCIT 201 Lab Scores",
    "2026-12-28"
);

echo "CSV EXPORT:\n";
echo $csv->export($rows) . "\n\n";

echo "MARKDOWN EXPORT:\n";
echo $markdown->export($rows) . "\n\n";

echo "Saving files:\n";

echo saveReport($csv, $rows, "lab_scores") . "\n";
echo saveReport($markdown, $rows, "lab_scores") . "\n";

echo "\nTesting abstract class:\n";

try {
    eval('$report = new ReportExporter("Test", "2026-12-28");');
} catch (Error $e) {
    echo "Error: " . $e->getMessage() . "\n";
}