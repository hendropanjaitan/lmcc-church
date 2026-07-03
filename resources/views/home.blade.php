@extends('layouts.app')

@section('title', 'Beranda - Gereja Kasih Karunia')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-[#3d9eff]/10 via-transparent to-[#b4a0ff]/10"></div>
    <div class="absolute top-20 left-10 w-72 h-72 bg-[#3d9eff]/5 rounded-full blur-3xl"></div>
    <div class="absolute bottom-10 right-10 w-96 h-96 bg-[#b4a0ff]/5 rounded-full blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 py-20 md:py-32 text-center">
        <div class="inline-block px-4 py-1.5 rounded-full card-dark text-xs font-semibold text-[#3d9eff] mb-6">
            Welcome to LMCC
        </div>
        <h1 class="text-4xl md:text-6xl lg:text-7xl font-extrabold tracking-tight mb-6">
            <span class="text-gradient">GEREJA KASIH</span><br>
            <span class="text-gradient">KARUNIA</span>
        </h1>
        <p class="text-lg md:text-xl text-gray-400 max-w-2xl mx-auto mb-10">
            House of Mutual Encouragement — Gereja yang mengasihi dan menguatkan satu sama lain
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('schedule') }}" class="btn-primary px-8 py-3 rounded-xl font-bold text-sm hover:shadow-lg hover:shadow-blue-500/25 transition">
                Lihat Jadwal Ibadah
            </a>
            <a href="{{ route('donation') }}" class="btn-accent px-8 py-3 rounded-xl font-bold text-sm hover:shadow-lg hover:shadow-purple-500/25 transition">
                Donasi Sekarang
            </a>
        </div>
    </div>
</section>

<!-- Schedule Section -->
@if(isset($schedules) && $schedules->count())
<section class="max-w-7xl mx-auto px-4 py-16">
    <div class="text-center mb-12">
        <h2 class="text-3xl md:text-4xl font-extrabold mb-3">Jadwal <span class="text-gradient">Ibadah</span></h2>
        <p class="text-gray-400 text-sm">Bergabunglah bersama kami dalam ibadah</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        @foreach($schedules as $schedule)
        <div class="card-dark rounded-xl p-6 hover:border-[#3d9eff]/30 transition group">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-lg bg-[#3d9eff]/10 flex items-center justify-center group-hover:bg-[#3d9eff]/20 transition">
                    <svg class="w-5 h-5 text-[#3d9eff]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <h3 class="font-bold text-sm">{{ $schedule->day }}</h3>
                    <p class="text-xs text-gray-400">{{ $schedule->time }}</p>
                </div>
            </div>
            <p class="text-sm text-gray-400">{{ $schedule->name }}</p>
        </div>
        @endforeach
    </div>
</section>
@endif

<!-- Announcements Section -->
@if(isset($announcements) && $announcements->count())
<section class="max-w-7xl mx-auto px-4 py-16">
    <div class="text-center mb-12">
        <h2 class="text-3xl md:text-4xl font-extrabold mb-3">Pengumuman <span class="text-gradient">Terbaru</span></h2>
        <p class="text-gray-400 text-sm">Informasi penting untuk jemaat</p>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($announcements as $announcement)
        <div class="card-dark rounded-xl overflow-hidden hover:border-[#3d9eff]/30 transition group">
            @if($announcement->image)
            <div class="h-48 overflow-hidden">
                <img src="{{ asset('storage/' . $announcement->image) }}" alt="{{ $announcement->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
            </div>
            @endif
            <div class="p-6">
                <div class="flex items-center gap-2 mb-3">
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-[#3d9eff]/10 text-[#3d9eff]">Pengumuman</span>
                    <span class="text-xs text-gray-500">{{ $announcement->created_at->format('d M Y') }}</span>
                </div>
                <h3 class="font-bold text-lg mb-2 group-hover:text-[#3d9eff] transition">{{ $announcement->title }}</h3>
                <p class="text-sm text-gray-400 line-clamp-3">{{ $announcement->excerpt ?? Str::limit(strip_tags($announcement->content), 120) }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endif

<!-- Latest Articles Section -->
@if(isset($latestArticles) && $latestArticles->count())
<section class="max-w-7xl mx-auto px-4 py-16">
    <div class="flex items-center justify-between mb-12">
        <div>
            <h2 class="text-3xl md:text-4xl font-extrabold mb-3">Berita <span class="text-gradient">Terbaru</span></h2>
            <p class="text-gray-400 text-sm">Informasi dan kabar dari gereja</p>
        </div>
        <a href="{{ route('articles.index') }}" class="hidden md:inline-flex items-center gap-2 text-sm font-semibold text-[#3d9eff] hover:text-[#2563eb] transition">
            Lihat Semua
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($latestArticles as $article)
        <a href="{{ route('articles.show', $article->slug) }}" class="card-dark rounded-xl overflow-hidden hover:border-[#3d9eff]/30 transition group block">
            @if($article->image)
            <div class="h-48 overflow-hidden">
                <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
            </div>
            @else
            <div class="h-48 bg-gradient-to-br from-[#3d9eff]/20 to-[#b4a0ff]/20 flex items-center justify-center">
                <svg class="w-12 h-12 text-[#3d9eff]/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
            </div>
            @endif
            <div class="p-6">
                <div class="flex items-center gap-2 mb-3">
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-[#b4a0ff]/10 text-[#b4a0ff]">Berita</span>
                    <span class="text-xs text-gray-500">{{ $article->created_at->format('d M Y') }}</span>
                </div>
                <h3 class="font-bold text-lg mb-2 group-hover:text-[#3d9eff] transition line-clamp-2">{{ $article->title }}</h3>
                <p class="text-sm text-gray-400 line-clamp-3">{{ $article->excerpt ?? Str::limit(strip_tags($article->content), 120) }}</p>
            </div>
        </a>
        @endforeach
    </div>
    <div class="md:hidden mt-8 text-center">
        <a href="{{ route('articles.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#3d9eff]">
            Lihat Semua Berita
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>
</section>
@endif

<!-- Donate CTA Section -->
<section class="max-w-7xl mx-auto px-4 py-16">
    <div class="relative overflow-hidden rounded-2xl">
        <div class="absolute inset-0 bg-gradient-to-r from-[#3d9eff]/20 to-[#b4a0ff]/20"></div>
        <div class="absolute top-0 right-0 w-64 h-64 bg-[#b4a0ff]/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-[#3d9eff]/10 rounded-full blur-3xl"></div>
        <div class="relative card-dark rounded-2xl p-8 md:p-12 text-center">
            <div class="w-16 h-16 mx-auto mb-6 rounded-full bg-[#b4a0ff]/10 flex items-center justify-center">
                <svg class="w-8 h-8 text-[#b4a0ff]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            </div>
            <h2 class="text-2xl md:text-3xl font-extrabold mb-3">Dukung <span class="text-gradient">Pelayanan</span> Kami</h2>
            <p class="text-gray-400 text-sm max-w-xl mx-auto mb-8">
                Dengan kemurahan hati Anda, kami dapat terus melayani komunitas dan menjalankan pelayanan bagi kemuliaan Tuhan.
            </p>
            <a href="{{ route('donation') }}" class="btn-accent px-8 py-3 rounded-xl font-bold text-sm hover:shadow-lg hover:shadow-purple-500/25 transition inline-flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Donasi Sekarang
            </a>
        </div>
    </div>
</section>
@endsection
