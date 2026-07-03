@extends('layouts.app')

@section('content')
<section class="py-16">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold text-center mb-12 gradient-text">Berita & Artikel</h1>

        <div class="flex flex-wrap gap-2 mb-8 justify-center">
            <a href="{{ route('articles.index') }}" class="px-4 py-2 rounded-full text-sm transition {{ request()->has('category') && !request('category') ? 'bg-blue-600 text-white' : 'bg-gray-800 text-gray-300 hover:bg-gray-700' }}">
                Semua
            </a>
            @foreach($categories as $category)
            <a href="{{ route('articles.index', ['category' => $category->slug]) }}" class="px-4 py-2 rounded-full text-sm transition {{ request('category') === $category->slug ? 'bg-blue-600 text-white' : 'bg-gray-800 text-gray-300 hover:bg-gray-700' }}">
                {{ $category->name }}
            </a>
            @endforeach
        </div>

        <div class="flex flex-wrap gap-2 mb-8 justify-center">
            <a href="{{ route('articles.index', array_merge(request()->except('type'), ['type' => 'article'])) }}" class="px-4 py-2 rounded-full text-sm transition {{ request('type') === 'article' ? 'bg-purple-600 text-white' : 'bg-gray-800 text-gray-300 hover:bg-gray-700' }}">
                Artikel
            </a>
            <a href="{{ route('articles.index', array_merge(request()->except('type'), ['type' => 'sermon'])) }}" class="px-4 py-2 rounded-full text-sm transition {{ request('type') === 'sermon' ? 'bg-purple-600 text-white' : 'bg-gray-800 text-gray-300 hover:bg-gray-700' }}">
                Khotbah
            </a>
            <a href="{{ route('articles.index', array_merge(request()->except('type'), ['type' => 'devotional'])) }}" class="px-4 py-2 rounded-full text-sm transition {{ request('type') === 'devotional' ? 'bg-purple-600 text-white' : 'bg-gray-800 text-gray-300 hover:bg-gray-700' }}>
                Renungan
            </a>
        </div>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse($articles as $article)
            <a href="{{ route('articles.show', $article->slug) }}" class="card-dark rounded-xl p-6 hover:bg-gray-800 transition group">
                @if($article->featured_image)
                <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" class="w-full h-48 object-cover rounded-lg mb-4">
                @endif

                <div class="flex items-center gap-2 mb-3">
                    <span class="px-3 py-1 bg-blue-600/20 text-blue-400 text-xs rounded-full">{{ $article->category->name ?? 'Umum' }}</span>
                    <span class="px-3 py-1 bg-purple-600/20 text-purple-400 text-xs rounded-full capitalize">{{ $article->type }}</span>
                </div>

                <h3 class="text-xl font-semibold text-white mb-2 group-hover:text-blue-400 transition">{{ $article->title }}</h3>
                <p class="text-gray-400 text-sm mb-4 line-clamp-3">{{ $article->excerpt }}</p>

                <div class="flex items-center justify-between text-gray-500 text-sm">
                    <span>{{ $article->author->name ?? 'Admin' }}</span>
                    <span>{{ $article->created_at->format('d M Y') }}</span>
                </div>
            </a>
            @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500">Belum ada artikel.</p>
            </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $articles->withQueryString()->links() }}
        </div>
    </div>
</section>
@endsection