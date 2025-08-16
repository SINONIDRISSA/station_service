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
        // Ajouter station_id aux tables financières principales
        $tables = [
            'caisses',
            'mouvement_caisses',
            'transfert_fonds',
            'rapport_journaliers',
            'depenses',
            'ventes',
            'pompes',
            'cuves',
            'livraisons'
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName) && !Schema::hasColumn($tableName, 'station_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->uuid('station_id')->nullable()->after('id');
                    $table->foreign('station_id')->references('id')->on('stations')->nullOnDelete();
                });
            }
        }

        // Ajouter station_id à la table users si elle n'existe pas
        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'station_id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->uuid('station_id')->nullable()->after('secteur_id');
                $table->foreign('station_id')->references('id')->on('stations')->nullOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tables = [
            'users',
            'caisses',
            'mouvement_caisses',
            'transfert_fonds',
            'rapport_journaliers',
            'depenses',
            'ventes',
            'pompes',
            'cuves',
            'livraisons'
        ];

        foreach ($tables as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'station_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropForeign(['station_id']);
                    $table->dropColumn('station_id');
                });
            }
        }
    }
};
