<?php

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    protected function stamp(string $date): string 
    {
        return "Generated on" . $date;
    }
}

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ){
    }

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;
    abstract public function getFileExtension(): string;

    protected function formatFooter(int $count): string 
    {
        return "Records: " .$count."|".$this->stamp($this->date);
    }

    final public function export(array $rows): string 
    {
        if(empty ($rows)) {
            return $this->formatFooter(0);
        }

        $lines = [];
        $lines[]= $this->formatHeader(array_keys($rows[0]));

        foreach ($rows as $row){
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines);
    }
}

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string 
    {
        return implode("," , $columns);
    }

    protected function formatRow(array $row): string 
    {
        return implode("," , array_values($row));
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
        $separator = array_fill(0, count($columns), "---");

        return
        "|". implode("|", $columns). "\n".
        "|". implode("|", $separator). "\n";
    }

    protected function formatRow(array $row): string 
    {
        return "|".implode("|", array_values($row))."|";
    }

    public function getFileExtension(): string 
    {
        return "md";
    }
}

function saveReport(Exportable $e, array $rows, string $basename): string 
{
    $folder = __DIR__. "/output";

    if (!is_dir($folder)){
        mkdir($folder, 0777, true);
    }

    $path = "output/" . $basename . "." . $e->getFileExtension();

    file_put_contents(__DIR__."/". $path, $e->export(rows));

    return $path;
}
