<?php

namespace Database\Seeders;

use App\Models\Schedule;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $schedules = [
            [
                'title' => 'Ibadah Minggu Pagi',
                'day_of_week' => 'Minggu',
                'start_time' => '09:00',
                'end_time' => '11:00',
                'location' => 'Gereja Utama',
                'recurrence' => 'weekly',
            ],
            [
                'title' => 'Ibadah Minggu Sore',
                'day_of_week' => 'Minggu',
                'start_time' => '17:00',
                'end_time' => '19:00',
                'location' => 'Gereja Utama',
                'recurrence' => 'weekly',
            ],
            [
                'title' => 'Ibadah Rabu',
                'day_of_week' => 'Rabu',
                'start_time' => '19:00',
                'end_time' => '21:00',
                'location' => 'Gereja Utama',
                'recurrence' => 'weekly',
            ],
            [
                'title' => 'Youth Service',
                'day_of_week' => 'Rabu',
                'start_time' => '19:30',
                'end_time' => '21:30',
                'location' => 'Ruang Youth',
                'recurrence' => 'weekly',
            ],
        ];

        foreach ($schedules as $schedule) {
            Schedule::create($schedule);
        }
    }
}
