<?php

// app/Models/MsCustomer.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MsCustomer extends Model
{
    protected $table = 'ms_customer';
    protected $connection = 'db_adp';
    protected $primaryKey = 'Cust_ID';
    public $incrementing = false; // Karena Cust_ID bukan auto-increment
    protected $keyType = 'string'; // Karena Cust_ID adalah string
    public $timestamps = false;
    protected $fillable = [
        'Cust_ID', 'Cust_Name', // tambahkan kolom lain yang diperlukan
    ];
}


