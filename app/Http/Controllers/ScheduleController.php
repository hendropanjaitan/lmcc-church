<?php
namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Setting;

class ScheduleController extends Controller
{
    public function index()
    {
        $schedules = Schedule::where('is_active', true)->get()->groupBy('day_of_week');
        $settings = Setting::pluck('value', 'key');
        return view('schedules.index', compact('schedules', 'settings'));
    }
}
