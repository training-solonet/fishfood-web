<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Wifi;
use App\Models\Device;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $network = Wifi::first();
        $device = Device::first();
        $schedules = Schedule::all();
        $sch_count = Schedule::count();
        $active_schedules = Schedule::where('status', 'active')->count();

        $now = Carbon::now('Asia/Jakarta');
        
        $latest_schedule = Schedule::where('schedule_time', '<', $now->format('H:i:s'))
            ->orderBy('schedule_time', 'desc')
            ->first();

        $feed_time_carbon = null;

        if ($latest_schedule) {
            $feed_time_carbon = Carbon::createFromTimeString($latest_schedule->schedule_time, 'Asia/Jakarta');
        } else {
            $last_schedule_time_of_day = Schedule::orderBy('schedule_time', 'desc')->first();

            if ($last_schedule_time_of_day) {
                $feed_time_carbon = Carbon::createFromTimeString($last_schedule_time_of_day->schedule_time, 'Asia/Jakarta')->subDay();
            }
        }
        
        $last_feed = 'No Data';

        if ($feed_time_carbon) {
            $last_feed = $feed_time_carbon->diffForHumans([
                'parts' => 2,
                'short' => true,
            ]);
        }

        $next_schedule_db = Schedule::where('schedule_time', '>', $now->format('H:i:s'))
            ->orderBy('schedule_time', 'asc')
            ->first();

        $next_feed_time_carbon = null;

        if ($next_schedule_db) {
            $next_feed_time_carbon = Carbon::createFromTimeString($next_schedule_db->schedule_time, 'Asia/Jakarta');
        } else {
            $first_schedule_time_of_day = Schedule::orderBy('schedule_time', 'asc')->first();

            if ($first_schedule_time_of_day) {
                $next_feed_time_carbon = Carbon::createFromTimeString($first_schedule_time_of_day->schedule_time, 'Asia/Jakarta')->addDay();
            }
        }

        $next_feed = 'No Data'; 

        if ($next_feed_time_carbon) {
            $seconds_until_next_feed = $now->diffInSeconds($next_feed_time_carbon);
            
            $hours = floor($seconds_until_next_feed / 3600);
            $minutes = floor(($seconds_until_next_feed % 3600) / 60);
            $seconds = $seconds_until_next_feed % 60;
            
            $next_feed = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
        }

        return view('dashboard', [
            'network' => $network,
            'device' => $device,
            'schedules' => $schedules,
            'active_schedules' => $active_schedules,
            'sch_count' => $sch_count,
            'last_feed' => $last_feed,
            'next_feed' => $next_feed, 
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function dashboardData()
    {
        $network = Wifi::first();
        $device = Device::first();
        $schedules = Schedule::orderBy('schedule_time', 'asc')->get();
        $sch_count = Schedule::count();
        $active_schedules = Schedule::where('status', 'active')->count();

        $now = Carbon::now('Asia/Jakarta');

        // Latest schedule (past)
        $latest_schedule = Schedule::where('schedule_time', '<', $now->format('H:i:s'))
            ->orderBy('schedule_time', 'desc')
            ->first();

        $feed_time_carbon = null;
        if ($latest_schedule) {
            $feed_time_carbon = Carbon::createFromTimeString($latest_schedule->schedule_time, 'Asia/Jakarta');
        } else {
            $last_schedule_time_of_day = Schedule::orderBy('schedule_time', 'desc')->first();
            if ($last_schedule_time_of_day) {
                $feed_time_carbon = Carbon::createFromTimeString($last_schedule_time_of_day->schedule_time, 'Asia/Jakarta')->subDay();
            }
        }

        $last_feed = 'No Data';
        if ($feed_time_carbon) {
            $last_feed = $feed_time_carbon->diffForHumans([
                'parts' => 2,
                'short' => true,
            ]);
        }

        // Next schedule
        $next_schedule_db = Schedule::where('schedule_time', '>', $now->format('H:i:s'))
            ->orderBy('schedule_time', 'asc')
            ->first();

        $next_feed_time_carbon = null;
        if ($next_schedule_db) {
            $next_feed_time_carbon = Carbon::createFromTimeString($next_schedule_db->schedule_time, 'Asia/Jakarta');
        } else {
            $first_schedule_time_of_day = Schedule::orderBy('schedule_time', 'asc')->first();
            if ($first_schedule_time_of_day) {
                $next_feed_time_carbon = Carbon::createFromTimeString($first_schedule_time_of_day->schedule_time, 'Asia/Jakarta')->addDay();
            }
        }

        $next_feed = 'No Data';
        if ($next_feed_time_carbon) {
            $seconds_until_next_feed = $now->diffInSeconds($next_feed_time_carbon);
            $hours = floor($seconds_until_next_feed / 3600);
            $minutes = floor(($seconds_until_next_feed % 3600) / 60);
            $seconds = $seconds_until_next_feed % 60;
            $next_feed = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
        }

        return response()->json([
            'network' => $network,
            'device' => $device,
            'schedules' => $schedules,
            'active_schedules' => $active_schedules,
            'sch_count' => $sch_count,
            'last_feed' => $last_feed,
            'next_feed' => $next_feed,
        ]);
    }
}
