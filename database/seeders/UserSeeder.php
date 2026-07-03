<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin LMCC',
            'email' => 'admin@mylmcc.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Pelayan Multimedia',
            'email' => 'multimedia@mylmcc.id',
            'password' => Hash::make('password'),
            'role' => 'pelayan',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Pelayan Musik',
            'email' => 'musik@mylmcc.id',
            'password' => Hash::make('password'),
            'role' => 'pelayan',
            'email_verified_at' => now(),
        ]);

        User::create([
            'name' => 'Jemaat Contoh',
            'email' => 'jemaat@mylmcc.id',
            'password' => Hash::make('password'),
            'role' => 'jemaat',
            'email_verified_at' => now(),
        ]);
    }
}
