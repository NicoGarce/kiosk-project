<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user if not exists
        User::firstOrCreate(
            ['email' => 'web-admin@example.com'],
            [
                'name' => 'web-admin',
                'password' => Hash::make('Garce0926@'),
                'is_admin' => true,
            ]
        );
    }
}
