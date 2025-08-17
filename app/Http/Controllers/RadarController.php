<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RadarController extends Controller
{
    public function index()
    {
        $customers = DB::table('db_adp.ms_sites as s')
            ->join('db_adp.ms_customer as c', 's.Cust_ID', '=', 'c.Cust_ID')
            ->leftJoin('db_adp.ms_officer as o', 'c.Cust_ID', '=', 'o.Cust_ID')
            ->select(
                'c.Cust_ID',
                'c.cust_name',
                'c.address',
                'c.Customer_Status',
                DB::raw('FIRST_VALUE(s.Lat) OVER (PARTITION BY s.Cust_ID ORDER BY s.Lat) as Lat'),
                DB::raw('FIRST_VALUE(s.Lng) OVER (PARTITION BY s.Cust_ID ORDER BY s.Lat) as Lng'),
                DB::raw('COUNT(DISTINCT s.Site_ID) as total_sites'),
                DB::raw('COUNT(DISTINCT o.Officer_ID) as total_officers')
            )
            ->whereNotNull('s.Lat')
            ->where('s.Lat', '!=', '')
            ->whereNotNull('s.Lng')
            ->where('s.Lng', '!=', '')
            ->groupBy('c.Cust_ID', 'c.cust_name', 'c.address', 'c.Customer_Status')
            ->get();

        return view('radar', compact('customers'));
    }
}