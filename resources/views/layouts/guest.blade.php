<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>Login - LMCC</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@600;700;800&display=swap" rel="stylesheet">
    </head>
    <body class="font-sans text-gray-200 antialiased" style="font-family: 'Archivo', sans-serif; background: #06101f;">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div>
                <a href="/" class="flex items-center gap-2">
                    <svg class="w-12 h-12 text-[#3d9eff]" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="4">
                        <path d="M50 15 L25 40 L25 70 L75 70 L75 40 Z" stroke-linejoin="round"/>
                        <rect x="42" y="5" width="16" height="30" rx="3" fill="currentColor" opacity="0.5"/>
                        <rect x="20" y="20" width="60" height="16" rx="3" fill="currentColor" opacity="0.5"/>
                    </svg>
                    <span class="text-lg font-extrabold tracking-wider">LMCC</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white/5 border border-white/10 shadow-md overflow-hidden sm:rounded-lg">
                {{ $slot }}
            </div>

            <a href="/" class="mt-4 text-xs text-gray-500 hover:text-gray-300">← Kembali ke Beranda</a>
        </div>
    </body>
</html>
