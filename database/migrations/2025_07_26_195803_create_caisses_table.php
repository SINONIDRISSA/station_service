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
        Schema::create('caisses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nom'); // Caisse Principale, Caisse Secondaire, etc.
            $table->text('description')->nullable();
            $table->decimal('solde_initial', 15, 2)->default(0); // Solde de départ
            $table->decimal('solde_actuel', 15, 2)->default(0); // Solde en temps réel
            $table->decimal('limite_maximale', 15, 2)->nullable(); // Limite de sécurité
            $table->decimal('seuil_alerte', 15, 2)->nullable(); // Seuil d'alerte minimum
            $table->string('type_caisse')->default('principale'); // principale, secondaire, coffre_fort, tiroir
            $table->string('localisation')->nullable(); // Bureau manager, Accueil, etc.
            $table->uuid('responsable_id')->nullable(); // Utilisateur responsable
            $table->boolean('active')->default(true);
            $table->json('horaires_acces')->nullable(); // Horaires d'accès à la caisse
            $table->timestamp('derniere_verification')->nullable(); // Dernière vérification/comptage
            $table->uuid('user_creator_id')->nullable();
            $table->timestamps();

            $table->foreign('responsable_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('user_creator_id')->references('id')->on('users')->onDelete('set null');

            $table->index(['type_caisse', 'active']);
            $table->index('responsable_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('caisses');
    }
};
