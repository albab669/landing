<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            SiteSettingSeeder::class,
            ProgramSeeder::class,
            JadualSeeder::class,
            PengajarSeeder::class,
            TestimoniSeeder::class,
            FaqSeeder::class,
        ]);
    }
}
