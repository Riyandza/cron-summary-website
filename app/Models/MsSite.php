<?php

// app/Models/MsSite.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MsSite extends Model
{
    protected $table = 'ms_sites';
    protected $connection = 'db_adp';
    protected $primaryKey = 'Site_ID';
    public $timestamps = false;
    protected $keyType = 'string'; // Karena Cust_ID adalah string
    protected $fillable = [
        'Site_ID', 'Site_Name', 'Cust_ID', // tambahkan kolom lain yang diperlukan
    ];
}