<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MsSite;
use App\Models\MsCustomer;
use App\Models\TrAttendance;
use App\Models\TrActivity;
use App\Models\TrPatrol;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AttendanceExport;
use App\Exports\ActivityExport;
use App\Exports\PatrolExport;

class DataController extends Controller
{
    public function __construct()
    {
        $this->middleware('refresh.token');
    }

    public function attendance()
    {
        $customers = MsCustomer::all(); 
        return view('data.attendance', compact('customers'));
    }

    public function activity()
    {
        $customers = MsCustomer::all(); 
        return view('data.activity', compact('customers'));
    }

    public function patrol()
    {
        $customers = MsCustomer::all(); 
        return view('data.patrol', compact('customers'));
    }
    public function obtainSites(Request $request)
    {
        $cust_id = $request->query('cust_id');
    
        if ($cust_id && $cust_id !== '') {
            $sites = MsSite::where('Cust_ID', $cust_id)->get(['Site_ID', 'Site_Name']);
            return response()->json(['sites' => $sites]);
        }
    

        return response()->json(['sites' => [], 'message' => 'No valid Cust_ID provided']);
    }

    public function searchAttendance(Request $request)
    {
        $cust_id = $request->input('cust_id');
        $site_id = $request->input('site_id');
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');
        $page = $request->input('page', 1);
    
        $query = TrAttendance::where('Cust_ID', $cust_id)
            ->where('Site_ID', $site_id);
    
        if ($start_date) {
            $query->whereDate('Attd_Date', '>=', $start_date);
        }
    
        if ($end_date) {
            $query->whereDate('Attd_Date', '<=', $end_date);
        }
    
        $query->orderBy('Attd_Date', 'asc');
    
        $attendances = $query->paginate(20, ['Cust_ID', 'Site_ID', 'Officer_ID', 'Attd_Date', 'Officer_Shift'], 'page', $page);
    
        if ($attendances->isEmpty()) {
            return response()->json(['attendances' => [], 'message' => 'No data found', 'pagination' => null]);
        }
    
        $attendances->getCollection()->transform(function ($attendance) {
            $attendance->Attd_DateTime = Carbon::parse($attendance->Attd_Date)->format('Y-m-d H:i:s');
            return $attendance;
        });
    
        return response()->json([
            'attendances' => $attendances->items(),
            'pagination' => [
                'current_page' => $attendances->currentPage(),
                'last_page' => $attendances->lastPage(),
                'per_page' => $attendances->perPage(),
                'total' => $attendances->total(),
            ]
        ]);
    }
    
    public function searchActivity(Request $request)
    {
        $cust_id = $request->input('cust_id');
        $site_id = $request->input('site_id');
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');
        $page = $request->input('page', 1);
    
        $query = TrActivity::where('Cust_ID', $cust_id)
            ->where('Site_ID', $site_id);
    
        if ($start_date) {
            $query->whereDate('Activity_Date', '>=', $start_date);
        }
    
        if ($end_date) {
            $query->whereDate('Activity_Date', '<=', $end_date);
        }
    
        $query->orderBy('Activity_Date', 'asc')->orderBy('Activity_Time', 'asc');
    
        $activities = $query->paginate(20, ['Cust_ID', 'Site_ID', 'Officer_ID', 'Activity_Date', 'Activity_Time'], 'page', $page);
    
        if ($activities->isEmpty()) {
            return response()->json(['activities' => [], 'message' => 'No data found', 'pagination' => null]);
        }
    
        $activities->getCollection()->transform(function ($activity) {
            $activity->Activity_DateTime = Carbon::parse($activity->Activity_Date . ' ' . $activity->Activity_Time)->format('Y-m-d H:i:s');
            return $activity;
        });
    
        return response()->json([
            'activities' => $activities->items(),
            'pagination' => [
                'current_page' => $activities->currentPage(),
                'last_page' => $activities->lastPage(),
                'per_page' => $activities->perPage(),
                'total' => $activities->total(),
            ]
        ]);
    }

    public function searchPatrol(Request $request)
    {
        $cust_id = $request->input('cust_id');
        $site_id = $request->input('site_id');
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');
        $page = $request->input('page', 1);
    
        $query = TrPatrol::where('Cust_ID', $cust_id)
            ->where('Site_ID', $site_id);
    
        if ($start_date) {
            $query->whereDate('Patrol_Loc_DateTime', '>=', $start_date);
        }
    
        if ($end_date) {
            $query->whereDate('Patrol_Loc_DateTime', '<=', $end_date);
        }
    
        $query->orderBy('Patrol_Loc_DateTime', 'asc');
    
        $patrols = $query->paginate(20, ['Cust_ID', 'Site_ID', 'Patrol_ID', 'Patrol_Loc_DateTime', 'Patrol_Loc_ID'], 'page', $page);
    
        if ($patrols->isEmpty()) {
            return response()->json(['patrols' => [], 'message' => 'No data found', 'pagination' => null]);
        }
    
        return response()->json([
            'patrols' => $patrols->items(),
            'pagination' => [
                'current_page' => $patrols->currentPage(),
                'last_page' => $patrols->lastPage(),
                'per_page' => $patrols->perPage(),
                'total' => $patrols->total(),
            ]
        ]);
    }

    public function exportAttendance(Request $request)
    {
        $cust_id = $request->input('cust_id');
        $site_id = $request->input('site_id');
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');

        $query = TrAttendance::where('Cust_ID', $cust_id)
            ->where('Site_ID', $site_id);

        if ($start_date) {
            $query->whereDate('Attd_Date', '>=', $start_date);
        }

        if ($end_date) {
            $query->whereDate('Attd_Date', '<=', $end_date);
        }

        $attendances = $query->get(['Cust_ID', 'Site_ID', 'Officer_ID', 'Attd_Date', 'Officer_Shift']);

        return Excel::download(new AttendanceExport($attendances), 'attendance_data.xlsx');
    }

    public function exportActivity(Request $request)
    {
        $cust_id = $request->input('cust_id');
        $site_id = $request->input('site_id');
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');

        $query = TrActivity::where('Cust_ID', $cust_id)
            ->where('Site_ID', $site_id);

        if ($start_date) {
            $query->whereDate('Activity_Date', '>=', $start_date);
        }

        if ($end_date) {
            $query->whereDate('Activity_Date', '<=', $end_date);
        }

        $activities = $query->get(['Cust_ID', 'Site_ID', 'Officer_ID', 'Activity_Date', 'Activity_Time']);

        return Excel::download(new ActivityExport($activities), 'activity_data.xlsx');
    }

    public function exportPatrol(Request $request)
    {
        $cust_id = $request->input('cust_id');
        $site_id = $request->input('site_id');
        $start_date = $request->input('start_date');
        $end_date = $request->input('end_date');

        $query = TrPatrol::where('Cust_ID', $cust_id)
            ->where('Site_ID', $site_id);

        if ($start_date) {
            $query->whereDate('Patrol_Loc_DateTime', '>=', $start_date);
        }

        if ($end_date) {
            $query->whereDate('Patrol_Loc_DateTime', '<=', $end_date);
        }

        $patrols = $query->get(['Cust_ID', 'Site_ID', 'Patrol_ID', 'Patrol_Loc_DateTime', 'Patrol_Loc_ID']);

        return Excel::download(new PatrolExport($patrols), 'patrol_data.xlsx');
    }
}