<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\fournisseurs>
 */
class fournisseursFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "npr" => fake()->name(), 
            "adresse" => fake()->address, 
            "email" => fake()->unique()->safeEmail, 
        ];
    }
}
