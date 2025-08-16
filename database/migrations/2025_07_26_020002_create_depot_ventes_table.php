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
        Schema::create('depot_ventes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Relations
            $table->uuid('depot_bancaire_id');
            $table->foreign('depot_bancaire_id')->references('id')->on('depots_bancaires')->cascadeOnDelete();
            $table->uuid('vente_id');
            $table->foreign('vente_id')->references('id')->on('ventes')->cascadeOnDelete();
            
            // Informations de la vente dans le dépôt
            $table->decimal('montant_inclus', 12, 2)->comment('Montant de cette vente inclus dans le dépôt');
            $table->text('observations')->nullable();
            
            $table->timestamps();
            
            // Contrainte d'unicité
            $table->unique(['depot_bancaire_id', 'vente_id']);
            
            // Index
            $table->index(['depot_bancaire_id']);
            $table->index(['vente_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('depot_ventes');
    }
};
