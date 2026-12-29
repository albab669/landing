<?php

namespace Database\Seeders;

use App\Models\Jadual;
use App\Models\Program;
use App\Support\QuranAcademyData;
use Illuminate\Database\Seeder;

class JadualSeeder extends Seeder
{
    public function run(): void
    {
        $programs = Program::query()->pluck('id', 'slug');

        $slugMap = [
            'Asas Iqra\' & Al-Quran Kanak-Kanak (Kumpulan A)' => 'asas-iqra-kanak-kanak',
            'Kelas Mengaji Dewasa Dari Asas (Muslimin)' => 'mengaji-dewasa-asas',
            'Program Tahsin & Tajwid Remaja' => 'tahsin-tajwid-remaja',
            'Asas Iqra\' & Al-Quran Kanak-Kanak (Kumpulan B)' => 'asas-iqra-kanak-kanak',
            'Kelas Mengaji Dewasa Dari Asas (Muslimat)' => 'mengaji-dewasa-asas',
            'Talaqqi & Musyafahah Bersanad (30 Juzuk)' => 'talaqqi-musyafahah-bersanad',
            'Kelas Tahfiz Hujung Minggu' => 'tahfiz-hujung-minggu',
            'Kelas Mengaji Dewasa Hujung Minggu' => 'mengaji-dewasa-asas',
            'Kelas Tahfiz & Murajaah Hujung Minggu' => 'tahfiz-hujung-minggu',
        ];

        foreach (QuranAcademyData::jadual() as $slot) {
            $slug = $slugMap[$slot['program']] ?? null;

            Jadual::query()->updateOrCreate(
                [
                    'hari' => $slot['hari'],
                    'masa' => $slot['masa'],
                    'nama_kelas' => $slot['program'],
                ],
                [
                    'program_id' => $slug !== null ? ($programs[$slug] ?? null) : null,
                    'sesi' => $slot['sesi'],
                    'pengajar' => $slot['pengajar'],
                    'mod' => $slot['mod'],
                    'kekosongan' => $slot['kekosongan'],
                    'aktif' => true,
                ]
            );
        }
    }
}
