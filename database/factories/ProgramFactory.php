<?php

namespace Database\Factories;

use App\Models\Program;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Program>
 */
class ProgramFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nama = 'Program '.fake()->words(3, true);

        return [
            'slug' => Str::slug($nama).'-'.fake()->unique()->numberBetween(1, 999),
            'nama' => $nama,
            'kategori' => fake()->randomElement(['Kanak-Kanak', 'Remaja', 'Dewasa', 'Talaqqi & Tahfiz']),
            'tahap' => 'Semua Tahap',
            'mod' => ['Bersemuka', 'Online'],
            'yuran' => fake()->randomElement([95, 110, 130, 140, 180]),
            'kekerapan' => '2x Seminggu',
            'tempoh' => '60 Minit / Sesi',
            'ikon' => 'bi-book-half',
            'ringkasan' => fake()->sentence(12),
            'sorotan' => [
                'Kumpulan kecil maksimum 6 pelajar',
                'Bimbingan guru bertauliah',
            ],
            'popular' => false,
            'aktif' => true,
        ];
    }
}
