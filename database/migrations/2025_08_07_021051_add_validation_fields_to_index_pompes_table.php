<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('index_pompes', function (Blueprint $table) {
            // Vérifier d'abord si les colonnes existent déjà
            if (!Schema::hasColumn('index_pompes', 'heure_validation')) {
                $table->timestamp('heure_validation')->nullable()->comment('Heure exacte de validation du service');
            }
            if (!Schema::hasColumn('index_pompes', 'validateur_id')) {
                $table->uuid('validateur_id')->nullable()->comment('ID de l\'utilisateur qui a validé');
            }

            // Champs pour le contrôle de qualité
            if (!Schema::hasColumn('index_pompes', 'prix_unitaire_reel')) {
                $table->decimal('prix_unitaire_reel', 8, 3)->nullable()->comment('Prix unitaire réel au moment de la validation');
            }
            if (!Schema::hasColumn('index_pompes', 'controle_effectue')) {
                $table->boolean('controle_effectue')->default(false)->comment('Indique si un contrôle a été effectué');
            }
            if (!Schema::hasColumn('index_pompes', 'anomalies_detectees')) {
                $table->text('anomalies_detectees')->nullable()->comment('Anomalies détectées lors du contrôle');
            }

            // Champs pour les écarts et ajustements
            if (!Schema::hasColumn('index_pompes', 'ecart_autorise')) {
                $table->decimal('ecart_autorise', 10, 2)->default(0)->comment('Écart autorisé pour cette pompe');
            }
            if (!Schema::hasColumn('index_pompes', 'justification_ecart')) {
                $table->text('justification_ecart')->nullable()->comment('Justification de l\'écart si hors tolérance');
            }
            if (!Schema::hasColumn('index_pompes', 'ecart_valide')) {
                $table->boolean('ecart_valide')->default(false)->comment('Écart validé par un responsable');
            }

            // Statut de validation
            if (!Schema::hasColumn('index_pompes', 'statut_validation')) {
                $table->enum('statut_validation', ['en_attente', 'valide', 'rejete', 'en_revision'])->default('en_attente')->comment('Statut de la validation');
            }
            if (!Schema::hasColumn('index_pompes', 'date_cloture_definitive')) {
                $table->timestamp('date_cloture_definitive')->nullable()->comment('Date de clôture définitive du service');
            }
        });

        // Ajouter les index après
        Schema::table('index_pompes', function (Blueprint $table) {
            try {
                $table->index(['statut_validation', 'date_service'], 'idx_statut_validation_date');
            } catch (\Exception $e) {
                // Index existe déjà
            }
            try {
                $table->index(['validateur_id'], 'idx_validateur_id');
            } catch (\Exception $e) {
                // Index existe déjà
            }
            try {
                $table->index(['heure_validation'], 'idx_heure_validation');
            } catch (\Exception $e) {
                // Index existe déjà
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('index_pompes', function (Blueprint $table) {
            // Supprimer les index avec leurs noms
            try {
                $table->dropIndex('idx_statut_validation_date');
            } catch (\Exception $e) {}
            try {
                $table->dropIndex('idx_validateur_id');
            } catch (\Exception $e) {}
            try {
                $table->dropIndex('idx_heure_validation');
            } catch (\Exception $e) {}
        });

        Schema::table('index_pompes', function (Blueprint $table) {
            // Supprimer les colonnes qui ont été ajoutées
            $columnsToCheck = [
                'heure_validation',
                'validateur_id',
                'prix_unitaire_reel',
                'controle_effectue',
                'anomalies_detectees',
                'ecart_autorise',
                'justification_ecart',
                'ecart_valide',
                'statut_validation',
                'date_cloture_definitive'
            ];

            foreach ($columnsToCheck as $column) {
                if (Schema::hasColumn('index_pompes', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
