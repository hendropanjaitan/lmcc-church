@extends('layouts.app')

@section('content')
<section class="py-16">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold text-center mb-12 gradient-text">Galeri</h1>

        <div class="flex flex-wrap gap-2 mb-8 justify-center">
            <a href="{{ route('galleries.index') }}" class="px-4 py-2 rounded-full text-sm transition {{ !request('category') ? 'bg-blue-600 text-white' : 'bg-gray-800 text-gray-300 hover:bg-gray-700' }}">
                Semua
            </a>
            @foreach($categories as $category)
            <a href="{{ route('galleries.index', ['category' => $category->slug]) }}" class="px-4 py-2 rounded-full text-sm transition {{ request('category') === $category->slug ? 'bg-blue-600 text-white' : 'bg-gray-800 text-gray-300 hover:bg-gray-700' }}">
                {{ $category->name }}
            </a>
            @endforeach
        </div>

        <div class="grid gap-6 grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
            @forelse($galleries as $gallery)
            <div class="card-dark rounded-xl overflow-hidden group">
                <div class="relative">
                    <img src="{{ asset('storage/' . $gallery->image_path) }}" alt="{{ $gallery->title }}" class="w-full h-64 object-cover group-hover:scale-105 transition duration-300">

                    <div class="absolute top-2 right-2">
                        @if($gallery->type === 'video')
                        <span class="px-2 py-1 bg-red-600 text-white text-xs rounded-full flex items-center gap-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"></path>
                            </svg>
                            Video
                        </span>
                        @else
                        <span class="px-2 py-1 bg-blue-600 text-white text-xs rounded-full">Gambar</span>
                        @endif
                    </div>
                </div>

                <div class="p-4">
                    <h3 class="text-lg font-semibold text-white">{{ $gallery->title }}</h3>
                    @if($gallery->category)
                    <p class="text-gray-400 text-sm mt-1">{{ $gallery->category->name }}</p>
                    @endif
                </div>
            </div>
            @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500">Belum ada galeri.</p>
            </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $galleries->withQueryString()->links() }}
        </div>
    </div>
</section>
@endsection