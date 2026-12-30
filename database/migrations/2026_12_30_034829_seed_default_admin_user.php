<?php

use App\Models\User;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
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

    public function down(): void
    {
        User::query()->where('email', 'admin@alhidayahquran.my')->delete();
    }
};
