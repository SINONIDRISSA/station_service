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
        Schema::table('equipes', function (Blueprint $table) {
            // Vérifier et supprimer les anciennes colonnes si elles existent
            if (Schema::hasColumn('equipes', 'heureDebut')) {
                $table->dropColumn('heureDebut');
            }
            if (Schema::hasColumn('equipes', 'heureFin')) {
                $table->dropColumn('heureFin');
            }
        });

        Schema::table('equipes', function (Blueprint $table) {
            // Ajouter les nouvelles colonnes
            if (!Schema::hasColumn('equipes', 'chef_equipe_id')) {
                $table->uuid('chef_equipe_id')->nullable()->after('nom');
                $table->foreign('chef_equipe_id')->references('id')->on('users')->nullOnDelete();
            }

            if (!Schema::hasColumn('equipes', 'description')) {
                $table->text('description')->nullable()->after('chef_equipe_id');
            }

            if (!Schema::hasColumn('equipes', 'heure_debut')) {
                $table->time('heure_debut')->nullable()->after('description');
            }

            if (!Schema::hasColumn('equipes', 'heure_fin')) {
                $table->time('heure_fin')->nullable()->after('heure_debut');
            }

            if (!Schema::hasColumn('equipes', 'pause_debut')) {
                $table->time('pause_debut')->nullable()->after('heure_fin');
            }

            if (!Schema::hasColumn('equipes', 'pause_fin')) {
                $table->time('pause_fin')->nullable()->after('pause_debut');
            }

            if (!Schema::hasColumn('equipes', 'jours_travail')) {
                $table->json('jours_travail')->nullable()->after('pause_fin');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('equipes', function (Blueprint $table) {
            // Supprimer les nouvelles colonnes
            $table->dropForeign(['chef_equipe_id']);
            $table->dropColumn([
                'chef_equipe_id',
                'description',
                'heure_debut',
                'heure_fin',
                'pause_debut',
                'pause_fin',
                'jours_travail'
            ]);
        });

        Schema::table('equipes', function (Blueprint $table) {
            // Remettre les anciennes colonnes
            $table->string('heureDebut')->nullable();
            $table->string('heureFin')->nullable();
        });
    }
};
