<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrPatrol extends Model
{
    protected $connection = 'db_patrol';
    protected $table = 'tr_patrol';
    public $timestamps = false;

    protected $fillable = [
        'Cust_ID', 'Site_ID', 'Patrol_ID', 'Patrol_Loc_DateTime', 'Patrol_Loc_ID'
    ];
}