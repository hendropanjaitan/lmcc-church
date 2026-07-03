<?php
namespace App\Http\Controllers;

use App\Models\{Article, Category, Donation, Contact, Gallery, Page, Schedule, Service, Setting, Announcement, User, ActivityLog};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (Auth::check() && Auth::user()->role !== 'admin') {
                abort(403);
            }
            return $next($request);
        });
    }

    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_articles' => Article::count(),
            'total_donations' => Donation::where('status', 'verified')->sum('amount'),
            'pending_donations' => Donation::where('status', 'pending')->count(),
            'total_contacts' => Contact::where('is_read', false)->count(),
            'total_galleries' => Gallery::count(),
        ];
        $recentDonations = Donation::with('user')->latest()->take(10)->get();
        $recentContacts = Contact::latest()->take(5)->get();
        return view('admin.dashboard', compact('stats', 'recentDonations', 'recentContacts'));
    }

    public function articles(Request $request)
    {
        $query = Article::with('category', 'user');
        if ($request->filled('search')) {
            $query->where('title', 'like', "%{$request->search}%");
        }
        $articles = $query->latest()->paginate(15);
        return view('admin.articles.index', compact('articles'));
    }

    public function articlesCreate()
    {
        $categories = Category::where('type', 'article')->where('is_active', true)->get();
        return view('admin.articles.create', compact('categories'));
    }

    public function articlesStore(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:500',
            'type' => 'required|in:article,sermon,devotional',
            'is_published' => 'boolean',
            'featured_image' => 'nullable|image|max:2048',
        ]);
        $validated['user_id'] = Auth::id();
        $validated['slug'] = \Illuminate\Support\Str::slug($validated['title']);
        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('articles', 'public');
        }
        $validated['is_published'] = $request->boolean('is_published');
        $validated['published_at'] = $validated['is_published'] ? now() : null;
        Article::create($validated);
        return redirect()->route('admin.articles')->with('success', 'Artikel berhasil dibuat!');
    }

    public function articlesEdit(Article $article)
    {
        $categories = Category::where('type', 'article')->where('is_active', true)->get();
        return view('admin.articles.edit', compact('article', 'categories'));
    }

    public function articlesUpdate(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:500',
            'type' => 'required|in:article,sermon,devotional',
            'is_published' => 'boolean',
            'featured_image' => 'nullable|image|max:2048',
        ]);
        $validated['slug'] = \Illuminate\Support\Str::slug($validated['title']);
        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('articles', 'public');
        }
        $validated['is_published'] = $request->boolean('is_published');
        $validated['published_at'] = $validated['is_published'] && !$article->published_at ? now() : $article->published_at;
        $article->update($validated);
        return redirect()->route('admin.articles')->with('success', 'Artikel berhasil diupdate!');
    }

    public function articlesDestroy(Article $article)
    {
        $article->delete();
        return redirect()->route('admin.articles')->with('success', 'Artikel berhasil dihapus!');
    }

    // Schedules CRUD
    public function schedules()
    {
        $schedules = Schedule::latest()->paginate(15);
        return view('admin.schedules.index', compact('schedules'));
    }

    public function schedulesCreate()
    {
        return view('admin.schedules.create');
    }

    public function schedulesStore(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'day_of_week' => 'required|string',
            'start_time' => 'required',
            'end_time' => 'nullable',
            'location' => 'nullable|string|max:255',
            'recurrence' => 'required|in:weekly,monthly,one_time',
            'specific_date' => 'nullable|date',
            'is_active' => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active');
        Schedule::create($validated);
        return redirect()->route('admin.schedules')->with('success', 'Jadwal berhasil dibuat!');
    }

    public function schedulesEdit(Schedule $schedule)
    {
        return view('admin.schedules.edit', compact('schedule'));
    }

    public function schedulesUpdate(Request $request, Schedule $schedule)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'day_of_week' => 'required|string',
            'start_time' => 'required',
            'end_time' => 'nullable',
            'location' => 'nullable|string|max:255',
            'recurrence' => 'required|in:weekly,monthly,one_time',
            'specific_date' => 'nullable|date',
            'is_active' => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active');
        $schedule->update($validated);
        return redirect()->route('admin.schedules')->with('success', 'Jadwal berhasil diupdate!');
    }

    public function schedulesDestroy(Schedule $schedule)
    {
        $schedule->delete();
        return redirect()->route('admin.schedules')->with('success', 'Jadwal berhasil dihapus!');
    }

    // Donations
    public function donations(Request $request)
    {
        $query = Donation::with('user');
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $donations = $query->latest()->paginate(15);
        return view('admin.donations.index', compact('donations'));
    }

    public function donationsVerify(Donation $donation)
    {
        $donation->update(['status' => 'verified', 'verified_at' => now()]);
        return back()->with('success', 'Donasi berhasil diverifikasi!');
    }

    public function donationsReject(Donation $donation)
    {
        $donation->update(['status' => 'rejected']);
        return back()->with('success', 'Donasi ditolak.');
    }

    // Contacts
    public function contacts()
    {
        $contacts = Contact::latest()->paginate(15);
        return view('admin.contacts.index', compact('contacts'));
    }

    public function contactsShow(Contact $contact)
    {
        $contact->update(['is_read' => true]);
        return view('admin.contacts.show', compact('contact'));
    }

    // Users
    public function users(Request $request)
    {
        $query = User::query();
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        $users = $query->latest()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function usersUpdateRole(Request $request, User $user)
    {
        $validated = $request->validate(['role' => 'required|in:admin,pelayan,jemaat']);
        $user->update($validated);
        return back()->with('success', 'Role berhasil diupdate!');
    }

    // Settings
    public function settings()
    {
        $settings = Setting::pluck('value', 'key');
        return view('admin.settings.index', compact('settings'));
    }

    public function settingsUpdate(Request $request)
    {
        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'site_tagline' => 'nullable|string|max:255',
            'site_description' => 'nullable|string|max:1000',
            'site_email' => 'nullable|email|max:255',
            'site_phone' => 'nullable|string|max:20',
            'site_address' => 'nullable|string|max:500',
            'site_whatsapp' => 'nullable|string|max:20',
            'instagram' => 'nullable|string|max:100',
            'tiktok' => 'nullable|string|max:100',
            'youtube' => 'nullable|string|max:100',
        ]);
        foreach ($validated as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        return redirect()->route('admin.settings')->with('success', 'Pengaturan berhasil diupdate!');
    }

    // Pages
    public function pages()
    {
        $pages = Page::latest()->paginate(15);
        return view('admin.pages.index', compact('pages'));
    }

    public function pagesCreate()
    {
        return view('admin.pages.create');
    }

    public function pagesStore(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'meta_description' => 'nullable|string|max:500',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ]);
        $validated['slug'] = \Illuminate\Support\Str::slug($validated['title']);
        $validated['is_published'] = $request->boolean('is_published');
        Page::create($validated);
        return redirect()->route('admin.pages')->with('success', 'Halaman berhasil dibuat!');
    }

    public function pagesEdit(Page $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    public function pagesUpdate(Request $request, Page $page)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'meta_description' => 'nullable|string|max:500',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ]);
        $validated['slug'] = \Illuminate\Support\Str::slug($validated['title']);
        $validated['is_published'] = $request->boolean('is_published');
        $page->update($validated);
        return redirect()->route('admin.pages')->with('success', 'Halaman berhasil diupdate!');
    }

    public function pagesDestroy(Page $page)
    {
        $page->delete();
        return redirect()->route('admin.pages')->with('success', 'Halaman berhasil dihapus!');
    }

    // Categories
    public function categories()
    {
        $categories = Category::latest()->paginate(15);
        return view('admin.categories.index', compact('categories'));
    }

    public function categoriesStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:article,gallery,schedule',
            'description' => 'nullable|string|max:500',
        ]);
        $validated['slug'] = \Illuminate\Support\Str::slug($validated['name']);
        Category::create($validated);
        return back()->with('success', 'Kategori berhasil dibuat!');
    }

    public function categoriesDestroy(Category $category)
    {
        $category->delete();
        return back()->with('success', 'Kategori berhasil dihapus!');
    }
}
