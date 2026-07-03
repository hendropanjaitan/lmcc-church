@extends('layouts.app')
@section('title', 'Dashboard Pelayan')
@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-extrabold mb-6">Dashboard Pelayan</h1>
    
    <!-- Welcome Card -->
    <div class="card-dark rounded-xl p-6 mb-6">
        <h2 class="text-lg font-bold mb-2">Selamat datang, {{ $user->name }}!</h2>
        <p class="text-gray-400 text-sm">House of Mutual Encouragement</p>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-6">
        <div class="card-dark rounded-xl p-4 text-center">
            <p class="text-2xl font-extrabold text-[#3d9eff]">Rp {{ number_format($totalDonation, 0, ',', '.') }}</p>
            <p class="text-xs text-gray-400 mt-1">Total Donasi</p>
        </div>
        <div class="card-dark rounded-xl p-4 text-center">
            <p class="text-2xl font-extrabold text-[#b4a0ff]">{{ $donations->count() }}</p>
            <p class="text-xs text-gray-400 mt-1">Riwayat Donasi</p>
        </div>
        <div class="card-dark rounded-xl p-4 text-center">
            <p class="text-2xl font-extrabold text-green-400">{{ $schedules->count() }}</p>
            <p class="text-xs text-gray-400 mt-1">Jadwal Aktif</p>
        </div>
    </div>

    <!-- Ministry Schedule -->
    <div class="card-dark rounded-xl p-6 mb-6">
        <h3 class="text-lg font-bold mb-4">Jadwal Pelayanan Anda</h3>
        @if(isset($ministrySchedules) && $ministrySchedules->isNotEmpty())
            <div class="space-y-3">
                @foreach($ministrySchedules as $schedule)
                <div class="flex items-center justify-between py-2 border-b border-white/5">
                    <div>
                        <p class="text-sm font-semibold">{{ $schedule->title ?? $schedule->service->name ?? 'Pelayanan' }}</p>
                        <p class="text-xs text-gray-500">{{ $schedule->date?->format('d M Y') ?? '-' }}{{ isset($schedule->time) ? ' • '.$schedule->time : '' }}</p>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full {{ $schedule->status === 'active' ? 'bg-green-500/20 text-green-300' : 'bg-gray-500/20 text-gray-400' }}">
                        {{ ucfirst($schedule->status ?? 'active') }}
                    </span>
                </div>
                @endforeach
            </div>
        @else
            <p class="text-gray-500 text-sm">Belum ada jadwal pelayanan.</p>
        @endif
    </div>

    <!-- Quick Actions -->
    <div class="card-dark rounded-xl p-6 mb-6">
        <h3 class="text-lg font-bold mb-4">Aksi Cepat</h3>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-white/5 hover:bg-white/10 text-sm font-semibold transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                Perbarui Profil
            </a>
            <a href="{{ route('ministry.assignments') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-white/5 hover:bg-white/10 text-sm font-semibold transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                Kelola Pelayanan
            </a>
        </div>
    </div>

    <!-- Recent Donations -->
    <div class="card-dark rounded-xl p-6 mb-6">
        <h3 class="text-lg font-bold mb-4">Riwayat Donasi Terakhir</h3>
        @if($donations->isEmpty())
            <p class="text-gray-500 text-sm">Belum ada donasi.</p>
        @else
            <div class="space-y-3">
                @foreach($donations as $donation)
                <div class="flex items-center justify-between py-2 border-b border-white/5">
                    <div>
                        <p class="text-sm font-semibold">Rp {{ number_format($donation->amount, 0, ',', '.') }}</p>
                        <p class="text-xs text-gray-500">{{ $donation->purpose ?? 'Donasi' }}</p>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full {{ $donation->status === 'verified' ? 'bg-green-500/20 text-green-300' : ($donation->status === 'pending' ? 'bg-yellow-500/20 text-yellow-300' : 'bg-red-500/20 text-red-300') }}">
                        {{ ucfirst($donation->status) }}
                    </span>
                </div>
                @endforeach
            </div>
        @endif
        <a href="{{ route('donation') }}" class="inline-block mt-4 text-sm text-[#3d9eff] hover:underline">Donasi lagi →</a>
    </div>

    <!-- Latest Articles -->
    <div class="card-dark rounded-xl p-6">
        <h3 class="text-lg font-bold mb-4">Berita Terbaru</h3>
        @if($latestArticles->isEmpty())
            <p class="text-gray-500 text-sm">Belum ada berita.</p>
        @else
            <div class="space-y-3">
                @foreach($latestArticles as $article)
                <a href="{{ route('articles.show', $article->slug) }}" class="block py-2 border-b border-white/5 hover:text-[#3d9eff] transition">
                    <p class="text-sm font-semibold">{{ $article->title }}</p>
                    <p class="text-xs text-gray-500">{{ $article->published_at?->diffForHumans() }}</p>
                </a>
                @endforeach
            </div>
        @endif
        <a href="{{ route('articles.index') }}" class="inline-block mt-4 text-sm text-[#3d9eff] hover:underline">Lihat semua →</a>
    </div>
</div>
@endsection
