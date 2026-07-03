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
        User::updateOrCreate([
            'username' => 'admin',
        ], [
            'full_name' => 'System Administrator',
            'password' => Hash::make('admin123'),
            'role' => 'Admin',
            'contact_number' => '09123456789',
            'is_active' => true,
        ]);

        User::updateOrCreate([
            'username' => 'worker',
        ], [
            'full_name' => 'Farm Worker',
            'password' => Hash::make('worker123'),
            'role' => 'Farm Worker',
            'contact_number' => '09987654321',
            'is_active' => true,
        ]);
    }
}
