<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithCustomCsvSettings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\BeforeExport;
use Illuminate\Support\Str;

class SiteDetailExport implements FromCollection, WithHeadings, WithCustomCsvSettings, WithEvents
{
    protected $details;
    protected $site;
    protected $customer;
    protected $fileName;

    public function __construct($details, $site, $customer, $fileName)
    {
        $this->details = $details;
        $this->site = $site;
        $this->customer = $customer;
        $this->fileName = $fileName;
    }

    public function collection()
    {
        return $this->details;
    }

    public function headings(): array
    {
        if ($this->details->isEmpty()) {
            return [];
        }

        return collect($this->details->first())->keys()->map(function ($key) {
            return $this->formatColumnName($key);
        })->toArray();
    }

    protected function formatColumnName($name)
    {
        // Mengganti underscore dengan spasi dan mengkapitalisasi setiap kata
        return Str::title(str_replace('_', ' ', $name));
    }

    public function registerEvents(): array
    {
        return [
            BeforeExport::class => function(BeforeExport $event) {
                $event->writer->getDelegate()->getProperties()->setTitle($this->fileName);
            },
        ];
    }

    public function getCsvSettings(): array
    {
        return [
            'delimiter' => ',',
            'enclosure' => '"',
            'line_ending' => "\r\n",
            'use_bom' => false,
            'include_separator_line' => false,
            'excel_compatibility' => false,
        ];
    }
}