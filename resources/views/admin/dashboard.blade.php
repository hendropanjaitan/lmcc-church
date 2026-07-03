@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('header', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
    <div class="card-dark rounded-xl p-4">
        <p class="text-xs text-gray-400 mb-1">Total Pengguna</p>
        <p class="text-2xl font-extrabold text-[#3d9eff]">{{ $totalUsers ?? 0 }}</p>
    </div>
    <div class="card-dark rounded-xl p-4">
        <p class="text-xs text-gray-400 mb-1">Total Artikel</p>
        <p class="text-2xl font-extrabold text-[#3d9eff]">{{ $totalArticles ?? 0 }}</p>
    </div>
    <div class="card-dark rounded-xl p-4">
        <p class="text-xs text-gray-400 mb-1">Total Donasi</p>
        <p class="text-2xl font-extrabold text-green-400">Rp {{ number_format($totalDonations ?? 0, 0, ',', '.') }}</p>
    </div>
    <div class="card-dark rounded-xl p-4">
        <p class="text-xs text-gray-400 mb-1">Donasi Pending</p>
        <p class="text-2xl font-extrabold text-yellow-400">{{ $pendingDonations ?? 0 }}</p>
    </div>
    <div class="card-dark rounded-xl p-4">
        <p class="text-xs text-gray-400 mb-1">Pesan Baru</p>
        <p class="text-2xl font-extrabold text-orange-400">{{ $unreadContacts ?? 0 }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="card-dark rounded-xl p-5">
        <h2 class="text-sm font-bold mb-4">Donasi Terbaru</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-500 border-b border-white/10">
                        <th class="pb-2 font-medium">Nama</th>
                        <th class="pb-2 font-medium">Jumlah</th>
                        <th class="pb-2 font-medium">Status</th>
                        <th class="pb-2 font-medium">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentDonations ?? [] as $donation)
                        <tr class="border-b border-white/5">
                            <td class="py-2.5">{{ $donation->user->name ?? '-' }}</td>
                            <td class="py-2.5">Rp {{ number_format($donation->amount, 0, ',', '.') }}</td>
                            <td class="py-2.5">
                                @if($donation->status === 'verified')
                                    <span class="text-green-400 text-xs">Terverifikasi</span>
                                @elseif($donation->status === 'rejected')
                                    <span class="text-red-400 text-xs">Ditolak</span>
                                @else
                                    <span class="text-yellow-400 text-xs">Pending</span>
                                @endif
                            </td>
                            <td class="py-2.5 text-gray-500">{{ $donation->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-4 text-center text-gray-500">Belum ada donasi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-dark rounded-xl p-5">
        <h2 class="text-sm font-bold mb-4">Pesan Terbaru</h2>
        <div class="space-y-3">
            @forelse($recentContacts ?? [] as $contact)
                <a href="{{ route('admin.contacts.show', $contact) }}" class="block p-3 rounded-lg hover:bg-white/5 border border-white/5">
                    <div class="flex items-center justify-between mb-1">
                        <span class="text-sm font-semibold">{{ $contact->name }}</span>
                        <span class="text-xs text-gray-500">{{ $contact->created_at->format('d M') }}</span>
                    </div>
                    <p class="text-xs text-gray-400 truncate">{{ $contact->subject }}</p>
                </a>
            @empty
                <p class="text-center text-gray-500 py-4 text-sm">Belum ada pesan</p>
            @endforelse
        </div>
    </div>
</div>
@endsection