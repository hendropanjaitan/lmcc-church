@extends('layouts.app')

@section('content')
<section class="py-16">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold text-center mb-12 gradient-text">Donasi</h1>

        <div class="grid gap-8 lg:grid-cols-2">
            <div class="card-dark rounded-xl p-8">
                <h2 class="text-2xl font-semibold text-white mb-4">Dukung Pelayanan Kami</h2>
                <p class="text-gray-400 mb-6">
                    Dukungan Anda membantu kami untuk terus melayani dan menjalankan berbagai program pelayanan gereja.
                    Setiap donasi yang diberikan akan digunakan untuk kebutuhan operasional dan pengembangan pelayanan.
                </p>

                <div class="bg-gray-800 rounded-xl p-8 mb-6 flex items-center justify-center h-48">
                    <div class="text-center">
                        <div class="text-6xl font-bold text-blue-400 mb-2">QRIS</div>
                        <p class="text-gray-400">Scan untuk melakukan donasi</p>
                    </div>
                </div>

                <form action="{{ route('donation.store') }}" method="POST">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label for="amount" class="block text-gray-300 mb-2">Jumlah Donasi (Rp)</label>
                            <input type="number" name="amount" id="amount" value="{{ old('amount') }}" min="1000" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-blue-500 @error('amount') border-red-500 @enderror" required placeholder="Masukkan jumlah donasi">
                            @error('amount')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="purpose" class="block text-gray-300 mb-2">Tujuan Donasi</label>
                            <select name="purpose" id="purpose" class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-blue-500 @error('purpose') border-red-500 @enderror" required>
                                <option value="">Pilih Tujuan</option>
                                <option value="persepuluhan" {{ old('purpose') === 'persepuluhan' ? 'selected' : '' }}>Persepuluhan</option>
                                <option value="persembahan" {{ old('purpose') === 'persembahan' ? 'selected' : '' }}>Persembahan</option>
                                <option value="perpuluhan_muda" {{ old('purpose') === 'perpuluhan_muda' ? 'selected' : '' }}>Perpuluhan Muda</option>
                                <option value="lainnya" {{ old('purpose') === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @error('purpose')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold py-3 rounded-lg hover:opacity-90 transition">
                            Donasi Sekarang
                        </button>
                    </div>
                </form>
            </div>

            @auth
            <div class="card-dark rounded-xl p-8">
                <h2 class="text-2xl font-semibold text-white mb-6">Riwayat Donasi</h2>

                @if($userDonations->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b border-gray-700">
                                <th class="pb-3 text-gray-400 font-medium">Tanggal</th>
                                <th class="pb-3 text-gray-400 font-medium">Jumlah</th>
                                <th class="pb-3 text-gray-400 font-medium">Tujuan</th>
                                <th class="pb-3 text-gray-400 font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-700/50">
                            @foreach($userDonations as $donation)
                            <tr>
                                <td class="py-3 text-white text-sm">{{ $donation->created_at->format('d M Y') }}</td>
                                <td class="py-3 text-white text-sm">Rp {{ number_format($donation->amount, 0, ',', '.') }}</td>
                                <td class="py-3 text-gray-400 text-sm capitalize">{{ str_replace('_', ' ', $donation->purpose) }}</td>
                                <td class="py-3">
                                    @if($donation->status === 'verified')
                                    <span class="px-2 py-1 bg-green-600/20 text-green-400 text-xs rounded-full">Terverifikasi</span>
                                    @elseif($donation->status === 'pending')
                                    <span class="px-2 py-1 bg-yellow-600/20 text-yellow-400 text-xs rounded-full">Menunggu</span>
                                    @else
                                    <span class="px-2 py-1 bg-red-600/20 text-red-400 text-xs rounded-full">Ditolak</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-gray-500 text-center py-8">Belum ada riwayat donasi.</p>
                @endif
            </div>
            @endauth

            @guest
            <div class="card-dark rounded-xl p-8 flex items-center justify-center">
                <div class="text-center">
                    <svg class="w-16 h-16 text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    <h3 class="text-xl font-semibold text-white mb-2">Masuk untuk Melihat Riwayat</h3>
                    <p class="text-gray-400 mb-6">Login untuk melihat riwayat donasi Anda</p>
                    <a href="{{ route('login') }}" class="inline-block bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold px-6 py-3 rounded-lg hover:opacity-90 transition">
                        Masuk
                    </a>
                </div>
            </div>
            @endguest
        </div>
    </div>
</section>
@endsection