<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Support\QuranAcademyData;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        foreach (QuranAcademyData::faqs() as $index => $faq) {
            Faq::query()->updateOrCreate(
                ['soalan' => $faq['soalan']],
                [
                    'jawapan' => $faq['jawapan'],
                    'susunan' => $index + 1,
                    'aktif' => true,
                ]
            );
        }
    }
}
