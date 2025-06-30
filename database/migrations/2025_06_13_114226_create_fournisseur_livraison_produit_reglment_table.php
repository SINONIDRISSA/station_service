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
        Schema::create('fournisseur_livraison_produit_reglment', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('fournisseur_id')->references('id')->on('fournisseurs')->cascadeOnDelete();
            $table->foreign('produit_id')->references('id')->on('produits')->cascadeOnDelete();
            $table->string('livraison_id')->nullable();
            $table->string('reglement_id')->nullable();
            $table->string('dateCommande')->nullable();
            $table->decimal('quantiteCommande',12,5)->nullable();
            $table->decimal('quantiteLivraison',12,5)->nullable();
            $table->string('dateLivraison')->nullable();
            $table->decimal('PrixLivraison',12,5)->nullable();
            $table->string('etatCommande')->nullble();
            $table->string('etatLivraison')->nullable();
            $table->string('etatResolu')->nullable();
            $table->string('numeroCommande')->nullable();
            $table->string('bonDeCommande')->nullable();
            $table->string('actif')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fournisseur_livraison_produit_reglment');
    }
};
