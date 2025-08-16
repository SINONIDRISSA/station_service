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
        Schema::create('clients', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nom');
            $table->string('prenom')->nullable();
            $table->string('raison_sociale')->nullable(); // Pour les entreprises
            $table->enum('type', ['particulier', 'entreprise'])->default('particulier');
            $table->string('telephone')->nullable();
            $table->string('email')->nullable();
            $table->text('adresse')->nullable();
            $table->string('numero_contribuable')->nullable(); // IFU/RCCM pour entreprises
            $table->decimal('credit_limite', 15, 2)->default(0); // Limite de crédit
            $table->decimal('solde_compte', 15, 2)->default(0); // Solde actuel
            $table->boolean('actif')->default(true);
            $table->text('observations')->nullable();
            $table->uuid('station_id');
            $table->timestamps();

            $table->foreign('station_id')->references('id')->on('stations')->onDelete('cascade');
            $table->index(['type', 'actif']);
            $table->index('station_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
