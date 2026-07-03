<?php
namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Announcement;
use App\Models\Schedule;
use App\Models\Setting;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke()
    {
        $schedules = Schedule::where('is_active', true)->orderBy('day_of_week')->get();
        $announcements = Announcement::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            })
            ->latest()
            ->take(5)
            ->get();
        $latestArticles = Article::where('is_published', true)
            ->with('category')
            ->latest('published_at')
            ->take(3)
            ->get();
        $settings = Setting::pluck('value', 'key');
        
        return view('home', compact('schedules', 'announcements', 'latestArticles', 'settings'));
    }
}
