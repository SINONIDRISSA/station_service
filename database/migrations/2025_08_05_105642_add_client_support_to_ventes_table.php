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
        Schema::table('ventes', function (Blueprint $table) {
            // Support des clients spéciaux pour facturation
            $table->uuid('client_id')->nullable()->after('mode_de_paiement_id');
            $table->boolean('facturable')->default(false)->after('client_id');
            $table->string('numero_facture')->nullable()->after('facturable');

            // Support multi-modes de paiement
            $table->json('modes_paiement_details')->nullable()->after('numero_facture')
                  ->comment('Détails des différents modes de paiement pour une vente');

            // Prix automatique depuis produit
            $table->boolean('prix_automatique')->default(true)->after('prix_unitaire');

            // Gestion des pertes par le pompiste
            $table->decimal('montant_remis', 15, 2)->nullable()->after('montant_total')
                  ->comment('Montant réellement remis par le pompiste');
            $table->decimal('ecart_montant', 15, 2)->nullable()->after('montant_remis')
                  ->comment('Écart entre montant théorique et remis (perte/gain)');

            // Index
            $table->foreign('client_id')->references('id')->on('clients')->onDelete('set null');
            $table->index(['client_id', 'facturable']);
            // Retirer l'index pompiste_id + date_heure_vente car il existe déjà
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ventes', function (Blueprint $table) {
            $table->dropForeign(['client_id']);
            $table->dropIndex(['client_id', 'facturable']);
            // Pas besoin de supprimer l'index pompiste_id + date_heure_vente car on ne l'a pas créé

            $table->dropColumn([
                'client_id',
                'facturable',
                'numero_facture',
                'modes_paiement_details',
                'prix_automatique',
                'montant_remis',
                'ecart_montant'
            ]);
        });
    }
};
