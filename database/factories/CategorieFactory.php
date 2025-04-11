<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Categorie>
 */
class CategorieFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type_categorie' => $this->faker->randomElement([
                'citadine', 'berline', 'suv', 'monospace', 'utilitaire',
                'coupé', 'cabriolet', 'break', 'pick-up'
            ]),
            'description' => $this->faker->sentence(10),
        ];
    }
}
