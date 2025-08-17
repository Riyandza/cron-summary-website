<?php

namespace App\Exports;

use App\Models\TrAttendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AttendanceExport implements FromCollection, WithHeadings
{
    protected $attendances;

    public function __construct($attendances)
    {
        $this->attendances = $attendances;
    }

    public function collection()
    {
        return $this->attendances;
    }

    public function headings(): array
    {
        return [
            'Cust_ID',
            'Site_ID',
            'Officer_ID',
            'Attd_Date',
            'Officer_Shift'
        ];
    }
}
