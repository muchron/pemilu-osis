<?php

namespace Database\Factories;

use Hash;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Admin>
 */
class AdminFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public static ?string $password;
    public function definition(): array
    {
        $factory = \Faker\Factory::create('id_ID');
        return [
            'username' => $factory->userName(),
            'password' => static::$password ??= Hash::make('password'),
        ];
    }
}
