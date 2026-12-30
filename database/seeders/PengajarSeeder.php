<?php

namespace Database\Seeders;

use App\Models\Pengajar;
use App\Support\QuranAcademyData;
use Illuminate\Database\Seeder;

class PengajarSeeder extends Seeder
{
    public function run(): void
    {
        foreach (QuranAcademyData::pengajar() as $index => $guru) {
            Pengajar::query()->updateOrCreate(
                ['nama' => $guru['nama']],
                [
                    'jawatan' => $guru['jawatan'],
                    'kelayakan' => $guru['kelayakan'],
                    'pengalaman' => $guru['pengalaman'],
                    'kepakaran' => $guru['kepakaran'],
                    'inisial' => $guru['inisial'],
                    'susunan' => $index + 1,
                    'aktif' => true,
                ]
            );
        }
    }
}
