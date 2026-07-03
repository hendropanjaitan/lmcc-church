<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // General
            ['key' => 'site_name', 'value' => 'Gereja Kasih Karunia', 'group' => 'general'],
            ['key' => 'site_tagline', 'value' => 'House of Mutual Encouragement', 'group' => 'general'],
            ['key' => 'site_description', 'value' => 'Gereja yang mengasihi dan menguatkan satu sama lain', 'group' => 'general'],
            ['key' => 'site_email', 'value' => 'info@mylmcc.id', 'group' => 'general'],
            ['key' => 'site_phone', 'value' => '0889-9595-7999', 'group' => 'general'],
            ['key' => 'site_address', 'value' => 'Jakarta, Indonesia', 'group' => 'general'],
            ['key' => 'site_whatsapp', 'value' => '088995957999', 'group' => 'general'],
            // Social
            ['key' => 'instagram', 'value' => 'mylmcc', 'group' => 'social'],
            ['key' => 'tiktok', 'value' => 'mylmcc', 'group' => 'social'],
            ['key' => 'youtube', 'value' => 'mylmcc', 'group' => 'social'],
            ['key' => 'website', 'value' => 'mylmcc.id', 'group' => 'social'],
            // Appearance
            ['key' => 'primary_color', 'value' => '#3d9eff', 'group' => 'appearance'],
            ['key' => 'secondary_color', 'value' => '#b4a0ff', 'group' => 'appearance'],
            ['key' => 'accent_color', 'value' => '#ff4757', 'group' => 'appearance'],
            ['key' => 'dark_mode', 'value' => 'true', 'group' => 'appearance'],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}
