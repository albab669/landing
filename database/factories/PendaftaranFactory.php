<?php

namespace Database\Factories;

use App\Models\Pendaftaran;
use App\Models\Program;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Pendaftaran>
 */
class PendaftaranFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'no_rujukan' => 'AQH-'.now()->format('Y').'-'.Str::upper(Str::random(5)),
            'program_id' => Program::factory(),
            'nama_penuh' => fake()->name(),
            'no_telefon' => '01'.fake()->numerify('#-#######'),
            'emel' => fake()->safeEmail(),
            'kategori_umur' => 'Dewasa (18+ Tahun)',
            'mod_pengajian' => fake()->randomElement(['Bersemuka', 'Online']),
            'tahap_bacaan' => 'Asas / Iqra\'',
            'yuran_bulanan' => 130,
            'catatan' => null,
            'status' => 'baharu',
        ];
    }
}
