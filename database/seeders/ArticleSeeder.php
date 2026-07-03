<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@mylmcc.id')->first();
        $beritaCategoryId = Category::where('slug', 'berita-gereja')->first()->id;
        $artikelCategoryId = Category::where('slug', 'artikel-rohani')->first()->id;

        Article::create([
            'user_id' => $admin->id,
            'category_id' => $beritaCategoryId,
            'title' => 'Selamat Datang di Gereja Kasih Karunia',
            'slug' => 'selamat-datang-di-gereja-kasih-karunia',
            'content' => '<p>Selamat datang di Gereja Kasih Karunia. Kami adalah gereja yang mengasihi dan menguatkan satu sama lain.</p>',
            'excerpt' => 'Selamat datang di Gereja Kasih Karunia.',
            'type' => 'article',
            'is_published' => true,
            'published_at' => now(),
        ]);

        Article::create([
            'user_id' => $admin->id,
            'category_id' => $artikelCategoryId,
            'title' => 'Khotbah Minggu: Kasih yang Mengubah',
            'slug' => 'khotbah-minggu-kasih-yang-mengubah',
            'content' => '<p>Kasih adalah kekuatan yang mengubah hidup kita. Melalui kasih, kita dapat mengatasi segala rintangan dan menjadi berkat bagi sesama.</p>',
            'excerpt' => 'Khotbah minggu tentang kasih yang mengubah.',
            'type' => 'sermon',
            'is_published' => true,
            'published_at' => now(),
        ]);

        Article::create([
            'user_id' => $admin->id,
            'category_id' => $artikelCategoryId,
            'title' => 'Renungan Hari Ini: Iman yang Teguh',
            'slug' => 'renungan-hari-ini-iman-yang-teguh',
            'content' => '<p>Iman yang teguh adalah fondasi kehidupan rohani kita. Ketika badai datang, iman menjadi jangkar yang menahan kita.</p>',
            'excerpt' => 'Renungan tentang iman yang teguh.',
            'type' => 'devotional',
            'is_published' => true,
            'published_at' => now(),
        ]);
    }
}
