<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@alhidayahquran.my'],
            [
                'name' => 'Pentadbir Al-Hidayah',
                'password' => 'password123',
                'email_verified_at' => now(),
            ]
        );
    }
}
