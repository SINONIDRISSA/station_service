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
        Schema::create('rapport_journaliers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('numero_rapport')->unique(); // RJ-2024-0001
            $table->date('date_rapport');
            $table->uuid('caisse_id');

            // Soldes
            $table->decimal('solde_ouverture', 15, 2); // Solde en début de journée
            $table->decimal('solde_fermeture', 15, 2); // Solde en fin de journée
            $table->decimal('solde_theorique', 15, 2); // Solde calculé
            $table->decimal('ecart', 15, 2)->default(0); // Différence entre théorique et réel

            // Recettes par catégorie
            $table->decimal('total_ventes_carburant', 15, 2)->default(0);
            $table->decimal('total_ventes_boutique', 15, 2)->default(0);
            $table->decimal('total_autres_recettes', 15, 2)->default(0);
            $table->decimal('total_recettes', 15, 2)->default(0);

            // Sorties par catégorie
            $table->decimal('total_depenses', 15, 2)->default(0);
            $table->decimal('total_transferts_banque', 15, 2)->default(0);
            $table->decimal('total_autres_sorties', 15, 2)->default(0);
            $table->decimal('total_sorties', 15, 2)->default(0);

            // Détail des modes de paiement
            $table->json('detail_modes_paiement')->nullable(); // {especes: 500000, carte: 150000, etc.}

            // Comptage physique
            $table->decimal('comptage_billets', 15, 2)->nullable();
            $table->decimal('comptage_pieces', 15, 2)->nullable();
            $table->decimal('comptage_total', 15, 2)->nullable();
            $table->json('detail_comptage')->nullable(); // Détail par coupure

            // Justifications et notes
            $table->text('justification_ecart')->nullable();
            $table->text('observations')->nullable();
            $table->text('incidents_signales')->nullable();

            // Validation et contrôle
            $table->uuid('etabli_par'); // Caissier qui a établi le rapport
            $table->uuid('verifie_par')->nullable(); // Manager qui a vérifié
            $table->uuid('approuve_par')->nullable(); // Responsable qui a approuvé

            $table->timestamp('date_etablissement');
            $table->timestamp('date_verification')->nullable();
            $table->timestamp('date_approbation')->nullable();

            $table->enum('statut', [
                'brouillon',
                'etabli',
                'verifie',
                'approuve',
                'rejete'
            ])->default('brouillon');

            $table->string('rapport_path')->nullable(); // PDF généré
            $table->uuid('user_creator_id')->nullable();
            $table->timestamps();

            $table->foreign('caisse_id')->references('id')->on('caisses')->onDelete('cascade');
            $table->foreign('etabli_par')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('verifie_par')->references('id')->on('users')->onDelete('set null');
            $table->foreign('approuve_par')->references('id')->on('users')->onDelete('set null');
            $table->foreign('user_creator_id')->references('id')->on('users')->onDelete('set null');

            $table->unique(['date_rapport', 'caisse_id']); // Un seul rapport par jour et par caisse
            $table->index(['date_rapport', 'statut']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rapport_journaliers');
    }
};
