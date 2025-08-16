<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Fournisseur>
 */
class FournisseurFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $type = $this->faker->randomElement(['physique', 'morale']);

        // Noms de famille burkinabè courants
        $nomsBurkinabe = [
            'Ouedraogo', 'Kaboré', 'Sawadogo', 'Compaoré', 'Zongo', 'Ilboudo',
            'Ouattara', 'Traoré', 'Sana', 'Tapsoba', 'Nikièma', 'Bayili'
        ];

        // Prénoms burkinabè courants
        $prenomsBurkinabe = [
            'Moussa', 'Fatimata', 'Ibrahim', 'Aminata', 'Issouf', 'Mariam',
            'Abdoulaye', 'Aïcha', 'Boureima', 'Salamata', 'Ousmane', 'Rasmata'
        ];

        // Villes et secteurs du Burkina Faso
        $adressesBurkinabe = [
            'Secteur 15, Avenue de l\'Indépendance, Ouagadougou, Burkina Faso',
            'Secteur 22, Rue de la Révolution, Ouagadougou, Burkina Faso',
            'Zone du Bois, Avenue Kwamé Nkrumah, Bobo-Dioulasso, Burkina Faso',
            'Secteur 7, Route de Kaya, Ouagadougou, Burkina Faso',
            'Centre-ville, Avenue Nelson Mandela, Koudougou, Burkina Faso',
            'Secteur 30, Route de Po, Ouagadougou, Burkina Faso',
            'Zone Industrielle de Kossodo, Ouagadougou, Burkina Faso',
            'Secteur 12, Avenue du Président Sankara, Ouagadougou, Burkina Faso'
        ];

        // Noms d'entreprises réalistes pour le secteur pétrolier burkinabè
        $entreprisesBurkinabe = [
            'BURKINA PETROLE', 'FASO CARBURANTS', 'SAHEL DISTRIBUTION',
            'OUEST AFRIQUE ENERGIE', 'BURKINA GAZ', 'FASO LUBRIFIANTS',
            'CARBURANTS DU FASO', 'PETROLE BURKINA', 'ENERGIE SAHEL'
        ];

        $typesEntreprises = ['SARL', 'SA', 'SAS', 'EURL'];

        return [
            'user_id' => User::first()->id ?? User::factory(),
            'nom' => $type === 'physique' ? $this->faker->randomElement($nomsBurkinabe) : null,
            'prenom' => $type === 'physique' ? $this->faker->randomElement($prenomsBurkinabe) : null,
            'raisonsociale' => $type === 'morale' ?
                $this->faker->randomElement($entreprisesBurkinabe) . ' ' . $this->faker->randomElement($typesEntreprises) : null,
            'type' => $type,
            'adresse' => $this->faker->randomElement($adressesBurkinabe),
            'telephone' => '+226 ' . $this->faker->numerify('## ## ## ##'),
            'image' => null,
            'actif' => $this->faker->randomElement(['actif', 'actif', 'actif', 'actif', 'inactif']), // 80% actifs
        ];
    }

    /**
     * État pour créer un fournisseur personne physique
     */
    public function physique(): static
    {
        $nomsBurkinabe = ['Ouedraogo', 'Kaboré', 'Sawadogo', 'Compaoré', 'Zongo', 'Ilboudo'];
        $prenomsBurkinabe = ['Moussa', 'Fatimata', 'Ibrahim', 'Aminata', 'Issouf', 'Mariam'];

        return $this->state(fn (array $attributes) => [
            'type' => 'physique',
            'nom' => $this->faker->randomElement($nomsBurkinabe),
            'prenom' => $this->faker->randomElement($prenomsBurkinabe),
            'raisonsociale' => null,
        ]);
    }

    /**
     * État pour créer un fournisseur personne morale
     */
    public function morale(): static
    {
        $entreprisesBurkinabe = ['BURKINA PETROLE', 'FASO CARBURANTS', 'SAHEL DISTRIBUTION'];
        $typesEntreprises = ['SARL', 'SA', 'SAS'];

        return $this->state(fn (array $attributes) => [
            'type' => 'morale',
            'nom' => null,
            'prenom' => null,
            'raisonsociale' => $this->faker->randomElement($entreprisesBurkinabe) . ' ' . $this->faker->randomElement($typesEntreprises),
        ]);
    }

    /**
     * État pour créer un fournisseur actif
     */
    public function actif(): static
    {
        return $this->state(fn (array $attributes) => [
            'actif' => 'actif',
        ]);
    }

    /**
     * État pour créer un fournisseur inactif
     */
    public function inactif(): static
    {
        return $this->state(fn (array $attributes) => [
            'actif' => 'inactif',
        ]);
    }
}
