<?php
namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Setting;

class ProfileController extends Controller
{
    public function index()
    {
        $page = Page::where('slug', 'tentang-kami')->where('is_published', true)->firstOrFail();
        $settings = Setting::pluck('value', 'key');
        return view('profile', compact('page', 'settings'));
    }
}
