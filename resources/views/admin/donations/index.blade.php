@extends('layouts.admin')

@section('title', 'Donasi')
@section('header', 'Donasi')

@section('content')
<div class="flex items-center gap-2 mb-6">
    <a href="{{ route('admin.donations') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ !request('status') ? 'bg-[#3d9eff] text-white' : 'bg-white/5 text-gray-400 hover:text-white' }}">Semua</a>
    <a href="{{ route('admin.donations', ['status' => 'pending']) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ request('status') == 'pending' ? 'bg-yellow-500/20 text-yellow-400' : 'bg-white/5 text-gray-400 hover:text-white' }}">Pending</a>
    <a href="{{ route('admin.donations', ['status' => 'verified']) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ request('status') == 'verified' ? 'bg-green-500/20 text-green-400' : 'bg-white/5 text-gray-400 hover:text-white' }}">Terverifikasi</a>
    <a href="{{ route('admin.donations', ['status' => 'rejected']) }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold {{ request('status') == 'rejected' ? 'bg-red-500/20 text-red-400' : 'bg-white/5 text-gray-400 hover:text-white' }}">Ditolak</a>
</div>

<div class="card-dark rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-gray-500 border-b border-white/10">
                <th class="px-4 py-3 font-medium">Pengguna</th>
                <th class="px-4 py-3 font-medium">Jumlah</th>
                <th class="px-4 py-3 font-medium">Tujuan</th>
                <th class="px-4 py-3 font-medium">Status</th>
                <th class="px-4 py-3 font-medium">Tanggal</th>
                <th class="px-4 py-3 font-medium text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($donations as $donation)
                <tr class="border-b border-white/5 hover:bg-white/5">
                    <td class="px-4 py-3">{{ $donation->user->name ?? '-' }}</td>
                    <td class="px-4 py-3 text-green-400 font-semibold">Rp {{ number_format($donation->amount, 0, ',', '.') }}</td>
                    <td class="px-4 py-3 text-gray-400">{{ $donation->purpose ?? '-' }}</td>
                    <td class="px-4 py-3">
                        @if($donation->status === 'verified')
                            <span class="text-green-400 text-xs">Terverifikasi</span>
                        @elseif($donation->status === 'rejected')
                            <span class="text-red-400 text-xs">Ditolak</span>
                        @else
                            <span class="text-yellow-400 text-xs">Pending</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-gray-500">{{ $donation->created_at->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-2">
                            @if($donation->payment_proof)
                                <a href="{{ asset('storage/' . $donation->payment_proof) }}" target="_blank" class="text-[#3d9eff] hover:text-[#2d8eef] text-xs">Bukti</a>
                            @endif
                            @if($donation->status === 'pending')
                                <form action="{{ route('admin.donations.verify', $donation) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-green-400 hover:text-green-300 text-xs">Verifikasi</button>
                                </form>
                                <form action="{{ route('admin.donations.reject', $donation) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-red-400 hover:text-red-300 text-xs" onclick="return confirm('Tolak donasi ini?')">Tolak</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">Tidak ada donasi</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $donations->withQueryString()->links() }}
</div>
@endsection