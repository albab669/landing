<?php

namespace Database\Factories;

use App\Models\Jadual;
use App\Models\Program;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Jadual>
 */
class JadualFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'program_id' => Program::factory(),
            'hari' => fake()->randomElement(['Isnin', 'Selasa', 'Rabu', 'Khamis', 'Sabtu', 'Ahad']),
            'sesi' => fake()->randomElement(['Pagi', 'Petang', 'Malam']),
            'masa' => '8:30 MLM - 9:30 MLM',
            'nama_kelas' => 'Kelas '.fake()->words(3, true),
            'pengajar' => 'Ustaz '.fake()->firstName(),
            'mod' => fake()->randomElement(['Bersemuka', 'Online']),
            'kekosongan' => fake()->numberBetween(0, 6),
            'aktif' => true,
        ];
    }
}
