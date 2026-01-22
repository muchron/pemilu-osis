<?php

namespace Database\Factories;

use Hash;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Siswa>
 */
class SiswaFactory extends Factory
{
  
    public static ?string $password;
    public function definition(): array
    {
        $faker = \Faker\Factory::create('id_ID');
        return [
            'nisn' => $faker->unique->numberBetween(100000, 999999),
            'nama' => $faker->name(),
            'password' => static::$password ??= Hash::make('password'),
        ];
    }
}
