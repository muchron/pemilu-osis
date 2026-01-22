<?php

namespace Database\Factories;

use App\Models\Kandidat;
use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pemilihan>
 */
class PemilihanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        return [
            'id_kandidat' => Kandidat::inRandomOrder()->first()->id_kandidat ?? Kandidat::factory(),
            'nisn' => Siswa::inRandomOrder()->first()->nisn ?? Siswa::factory(),
        ];
    }
}
