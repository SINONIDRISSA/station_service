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
        Schema::table('sessions', function (Blueprint $table) {
            // Supprimer l'ancienne colonne user_id
            $table->dropColumn('user_id');
            
            // Ajouter la nouvelle colonne user_id compatible avec UUID
            $table->uuid('user_id')->nullable()->index()->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sessions', function (Blueprint $table) {
            // Restaurer l'ancienne colonne
            $table->dropColumn('user_id');
            $table->foreignId('user_id')->nullable()->index()->after('id');
        });
    }
};
