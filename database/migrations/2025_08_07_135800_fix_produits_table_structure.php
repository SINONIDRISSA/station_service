<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('produits', function (Blueprint $table) {
            // Changer les types de colonnes de string à decimal pour les prix
            $table->decimal('prixUnitaire', 10, 2)->nullable()->change();
            $table->decimal('prixAchat', 10, 2)->change();
            $table->decimal('prixVente', 10, 2)->change();
            $table->decimal('margePourcentage', 5, 2)->change();
            
            // Changer les types pour les stocks
            $table->decimal('stockMinimum', 10, 2)->change();
            $table->decimal('stockMaximum', 10, 2)->change();
            
            // Ajouter stockActuel s'il n'existe pas
            if (!Schema::hasColumn('produits', 'stockActuel')) {
                $table->decimal('stockActuel', 10, 2)->default(0)->after('stockMaximum');
            }
            
            // Changer actif en boolean
            $table->boolean('actif')->default(true)->change();
        });

        // Mettre à jour les valeurs existantes où prixUnitaire est null
        DB::table('produits')
            ->whereNull('prixUnitaire')
            ->update(['prixUnitaire' => DB::raw('prixVente')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produits', function (Blueprint $table) {
            // Revenir aux types string (pas recommandé en production)
            $table->string('prixUnitaire')->change();
            $table->string('prixAchat')->change();
            $table->string('prixVente')->change();
            $table->string('margePourcentage')->change();
            $table->string('stockMinimum')->change();
            $table->string('stockMaximum')->change();
            $table->string('actif')->change();
        });
    }
};
