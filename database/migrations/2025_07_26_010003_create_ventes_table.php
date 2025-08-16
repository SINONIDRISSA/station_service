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
        Schema::create('ventes', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('pompe_id');
            $table->foreign('pompe_id')->references('id')->on('pompes')->cascadeOnDelete();
            $table->uuid('pompiste_id');
            $table->foreign('pompiste_id')->references('id')->on('users')->cascadeOnDelete();
            $table->uuid('equipe_id');
            $table->foreign('equipe_id')->references('id')->on('equipes')->cascadeOnDelete();
            $table->uuid('produit_id');
            $table->foreign('produit_id')->references('id')->on('produits')->cascadeOnDelete();
            $table->uuid('mode_de_paiement_id');
            $table->foreign('mode_de_paiement_id')->references('id')->on('mode_de_paiements')->cascadeOnDelete();
            $table->uuid('index_pompe_id')->nullable();
            $table->foreign('index_pompe_id')->references('id')->on('index_pompes')->nullOnDelete();
            
            $table->string('numero_vente')->unique()->comment('Numéro unique de la vente');
            $table->datetime('date_heure_vente');
            $table->decimal('quantite', 10, 3)->comment('Quantité en litres');
            $table->decimal('prix_unitaire', 10, 2)->comment('Prix par litre');
            $table->decimal('montant_total', 10, 2)->comment('Montant total de la vente');
            
            // Informations spécifiques selon le mode de paiement
            $table->string('numero_bon')->nullable()->comment('Numéro de bon pour paiement bon');
            $table->string('numero_ticket')->nullable()->comment('Numéro de ticket pour paiement ticket');
            $table->string('numero_carte')->nullable()->comment('Numéro de carte pour paiement carte');
            $table->string('reference_transaction')->nullable()->comment('Référence de transaction');
            
            // Index de la pompe au moment de la vente
            $table->decimal('index_avant_vente', 10, 3)->comment('Index de la pompe avant la vente');
            $table->decimal('index_apres_vente', 10, 3)->comment('Index de la pompe après la vente');
            
            // Informations de validation
            $table->enum('statut', ['en_attente', 'validee', 'annulee'])->default('en_attente');
            $table->uuid('validee_par')->nullable();
            $table->foreign('validee_par')->references('id')->on('users')->nullOnDelete();
            $table->datetime('date_validation')->nullable();
            $table->text('observations')->nullable();
            
            $table->timestamps();
            
            // Index pour optimiser les requêtes
            $table->index(['pompiste_id', 'date_heure_vente']);
            $table->index(['pompe_id', 'date_heure_vente']);
            $table->index(['equipe_id', 'date_heure_vente']);
            $table->index(['produit_id', 'date_heure_vente']);
            $table->index(['mode_de_paiement_id', 'date_heure_vente']);
            $table->index(['statut', 'date_heure_vente']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ventes');
    }
};
