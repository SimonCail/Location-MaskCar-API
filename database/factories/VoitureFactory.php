<?php

namespace Database\Factories;

use App\Models\Agence;
use App\Models\Categorie;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Voiture>
 */
class VoitureFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $etats = ['disponible', 'réservée', 'louée', 'en_reparation', 'en_maintenance'];

        return [
            'immatriculation' => strtoupper(fake()->bothify('??-###-??')),
            'marque' => fake()->randomElement(['Peugeot', 'Renault', 'Citroën', 'Volkswagen', 'Toyota' , 'Honda' , 'Ford', 'Nissan', 'BMW', 'Mercedes' , 'Audi']),
            'modele' => fake()->word(),
            'kilometrage' => fake()->numberBetween(0, 200000),
            'etat' => fake()->randomElement($etats),
            'image' => fake()->imageUrl(640, 480, 'cars', true),
            'prix_jour' => fake()->randomFloat(2, 20, 200),
            'agence_id' => Agence::factory(),
            'categorie_id' => Categorie::factory(),
        ];
    }
}
