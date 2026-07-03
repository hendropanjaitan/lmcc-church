<?php
namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Schedule;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $donations = $user->donations()->latest()->take(5)->get();
        $totalDonation = $user->donations()->where('status', 'verified')->sum('amount');
        $schedules = Schedule::where('is_active', true)->get();
        $latestArticles = Article::where('is_published', true)->latest('published_at')->take(3)->get();
        
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        if ($user->role === 'pelayan') {
            return view('dashboard.pelayan', compact('user', 'donations', 'totalDonation', 'schedules', 'latestArticles'));
        }
        return view('dashboard.user', compact('user', 'donations', 'totalDonation', 'schedules', 'latestArticles'));
    }
}
