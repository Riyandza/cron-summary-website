<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrActivity extends Model
{
    protected $connection = 'db_activity';
    protected $table = 'tr_activity';
    public $timestamps = false;

    protected $fillable = [
        'Cust_ID', 'Site_ID', 'Officer_ID', 'Activity_Date', 'Activity_Time'
    ];
}