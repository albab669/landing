<?php

namespace Database\Seeders;

use App\Models\Program;
use App\Support\QuranAcademyData;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    public function run(): void
    {
        foreach (QuranAcademyData::programs() as $data) {
            Program::query()->updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'nama' => $data['nama'],
                    'kategori' => $data['kategori'],
                    'tahap' => $data['tahap'],
                    'mod' => $data['mod'],
                    'yuran' => $data['yuran'],
                    'kekerapan' => $data['kekerapan'],
                    'tempoh' => $data['tempoh'],
                    'ikon' => $data['ikon'],
                    'ringkasan' => $data['ringkasan'],
                    'sorotan' => $data['sorotan'],
                    'popular' => $data['popular'],
                    'aktif' => true,
                ]
            );
        }
    }
}
