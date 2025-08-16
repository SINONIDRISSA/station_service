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
        // Cette migration nettoie les redondances créées par des migrations multiples
        // Les champs recette_theorique, recette_remise, ecart_recette existent déjà
        // dans la migration de base, donc on s'assure qu'ils ne sont ajoutés qu'une fois

        Schema::table('index_pompes', function (Blueprint $table) {
            // Ajouter seulement les champs qui n'existent pas encore
            if (!Schema::hasColumn('index_pompes', 'detail_paiements_remis')) {
                $table->json('detail_paiements_remis')->nullable()
                      ->comment('Détail des espèces, bons, cartes remis par le pompiste');
            }

            if (!Schema::hasColumn('index_pompes', 'valide_par')) {
                $table->uuid('valide_par')->nullable();
                $table->foreign('valide_par')->references('id')->on('users')->onDelete('set null');
            }

            if (!Schema::hasColumn('index_pompes', 'date_validation')) {
                $table->timestamp('date_validation')->nullable();
            }

            if (!Schema::hasColumn('index_pompes', 'commentaire_validation')) {
                $table->text('commentaire_validation')->nullable();
            }
        });

        // Ajouter les index s'ils n'existent pas
        try {
            Schema::table('index_pompes', function (Blueprint $table) {
                $table->index(['statut', 'date_service'], 'idx_statut_date_service');
                $table->index(['pompiste_id', 'statut'], 'idx_pompiste_statut');
            });
        } catch (\Exception $e) {
            // Index déjà existants
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('index_pompes', function (Blueprint $table) {
            // Nettoyer seulement les éléments ajoutés par cette migration
            try {
                $table->dropIndex('idx_statut_date_service');
                $table->dropIndex('idx_pompiste_statut');
            } catch (\Exception $e) {}

            // Supprimer les champs s'ils existent
            if (Schema::hasColumn('index_pompes', 'valide_par')) {
                $table->dropForeign(['valide_par']);
                $table->dropColumn('valide_par');
            }

            $columnsToRemove = ['detail_paiements_remis', 'date_validation', 'commentaire_validation'];
            foreach ($columnsToRemove as $column) {
                if (Schema::hasColumn('index_pompes', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
