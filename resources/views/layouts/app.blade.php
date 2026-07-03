<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'LMCC - Gereja Kasih Karunia')</title>
    <meta name="description" content="@yield('meta_description', 'House of Mutual Encouragement - Gereja yang mengasihi dan menguatkan satu sama lain')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Archivo', sans-serif; background: #06101f; color: #e2e8f0; }
        .text-gradient { background: linear-gradient(135deg, #3d9eff, #b4a0ff); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .card-dark { background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); }
        .btn-primary { background: linear-gradient(135deg, #3d9eff, #2563eb); }
        .btn-accent { background: linear-gradient(135deg, #b4a0ff, #7c3aed); }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    <!-- Desktop Header -->
    <header class="hidden md:block sticky top-0 z-50 bg-[#06101f]/95 backdrop-blur border-b border-white/10">
        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <svg class="w-10 h-10 text-[#3d9eff]" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="4">
                    <path d="M50 15 L25 40 L25 70 L75 70 L75 40 Z" stroke-linejoin="round"/>
                    <rect x="42" y="5" width="16" height="30" rx="3" fill="currentColor" opacity="0.5"/>
                    <rect x="20" y="20" width="60" height="16" rx="3" fill="currentColor" opacity="0.5"/>
                </svg>
                <span class="text-xl font-extrabold tracking-wider">GEREJA KASIH KARUNIA</span>
            </a>
            <nav class="flex items-center gap-6 text-sm font-semibold">
                <a href="{{ route('home') }}" class="hover:text-[#3d9eff] transition">Beranda</a>
                <a href="{{ route('profile') }}" class="hover:text-[#3d9eff] transition">Profil</a>
                <a href="{{ route('schedule') }}" class="hover:text-[#3d9eff] transition">Jadwal</a>
                <a href="{{ route('articles.index') }}" class="hover:text-[#3d9eff] transition">Berita</a>
                <a href="{{ route('gallery') }}" class="hover:text-[#3d9eff] transition">Galeri</a>
                <a href="{{ route('contact') }}" class="hover:text-[#3d9eff] transition">Kontak</a>
                <a href="{{ route('donation') }}" class="hover:text-[#3d9eff] transition">Donasi</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary px-4 py-2 rounded-lg">Dashboard</a>
                @else
                    <a href="{{ route('google.login') }}" class="btn-primary px-4 py-2 rounded-lg">Login</a>
                @endauth
            </nav>
        </div>
    </header>

    <!-- Mobile Header -->
    <header class="md:hidden sticky top-0 z-50 bg-[#06101f]/95 backdrop-blur border-b border-white/10">
        <div class="px-4 py-3 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <svg class="w-8 h-8 text-[#3d9eff]" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="4">
                    <path d="M50 15 L25 40 L25 70 L75 70 L75 40 Z" stroke-linejoin="round"/>
                </svg>
                <span class="text-sm font-extrabold tracking-wider">LMCC</span>
            </a>
            @auth
                <a href="{{ route('dashboard') }}" class="text-xs btn-primary px-3 py-1.5 rounded-lg">Dashboard</a>
            @else
                <a href="{{ route('google.login') }}" class="text-xs btn-primary px-3 py-1.5 rounded-lg">Login</a>
            @endauth
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1">
        @if(session('success'))
            <div class="max-w-7xl mx-auto px-4 mt-4">
                <div class="bg-green-500/20 border border-green-500/50 text-green-300 px-4 py-3 rounded-lg text-sm">
                    {{ session('success') }}
                </div>
            </div>
        @endif
        @yield('content')
    </main>

    <!-- Desktop Footer -->
    <footer class="hidden md:block border-t border-white/10 mt-16">
        <div class="max-w-7xl mx-auto px-6 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-lg font-extrabold mb-3">GEREJA KASIH KARUNIA</h3>
                    <p class="text-sm text-gray-400">House of Mutual Encouragement</p>
                    <p class="text-sm text-gray-400 mt-2">Jakarta, Indonesia</p>
                </div>
                <div>
                    <h3 class="text-lg font-extrabold mb-3">Hubungi Kami</h3>
                    <p class="text-sm text-gray-400">WhatsApp: 0889-9595-7999</p>
                    <p class="text-sm text-gray-400">Email: info@mylmcc.id</p>
                </div>
                <div>
                    <h3 class="text-lg font-extrabold mb-3">Ikuti Kami</h3>
                    <div class="flex gap-4">
                        <a href="#" class="text-gray-400 hover:text-[#3d9eff] transition">Instagram</a>
                        <a href="#" class="text-gray-400 hover:text-[#3d9eff] transition">TikTok</a>
                        <a href="#" class="text-gray-400 hover:text-[#3d9eff] transition">YouTube</a>
                    </div>
                </div>
            </div>
            <div class="border-t border-white/10 mt-8 pt-6 text-center text-xs text-gray-500">
                &copy; {{ date('Y') }} Gereja Kasih Karunia. All rights reserved.
            </div>
        </div>
    </footer>

    <!-- Mobile Bottom Nav -->
    <nav class="md:hidden fixed bottom-0 left-0 right-0 z-50 bg-[#0a1929] border-t border-white/10">
        <div class="flex items-center justify-around py-2">
            <a href="{{ route('home') }}" class="flex flex-col items-center gap-1 text-xs text-gray-400 hover:text-[#3d9eff]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                Beranda
            </a>
            <a href="{{ route('articles.index') }}" class="flex flex-col items-center gap-1 text-xs text-gray-400 hover:text-[#3d9eff]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                Berita
            </a>
            <a href="{{ route('gallery') }}" class="flex flex-col items-center gap-1 text-xs text-gray-400 hover:text-[#3d9eff]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                Galeri
            </a>
            <a href="{{ route('contact') }}" class="flex flex-col items-center gap-1 text-xs text-gray-400 hover:text-[#3d9eff]">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                Kontak
            </a>
            @auth
                <a href="{{ route('dashboard') }}" class="flex flex-col items-center gap-1 text-xs text-gray-400 hover:text-[#3d9eff]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Akun
                </a>
            @else
                <a href="{{ route('google.login') }}" class="flex flex-col items-center gap-1 text-xs text-gray-400 hover:text-[#3d9eff]">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                    Login
                </a>
            @endauth
        </div>
    </nav>

    <!-- Mobile bottom padding -->
    <div class="md:hidden h-16"></div>
</body>
</html>
