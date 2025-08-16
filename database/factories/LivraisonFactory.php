<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Livraison>
 */
class LivraisonFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $numero = $this->faker->unique()->numberBetween(100, 9999);

        return [
            'user_id' => User::first()->id ?? User::factory(),
            'bonDeLivraison' => 'BL-' . now()->year . '-' . str_pad($numero, 3, '0', STR_PAD_LEFT),
            'bonDeReception' => 'BR-' . now()->year . '-' . str_pad($numero, 3, '0', STR_PAD_LEFT),
            'numeroCommande' => 'CMD-' . now()->year . '-' . str_pad($numero, 3, '0', STR_PAD_LEFT),
        ];
    }
}
