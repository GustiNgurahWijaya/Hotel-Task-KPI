<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'name' => 'Wirahadi Wijaya',
            'email' => 'admin@aryavillasubud.com',
            'password' => Hash::make('password123'),
            'department' => 'IT',
            'role' => 'superadmin',
        ]);

        User::create([
            'name' => 'Tomi Setiawan',
            'email' => 'tomi@aryavillasubud.com',
            'password' => Hash::make('password123'),
            'department' => 'HK',
            'role' => 'manager',
        ]);
    }
}
