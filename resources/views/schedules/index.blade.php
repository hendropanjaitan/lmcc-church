@extends('layouts.app')

@section('content')
<section class="py-16">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold text-center mb-12 gradient-text">Jadwal Ibadah</h1>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach($schedules as $day => $daySchedules)
            <div class="card-dark rounded-xl p-6">
                <h2 class="text-xl font-semibold text-blue-400 mb-4">{{ $day }}</h2>
                <div class="space-y-4">
                    @foreach($daySchedules as $schedule)
                    <div class="border-l-2 border-purple-500 pl-4">
                        <p class="text-gray-400 text-sm">{{ $schedule->time }}</p>
                        <p class="text-white font-medium">{{ $schedule->title }}</p>
                        @if($schedule->location)
                        <p class="text-gray-500 text-sm">{{ $schedule->location }}</p>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection