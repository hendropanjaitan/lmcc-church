<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            // Article
            ['name' => 'Pengumuman', 'slug' => 'pengumuman', 'type' => 'article'],
            ['name' => 'Berita Gereja', 'slug' => 'berita-gereja', 'type' => 'article'],
            ['name' => 'Artikel Rohani', 'slug' => 'artikel-rohani', 'type' => 'article'],
            // Gallery
            ['name' => 'Kegiatan Gereja', 'slug' => 'kegiatan-gereja', 'type' => 'gallery'],
            ['name' => 'Youth', 'slug' => 'youth', 'type' => 'gallery'],
            ['name' => 'Worship', 'slug' => 'worship', 'type' => 'gallery'],
            // Schedule
            ['name' => 'Ibadah Minggu', 'slug' => 'ibadah-minggu', 'type' => 'schedule'],
            ['name' => 'Ibadah Rabu', 'slug' => 'ibadah-rabu', 'type' => 'schedule'],
            ['name' => 'Youth Service', 'slug' => 'youth-service', 'type' => 'schedule'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
