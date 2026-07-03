<?php
namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Setting;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::where('is_published', true)->with('category', 'user');
        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('slug', $request->category));
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        $articles = $query->latest('published_at')->paginate(9);
        $categories = Category::where('type', 'article')->where('is_active', true)->get();
        $settings = Setting::pluck('value', 'key');
        return view('articles.index', compact('articles', 'categories', 'settings'));
    }

    public function show($slug)
    {
        $article = Article::where('slug', $slug)->where('is_published', true)->with('category', 'user')->firstOrFail();
        $article->increment('views_count');
        $settings = Setting::pluck('value', 'key');
        return view('articles.show', compact('article', 'settings'));
    }
}
