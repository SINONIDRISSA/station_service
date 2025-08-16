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
        Schema::table('pompes', function (Blueprint $table) {
            // Supprimer les anciennes colonnes
            $table->dropColumn([
                'pompe_index_initial',
                'pompe_index_actuel',
                'pompe_prix_unitaire',
                'pompe_derniere_maintenance',
                'actif'
            ]);
        });

        Schema::table('pompes', function (Blueprint $table) {
            // Ajouter les nouvelles colonnes
            $table->string('nom')->after('user_id');
            $table->string('numero')->nullable()->after('nom');
            $table->decimal('indexDebut', 12, 3)->default(0)->after('numero');
            $table->decimal('indexActuel', 12, 3)->default(0)->after('indexDebut');
            $table->string('position')->nullable()->after('indexActuel');
            $table->decimal('debitMaximal', 8, 3)->nullable()->after('position');
            $table->enum('statut', ['active', 'maintenance', 'panne', 'hors_service'])->default('active')->after('debitMaximal');
            $table->date('derniere_maintenance')->nullable()->after('statut');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pompes', function (Blueprint $table) {
            // Supprimer les nouvelles colonnes
            $table->dropColumn([
                'nom',
                'numero',
                'indexDebut',
                'indexActuel',
                'position',
                'debitMaximal',
                'statut',
                'derniere_maintenance'
            ]);
        });

        Schema::table('pompes', function (Blueprint $table) {
            // Remettre les anciennes colonnes
            $table->decimal('pompe_index_initial', 12, 5);
            $table->decimal('pompe_index_actuel', 12, 5);
            $table->decimal('pompe_prix_unitaire', 12, 5);
            $table->string('pompe_derniere_maintenance');
            $table->string('actif');
        });
    }
};
