<?php
namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Category;
use App\Models\Setting;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = Gallery::where('is_published', true)->with('category');
        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }
        $galleries = $query->latest()->paginate(12);
        $categories = Category::where('type', 'gallery')->where('is_active', true)->get();
        $settings = Setting::pluck('value', 'key');
        return view('galleries.index', compact('galleries', 'categories', 'settings'));
    }
}
