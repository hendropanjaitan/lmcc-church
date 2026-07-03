<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            ['name' => 'Multimedia', 'icon' => 'film'],
            ['name' => 'Musik', 'icon' => 'music'],
            ['name' => 'Kamera', 'icon' => 'camera'],
            ['name' => 'Sound & Lighting', 'icon' => 'volume-up'],
            ['name' => 'Worship Team', 'icon' => 'microphone'],
            ['name' => 'Children Ministry', 'icon' => 'child'],
            ['name' => 'Youth Ministry', 'icon' => 'users'],
            ['name' => 'Media & Social Media', 'icon' => 'globe'],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }
    }
}
