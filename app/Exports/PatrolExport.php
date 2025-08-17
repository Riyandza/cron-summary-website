<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PatrolExport implements FromCollection, WithHeadings
{
    protected $patrols;

    public function __construct($patrols)
    {
        $this->patrols = $patrols;
    }

    public function collection()
    {
        return $this->patrols;
    }

    public function headings(): array
    {
        return [
            'Cust ID',
            'Site ID',
            'Patrol ID',
            'Patrol Loc DateTime',
            'Patrol Loc ID'
        ];
    }
}