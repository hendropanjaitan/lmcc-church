@extends('layouts.admin')

@section('title', 'Jadwal')
@section('header', 'Jadwal')

@section('content')
<div class="flex items-center justify-end mb-6">
    <a href="{{ route('admin.schedules.create') }}" class="bg-[#3d9eff] hover:bg-[#2d8eef] px-4 py-2 rounded-lg text-sm font-semibold text-white">Tambah Jadwal</a>
</div>

<div class="card-dark rounded-xl overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-gray-500 border-b border-white/10">
                <th class="px-4 py-3 font-medium">Judul</th>
                <th class="px-4 py-3 font-medium">Hari</th>
                <th class="px-4 py-3 font-medium">Waktu</th>
                <th class="px-4 py-3 font-medium">Lokasi</th>
                <th class="px-4 py-3 font-medium">Status</th>
                <th class="px-4 py-3 font-medium text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($schedules as $schedule)
                <tr class="border-b border-white/5 hover:bg-white/5">
                    <td class="px-4 py-3">{{ $schedule->title }}</td>
                    <td class="px-4 py-3 text-gray-400">{{ $schedule->day_of_week }}</td>
                    <td class="px-4 py-3 text-gray-400">{{ $schedule->start_time }} - {{ $schedule->end_time }}</td>
                    <td class="px-4 py-3 text-gray-400">{{ $schedule->location }}</td>
                    <td class="px-4 py-3">
                        @if($schedule->is_active)
                            <span class="text-green-400 text-xs">Aktif</span>
                        @else
                            <span class="text-gray-500 text-xs">Nonaktif</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.schedules.edit', $schedule) }}" class="text-[#3d9eff] hover:text-[#2d8eef] text-xs">Edit</a>
                            <form action="{{ route('admin.schedules.destroy', $schedule) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-300 text-xs">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-gray-500">Tidak ada jadwal</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $schedules->links() }}
</div>
@endsection