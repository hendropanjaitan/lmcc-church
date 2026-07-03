@extends('layouts.app')

@section('content')
<section class="py-16">
    <div class="container mx-auto px-4">
        <a href="{{ route('articles.index') }}" class="inline-flex items-center text-blue-400 hover:text-blue-300 mb-8">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Kembali ke Artikel
        </a>

        <article class="card-dark rounded-xl p-8 max-w-4xl mx-auto">
            @if($article->featured_image)
            <img src="{{ asset('storage/' . $article->featured_image) }}" alt="{{ $article->title }}" class="w-full h-64 md:h-96 object-cover rounded-lg mb-8">
            @endif

            <div class="flex items-center gap-2 mb-4">
                @if($article->category)
                <span class="px-3 py-1 bg-blue-600/20 text-blue-400 text-sm rounded-full">{{ $article->category->name }}</span>
                @endif
                <span class="px-3 py-1 bg-purple-600/20 text-purple-400 text-sm rounded-full capitalize">{{ $article->type }}</span>
            </div>

            <h1 class="text-3xl md:text-4xl font-bold text-white mb-4">{{ $article->title }}</h1>

            <div class="flex items-center gap-4 text-gray-400 text-sm mb-8">
                <span>Oleh: {{ $article->author->name ?? 'Admin' }}</span>
                <span>•</span>
                <span>{{ $article->created_at->format('d M Y') }}</span>
            </div>

            <div class="prose prose-invert max-w-none">
                {!! $article->content !!}
            </div>
        </article>
    </div>
</section>
@endsection