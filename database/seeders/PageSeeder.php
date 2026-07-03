<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        Page::create([
            'title' => 'Tentang Kami',
            'slug' => 'tentang-kami',
            'content' => '<h2>Gereja Kasih Karunia</h2><p>House of Mutual Encouragement -gereja yang mengasihi dan menguatkan satu sama lain.</p><h3>Visi</h3><p>Menjadi gereja yang mengasihi dan menguatkan setiap jiwa.</p><h3>Misi</h3><p>1. Mengabarkan Injil dengan penuh kasih<br>2. Membangun komunitas yang saling menguatkan<br>3. Mengembangkan pelayanan yang relevan</p>',
            'is_published' => true,
            'sort_order' => 1,
        ]);

        Page::create([
            'title' => 'Jadwal & Lokasi',
            'slug' => 'jadwal-lokasi',
            'content' => '<h2>Jadwal Ibadah</h2><p>Minggu: 09:00 &amp; 17:00 WIB</p><p>Rabu: 19:00 WIB</p><h2>Lokasi</h2><p>Jakarta, Indonesia</p>',
            'is_published' => true,
            'sort_order' => 2,
        ]);
    }
}
