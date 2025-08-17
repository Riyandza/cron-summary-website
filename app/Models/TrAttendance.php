<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrAttendance extends Model
{
    protected $connection = 'db_attendance';
    protected $table = 'tr_attendance';
    public $timestamps = false;

    protected $fillable = [
        'Cust_ID', 'Site_ID', 'Officer_ID', 'Attd_Date', 'Officer_Shift'
    ];
}