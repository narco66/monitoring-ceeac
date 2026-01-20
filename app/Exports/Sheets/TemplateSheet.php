<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class TemplateSheet implements FromArray, WithHeadings, WithTitle
{
    public function __construct(private string $title, private array $headings)
    {
    }

    public function headings(): array
    {
        return $this->headings;
    }

    public function array(): array
    {
        return [];
    }

    public function title(): string
    {
        return $this->title;
    }
}
