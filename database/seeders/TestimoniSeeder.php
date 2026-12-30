<?php

namespace Database\Seeders;

use App\Models\Testimoni;
use App\Support\QuranAcademyData;
use Illuminate\Database\Seeder;

class TestimoniSeeder extends Seeder
{
    public function run(): void
    {
        foreach (QuranAcademyData::testimoni() as $item) {
            Testimoni::query()->updateOrCreate(
                ['nama' => $item['nama']],
                [
                    'peranan' => $item['peranan'],
                    'ulasan' => $item['ulasan'],
                    'program' => $item['program'],
                    'bintang' => 5,
                    'aktif' => true,
                ]
            );
        }
    }
}
