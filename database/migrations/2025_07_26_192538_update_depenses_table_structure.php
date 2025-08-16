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
        // Ajouter des colonnes pour une gestion complète des dépenses
        Schema::table('depenses', function (Blueprint $table) {
            if (!Schema::hasColumn('depenses', 'numero_depense')) {
                $table->string('numero_depense')->unique()->after('id');
            }

            if (!Schema::hasColumn('depenses', 'categorie_depense')) {
                $table->enum('categorie_depense', [
                    'entretien_station',
                    'entretien_pompes',
                    'entretien_cuves',
                    'fournitures_bureau',
                    'electricite',
                    'eau',
                    'telephonie',
                    'internet',
                    'assurance',
                    'taxes_impots',
                    'salaires',
                    'charges_sociales',
                    'transport',
                    'carburant_vehicules',
                    'equipements',
                    'securite',
                    'nettoyage',
                    'marketing',
                    'formation',
                    'conseil_juridique',
                    'autres'
                ])->after('libelle');
            }

            if (!Schema::hasColumn('depenses', 'sous_categorie')) {
                $table->string('sous_categorie')->nullable()->after('categorie_depense');
            }

            if (!Schema::hasColumn('depenses', 'date_depense')) {
                $table->date('date_depense')->after('sous_categorie');
            }

            if (!Schema::hasColumn('depenses', 'montant_ht')) {
                $table->decimal('montant_ht', 12, 2)->after('date_depense');
            }

            if (!Schema::hasColumn('depenses', 'montant_tva')) {
                $table->decimal('montant_tva', 12, 2)->default(0)->after('montant_ht');
            }

            if (!Schema::hasColumn('depenses', 'montant_ttc')) {
                $table->decimal('montant_ttc', 12, 2)->after('montant_tva');
            }

            if (!Schema::hasColumn('depenses', 'fournisseur_id')) {
                $table->uuid('fournisseur_id')->nullable()->after('montant_ttc');
                $table->foreign('fournisseur_id')->references('id')->on('fournisseurs')->nullOnDelete();
            }

            if (!Schema::hasColumn('depenses', 'numero_facture')) {
                $table->string('numero_facture')->nullable()->after('fournisseur_id');
            }

            if (!Schema::hasColumn('depenses', 'date_facture')) {
                $table->date('date_facture')->nullable()->after('numero_facture');
            }

            if (!Schema::hasColumn('depenses', 'date_echeance')) {
                $table->date('date_echeance')->nullable()->after('date_facture');
            }

            if (!Schema::hasColumn('depenses', 'mode_paiement_id')) {
                $table->uuid('mode_paiement_id')->nullable()->after('date_echeance');
                $table->foreign('mode_paiement_id')->references('id')->on('mode_de_paiements')->nullOnDelete();
            }

            if (!Schema::hasColumn('depenses', 'statut_paiement')) {
                $table->enum('statut_paiement', [
                    'en_attente',
                    'partiellement_paye',
                    'paye',
                    'annule',
                    'en_retard'
                ])->default('en_attente')->after('mode_paiement_id');
            }

            if (!Schema::hasColumn('depenses', 'date_paiement')) {
                $table->date('date_paiement')->nullable()->after('statut_paiement');
            }

            if (!Schema::hasColumn('depenses', 'reference_paiement')) {
                $table->string('reference_paiement')->nullable()->after('date_paiement');
            }

            if (!Schema::hasColumn('depenses', 'description')) {
                $table->text('description')->nullable()->after('reference_paiement');
            }

            if (!Schema::hasColumn('depenses', 'justificatif_path')) {
                $table->string('justificatif_path')->nullable()->after('description');
            }

            if (!Schema::hasColumn('depenses', 'facture_path')) {
                $table->string('facture_path')->nullable()->after('justificatif_path');
            }

            if (!Schema::hasColumn('depenses', 'notes')) {
                $table->text('notes')->nullable()->after('facture_path');
            }

            if (!Schema::hasColumn('depenses', 'approuve_par')) {
                $table->uuid('approuve_par')->nullable()->after('notes');
                $table->foreign('approuve_par')->references('id')->on('users')->nullOnDelete();
            }

            if (!Schema::hasColumn('depenses', 'date_approbation')) {
                $table->datetime('date_approbation')->nullable()->after('approuve_par');
            }

            if (!Schema::hasColumn('depenses', 'recurrente')) {
                $table->boolean('recurrente')->default(false)->after('date_approbation');
            }

            if (!Schema::hasColumn('depenses', 'frequence_recurrence')) {
                $table->enum('frequence_recurrence', [
                    'mensuelle',
                    'trimestrielle',
                    'semestrielle',
                    'annuelle'
                ])->nullable()->after('recurrente');
            }

            if (!Schema::hasColumn('depenses', 'prochaine_echeance')) {
                $table->date('prochaine_echeance')->nullable()->after('frequence_recurrence');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('depenses', function (Blueprint $table) {
            // Supprimer les nouvelles colonnes
            $table->dropForeign(['fournisseur_id']);
            $table->dropForeign(['mode_paiement_id']);
            $table->dropForeign(['approuve_par']);
            
            $table->dropColumn([
                'numero_depense',
                'categorie_depense',
                'sous_categorie',
                'date_depense',
                'montant_ht',
                'montant_tva',
                'montant_ttc',
                'fournisseur_id',
                'numero_facture',
                'date_facture',
                'date_echeance',
                'mode_paiement_id',
                'statut_paiement',
                'date_paiement',
                'reference_paiement',
                'description',
                'justificatif_path',
                'facture_path',
                'notes',
                'approuve_par',
                'date_approbation',
                'recurrente',
                'frequence_recurrence',
                'prochaine_echeance'
            ]);
        });
    }
};
