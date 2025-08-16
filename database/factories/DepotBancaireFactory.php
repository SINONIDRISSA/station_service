<?php

namespace Database\Factories;

use App\Models\DepotBancaire;
use App\Models\User;
use App\Models\Banque;
use Illuminate\Database\Eloquent\Factories\Factory;

class DepotBancaireFactory extends Factory
{
    protected $model = DepotBancaire::class;

    public function definition(): array
    {
        $dateDepot = $this->faker->dateTimeBetween('-30 days', 'now');
        $typePeriode = $this->faker->randomElement(['jour', 'semaine', 'mois']);

        // Calculer les dates de période selon le type
        $periodeDebut = match($typePeriode) {
            'jour' => $dateDepot->format('Y-m-d'),
            'semaine' => date('Y-m-d', strtotime('monday this week', $dateDepot->getTimestamp())),
            'mois' => date('Y-m-01', $dateDepot->getTimestamp()),
        };

        $periodeFin = match($typePeriode) {
            'jour' => $dateDepot->format('Y-m-d'),
            'semaine' => date('Y-m-d', strtotime('sunday this week', $dateDepot->getTimestamp())),
            'mois' => date('Y-m-t', $dateDepot->getTimestamp()),
        };

        $recetteCalculee = $this->faker->numberBetween(150000, 800000);
        $ecartPourcentage = $this->faker->randomFloat(2, -5, 5); // Écart de -5% à +5%
        $montantDepose = $recetteCalculee + ($recetteCalculee * $ecartPourcentage / 100);
        $ecartMontant = $montantDepose - $recetteCalculee;

        return [
            'user_id' => User::where('type_utilisateur', 'gerant')->inRandomOrder()->first()?->id,
            'banque_id' => Banque::inRandomOrder()->first()?->id,
            'numero_depot' => 'DEP' . $dateDepot->format('Ymd') . str_pad($this->faker->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'date_depot' => $dateDepot->format('Y-m-d'),
            'heure_depot' => $this->faker->time('H:i'),
            'montant_depose' => $montantDepose,
            'type_periode' => $typePeriode,
            'periode_debut' => $periodeDebut,
            'periode_fin' => $periodeFin,
            'recette_calculee' => $recetteCalculee,
            'ecart_montant' => $ecartMontant,
            'justification_ecart' => abs($ecartMontant) > 1000 ? $this->faker->sentence() : null,
            'statut' => $this->faker->randomElement(['en_preparation', 'depose', 'valide', 'rejete']),
            'numero_compte' => $this->faker->numerify('##########'),
            'numero_bordereau' => $this->faker->numerify('BOR-########'),
            'observations' => $this->faker->optional(0.3)->sentence(),
            'actif' => true,
        ];
    }

    public function enPreparation(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => 'en_preparation',
            'valide_par' => null,
            'date_validation' => null,
        ]);
    }

    public function depose(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => 'depose',
            'valide_par' => null,
            'date_validation' => null,
        ]);
    }

    public function valide(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => 'valide',
            'valide_par' => User::where('type_utilisateur', 'admin')->inRandomOrder()->first()?->id,
            'date_validation' => $this->faker->dateTimeBetween($attributes['date_depot'], 'now'),
        ]);
    }

    public function rejete(): static
    {
        return $this->state(fn (array $attributes) => [
            'statut' => 'rejete',
            'valide_par' => User::where('type_utilisateur', 'admin')->inRandomOrder()->first()?->id,
            'date_validation' => $this->faker->dateTimeBetween($attributes['date_depot'], 'now'),
            'observations' => 'Motif de rejet: ' . $this->faker->sentence(),
        ]);
    }

    public function journalier(): static
    {
        return $this->state(function (array $attributes) {
            $dateDepot = $attributes['date_depot'];
            return [
                'type_periode' => 'jour',
                'periode_debut' => $dateDepot,
                'periode_fin' => $dateDepot,
            ];
        });
    }

    public function hebdomadaire(): static
    {
        return $this->state(function (array $attributes) {
            $dateDepot = $attributes['date_depot'];
            $timestamp = strtotime($dateDepot);
            return [
                'type_periode' => 'semaine',
                'periode_debut' => date('Y-m-d', strtotime('monday this week', $timestamp)),
                'periode_fin' => date('Y-m-d', strtotime('sunday this week', $timestamp)),
            ];
        });
    }

    public function mensuel(): static
    {
        return $this->state(function (array $attributes) {
            $dateDepot = $attributes['date_depot'];
            $timestamp = strtotime($dateDepot);
            return [
                'type_periode' => 'mois',
                'periode_debut' => date('Y-m-01', $timestamp),
                'periode_fin' => date('Y-m-t', $timestamp),
            ];
        });
    }
}
