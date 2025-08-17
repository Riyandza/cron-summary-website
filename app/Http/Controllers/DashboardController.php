<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\MsCustomer;
use App\Models\MsSite;
use App\Exports\SiteDetailExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Str;
use PDF;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('refresh.token'); // Terapkan middleware di sini
    }

    public function index()
    {
        $now = Carbon::now();
        $weeklyData = $this->getCountData('weekly', $now);
        $monthlyData = $this->getCountData('monthly', $now);
        $yearlyData = $this->getCountData('yearly', $now);

        return view('dashboard.dashboard', [
            'weeklyData' => $weeklyData,
            'monthlyData' => $monthlyData,
            'yearlyData' => $yearlyData,
        ]);
    }

    private function getCountData($period, $currentDate)
    {
        $tables = [
            'attendance' => ['db' => 'db_attendance', 'table' => 'tr_attendance', 'date_column' => 'Attd_Date'],
            'activity' => ['db' => 'db_activity', 'table' => 'tr_activity', 'date_column' => 'Activity_Date'],
            'patrol' => ['db' => 'db_patrol', 'table' => 'tr_patrol', 'date_column' => 'Patrol_Loc_DateTime'],
            'officer' => ['db' => 'db_adp', 'table' => 'ms_officer', 'date_column' => 'created_at'],
        ];

        $data = [];

        foreach ($tables as $key => $table) {
            list($startDate, $endDate) = $this->getDateRange($period, $currentDate);
            $lastPeriod = $this->findLastPeriodWithData($table, $period, $startDate, $endDate);

            if ($lastPeriod) {
                $data[$key] = [
                    'count' => DB::connection($table['db'])->table($table['table'])
                        ->whereBetween($table['date_column'], [$lastPeriod['start'], $lastPeriod['end']])
                        ->count(),
                    'start_date' => $lastPeriod['start'],
                    'end_date' => $lastPeriod['end']
                ];
            } else {
                $data[$key] = [
                    'count' => 0,
                    'start_date' => $startDate,
                    'end_date' => $endDate
                ];
            }
        }

        return $data;
    }

    private function getDateRange($period, $currentDate)
    {
        switch ($period) {
            case 'weekly':
                $startDate = $currentDate->copy()->startOfWeek();
                $endDate = $currentDate->copy()->endOfWeek();
                break;
            case 'monthly':
                $startDate = $currentDate->copy()->startOfMonth();
                $endDate = $currentDate->copy()->endOfMonth();
                break;
            case 'yearly':
                $startDate = $currentDate->copy()->startOfYear();
                $endDate = $currentDate->copy()->endOfYear();
                break;
            default:
                throw new \Exception("Invalid period");
        }
        return [$startDate, $endDate];
    }

    private function findLastPeriodWithData($table, $period, $startDate, $endDate)
    {
        $currentStart = $startDate->copy();
        $currentEnd = $endDate->copy();

        while ($currentStart->year >= 2024) {
            $hasData = DB::connection($table['db'])->table($table['table'])
                ->whereBetween($table['date_column'], [$currentStart, $currentEnd])
                ->exists();

            if ($hasData) {
                return ['start' => $currentStart, 'end' => $currentEnd];
            }

            // Move to the previous period
            switch ($period) {
                case 'weekly':
                    $currentStart->subWeek();
                    $currentEnd = $currentStart->copy()->endOfWeek();
                    break;
                case 'monthly':
                    $currentStart->subMonth();
                    $currentEnd = $currentStart->copy()->endOfMonth();
                    break;
                case 'yearly':
                    return null; // For yearly, we don't look for previous periods
            }
        }

        return null;
    }
    
    public function getSiteList(Request $request)
    {
        $period = $request->input('period');
        $dataType = $request->input('dataType');
        $startDate = Carbon::parse($request->input('startDate'));
        $endDate = Carbon::parse($request->input('endDate'));

        $siteIds = $this->getSites($dataType, $startDate, $endDate);
        $sites = MsSite::whereIn('Site_ID', $siteIds)->get();

        return view('dashboard.site-list', compact('sites', 'period', 'dataType', 'startDate', 'endDate'));
    }

    public function getSiteDetail(Request $request)
    {
        $siteId = $request->input('siteId');
        $period = $request->input('period');
        $dataType = $request->input('dataType');
        $startDate = Carbon::parse($request->input('startDate'));
        $endDate = Carbon::parse($request->input('endDate'));

        $site = MsSite::where('Site_ID', $siteId)->first();
        $customer = MsCustomer::where('Cust_ID', $site->Cust_ID)->first();
        $details = $this->getSiteDetails($siteId, $dataType, $startDate, $endDate);

        return view('dashboard.site-detail', compact('details', 'site', 'customer', 'period', 'dataType', 'startDate', 'endDate'));
    }

    private function getStartDate($period)
    {
        $now = Carbon::now();
        switch ($period) {
            case 'weekly':
                return $now->startOfWeek();
            case 'monthly':
                return $now->startOfMonth();
            case 'yearly':
                return $now->startOfYear();
            default:
                return $now->subDays(7);
        }
    }

    private function getSites($dataType, $startDate, $endDate)
    {
        $table = $this->getTableInfo($dataType);
        return DB::connection($table['db'])->table($table['table'])
            ->whereBetween($table['date_column'], [$startDate, $endDate])
            ->distinct()
            ->pluck('Site_ID');
    }

    private function getSiteDetails($siteId, $dataType, $startDate, $endDate)
    {
        $table = $this->getTableInfo($dataType);
        return DB::connection($table['db'])->table($table['table'])
            ->where('Site_ID', $siteId)
            ->whereBetween($table['date_column'], [$startDate, $endDate])
            ->get();
    }

    private function getTableInfo($dataType)
    {
        $tables = [
            'attendance' => ['db' => 'db_attendance', 'table' => 'tr_attendance', 'date_column' => 'Attd_Date'],
            'activity' => ['db' => 'db_activity', 'table' => 'tr_activity', 'date_column' => 'Activity_Date'],
            'patrol' => ['db' => 'db_patrol', 'table' => 'tr_patrol', 'date_column' => 'Patrol_Loc_DateTime'],
            'officer' => ['db' => 'db_adp', 'table' => 'ms_officer', 'date_column' => 'created_at'],
        ];

        return $tables[$dataType];
    }

    public function exportSiteDetail(Request $request)
    {
        $siteId = $request->input('siteId');
        $period = $request->input('period');
        $dataType = $request->input('dataType');
        $startDate = Carbon::parse($request->input('startDate'));
        $endDate = Carbon::parse($request->input('endDate'));
    
        $site = MsSite::where('Site_ID', $siteId)->first();
        $customer = MsCustomer::where('Cust_ID', $site->Cust_ID)->first();
        $details = $this->getSiteDetails($siteId, $dataType, $startDate, $endDate);
    
        $fileName = "site details {$siteId} {$dataType} {$period}.xlsx";
        $fileName = str_replace(' ', '-', $fileName); // Mengganti spasi dengan tanda hubung
    
        return Excel::download(new SiteDetailExport($details, $site, $customer, $fileName), $fileName);
    }
    
    public function printSiteDetail(Request $request)
    {
        $siteId = $request->input('siteId');
        $period = $request->input('period');
        $dataType = $request->input('dataType');
        $startDate = Carbon::parse($request->input('startDate'));
        $endDate = Carbon::parse($request->input('endDate'));
    
        $site = MsSite::where('Site_ID', $siteId)->first();
        $customer = MsCustomer::where('Cust_ID', $site->Cust_ID)->first();
        $details = $this->getSiteDetails($siteId, $dataType, $startDate, $endDate);
    
        // Konversi setiap item dalam $details menjadi array
        $details = $details->map(function ($item) {
            return (array) $item;
        });
    
        $itemsPerPage = 20; // Sesuaikan jumlah item per halaman
        $chunkedDetails = $details->chunk($itemsPerPage);
    
        // Format column names
        $columnNames = [];
        if ($details->isNotEmpty()) {
            $columnNames = array_keys($details->first());
            $columnNames = array_map(function($name) {
                return Str::title(str_replace('_', ' ', $name));
            }, $columnNames);
        }
    
        $pdf = PDF::loadView('dashboard.site-detail-pdf', compact(
            'site', 'customer', 'chunkedDetails', 'dataType', 'period', 
            'startDate', 'endDate', 'columnNames'
        ))->setPaper('a4', 'landscape');
    
        $fileName = "site detail {$siteId} {$dataType} {$period}.pdf";
        $fileName = str_replace(' ', '-', $fileName); // Mengganti spasi dengan tanda hubung
    
        return $pdf->stream($fileName);
    }
}
