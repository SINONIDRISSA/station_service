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
        Schema::create('depots_bancaires', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // Relations
            $table->uuid('user_id')->comment('Gérant qui effectue le dépôt');
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->uuid('banque_id');
            $table->foreign('banque_id')->references('id')->on('banques')->cascadeOnDelete();

            // Informations du dépôt
            $table->string('numero_depot')->unique()->comment('Numéro unique du dépôt');
            $table->date('date_depot')->comment('Date du dépôt en banque');
            $table->time('heure_depot')->nullable()->comment('Heure du dépôt');
            $table->decimal('montant_depose', 12, 2)->comment('Montant déposé en banque');

            // Période de recette concernée
            $table->enum('type_periode', ['jour', 'semaine', 'mois'])->comment('Type de période de recette');
            $table->date('periode_debut')->comment('Début de la période de recette');
            $table->date('periode_fin')->comment('Fin de la période de recette');

            // Calculs et écarts
            $table->decimal('recette_calculee', 12, 2)->nullable()->comment('Recette calculée du système');
            $table->decimal('ecart_montant', 12, 2)->nullable()->comment('Écart entre recette et dépôt');
            $table->text('justification_ecart')->nullable()->comment('Justification des écarts éventuels');

            // Justificatifs
            $table->string('fiche_depot_path')->nullable()->comment('Chemin vers la fiche de dépôt PDF/image');
            $table->string('bordereau_remise_path')->nullable()->comment('Chemin vers le bordereau de remise');
            $table->string('recu_banque_path')->nullable()->comment('Chemin vers le reçu de la banque');

            // Validation et suivi
            $table->enum('statut', ['en_preparation', 'depose', 'valide', 'rejete'])->default('en_preparation');
            $table->uuid('valide_par')->nullable()->comment('Utilisateur qui a validé');
            $table->foreign('valide_par')->references('id')->on('users')->nullOnDelete();
            $table->datetime('date_validation')->nullable();

            // Informations bancaires
            $table->string('numero_compte')->nullable()->comment('Numéro de compte de dépôt');
            $table->string('numero_bordereau')->nullable()->comment('Numéro du bordereau de remise');
            $table->text('observations')->nullable();

            $table->enum('actif', ['1', '0'])->default('1');
            $table->timestamps();

            // Index pour optimiser les requêtes
            $table->index(['date_depot', 'statut']);
            $table->index(['user_id', 'date_depot']);
            $table->index(['banque_id', 'date_depot']);
            $table->index(['type_periode', 'periode_debut', 'periode_fin']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('depots_bancaires');
    }
};
