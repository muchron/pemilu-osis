<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Kandidat>
 */
class KandidatFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $factory = \Faker\Factory::create('id_ID');
        return [
            'nama' => $factory->name(),
            'foto' => 'kandidat'.$factory->numberBetween(1, 5).'.jpg',
        ];
    }
}
