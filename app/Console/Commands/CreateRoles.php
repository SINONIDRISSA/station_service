<?php

namespace App\Console\Commands;

use App\Models\Role;
use Illuminate\Console\Command;

class CreateRoles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'roles:create';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Créer tous les rôles du système de gestion de station';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $roles = [
            [
                'name' => 'administrateur',
                'actif' => 'actif',
                'description' => 'Plein accès - Configuration du système, gestion des utilisateurs et suivi des performances'
            ],
            [
                'name' => 'superadmin',
                'actif' => 'actif',
                'description' => 'Super Administrateur - Accès complet au système'
            ],
            [
                'name' => 'gerant',
                'actif' => 'actif',
                'description' => 'Module ventes/stocks/caisse - Gestion des ventes, saisie des relevés de stock et clôture de caisse'
            ],
            [
                'name' => 'comptable',
                'actif' => 'actif',
                'description' => 'Module financier - Vérification des transactions, audit et exportation des données comptables'
            ],
            [
                'name' => 'partenaire',
                'actif' => 'actif',
                'description' => 'Lecture seule - Consultation des indicateurs de performance et des activités de la station'
            ]
        ];

        $this->info('Création des rôles du système...');

        foreach ($roles as $roleData) {
            $role = Role::where('name', $roleData['name'])->first();

            if ($role) {
                $this->info("Rôle '{$roleData['name']}' existe déjà.");
                continue;
            }

            Role::create($roleData);
            $this->info("✅ Rôle '{$roleData['name']}' créé avec succès.");
        }

        $this->info("\n🎉 Tous les rôles ont été créés avec succès !");

        // Afficher la liste des rôles
        $this->info("\n📋 Liste des rôles disponibles :");
        $allRoles = Role::all();
        foreach ($allRoles as $role) {
            $this->line("• {$role->name} - {$role->description}");
        }
    }
}
