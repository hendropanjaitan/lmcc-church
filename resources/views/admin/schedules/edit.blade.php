@extends('layouts.admin')

@section('title', 'Edit Jadwal')
@section('header', 'Edit Jadwal')

@section('content')
<form action="{{ route('admin.schedules.update', $schedule) }}" method="POST" class="max-w-3xl">
    @csrf
    @method('PUT')
    <div class="card-dark rounded-xl p-6 space-y-5">
        <div>
            <label class="block text-xs text-gray-400 mb-1.5">Judul</label>
            <input type="text" name="title" value="{{ old('title', $schedule->title) }}" required
                class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#3d9eff]">
        </div>

        <div>
            <label class="block text-xs text-gray-400 mb-1.5">Deskripsi</label>
            <textarea name="description" rows="3"
                class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#3d9eff]">{{ old('description', $schedule->description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs text-gray-400 mb-1.5">Hari</label>
            <select name="day_of_week"
                class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:outline-none focus:border-[#3d9eff]">
                @foreach(['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $day)
                    <option value="{{ $day }}" {{ old('day_of_week', $schedule->day_of_week) == $day ? 'selected' : '' }}>{{ $day }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs text-gray-400 mb-1.5">Jam Mulai</label>
                <input type="time" name="start_time" value="{{ old('start_time', $schedule->start_time) }}" required
                    class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:outline-none focus:border-[#3d9eff]">
            </div>
            <div>
                <label class="block text-xs text-gray-400 mb-1.5">Jam Selesai</label>
                <input type="time" name="end_time" value="{{ old('end_time', $schedule->end_time) }}" required
                    class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:outline-none focus:border-[#3d9eff]">
            </div>
        </div>

        <div>
            <label class="block text-xs text-gray-400 mb-1.5">Lokasi</label>
            <input type="text" name="location" value="{{ old('location', $schedule->location) }}"
                class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-[#3d9eff]">
        </div>

        <div>
            <label class="block text-xs text-gray-400 mb-1.5">Pengulangan</label>
            <select name="recurrence"
                class="w-full bg-white/5 border border-white/10 rounded-lg px-3 py-2.5 text-sm text-white focus:outline-none focus:border-[#3d9eff]">
                <option value="weekly" {{ old('recurrence', $schedule->recurrence) == 'weekly' ? 'selected' : '' }}>Mingguan</option>
                <option value="monthly" {{ old('recurrence', $schedule->recurrence) == 'monthly' ? 'selected' : '' }}>Bulanan</option>
                <option value="one_time" {{ old('recurrence', $schedule->recurrence) == 'one_time' ? 'selected' : '' }}>Sekali</option>
            </select>
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active', $schedule->is_active) ? 'checked' : '' }}
                class="rounded border-white/20 bg-white/5 text-[#3d9eff] focus:ring-[#3d9eff]">
            <label for="is_active" class="text-sm text-gray-300">Aktif</label>
        </div>
    </div>

    <div class="flex items-center gap-3 mt-4">
        <button type="submit" class="bg-[#3d9eff] hover:bg-[#2d8eef] px-5 py-2.5 rounded-lg text-sm font-semibold text-white">Update</button>
        <a href="{{ route('admin.schedules') }}" class="px-5 py-2.5 rounded-lg text-sm text-gray-400 hover:text-white">Batal</a>
    </div>
</form>
@endsection