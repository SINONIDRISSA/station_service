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
        Schema::create('mouvement_caisses', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('numero_mouvement')->unique(); // MC-2024-0001
            $table->uuid('caisse_id');
            
            $table->enum('type_mouvement', [
                'entree',
                'sortie'
            ]);
            
            $table->enum('categorie_mouvement', [
                'vente_carburant',
                'vente_boutique',
                'depot_initial',
                'retrait_banque',
                'paiement_depense',
                'remboursement',
                'correction',
                'transfert_entrant',
                'transfert_sortant',
                'fond_de_caisse',
                'autres'
            ]);
            
            $table->decimal('montant', 15, 2);
            $table->decimal('solde_avant', 15, 2); // Solde avant le mouvement
            $table->decimal('solde_apres', 15, 2); // Solde après le mouvement
            
            $table->date('date_mouvement');
            $table->time('heure_mouvement');
            
            $table->string('reference_externe')->nullable(); // ID de vente, transfert, etc.
            $table->string('type_reference')->nullable(); // vente, transfert, depense, etc.
            
            $table->text('description');
            $table->text('justification')->nullable();
            $table->string('piece_jointe_path')->nullable();
            
            // Mode de paiement pour les mouvements
            $table->uuid('mode_paiement_id')->nullable();
            $table->string('numero_cheque')->nullable();
            $table->string('banque_cheque')->nullable();
            
            // Validation et contrôle
            $table->uuid('effectue_par'); // Utilisateur qui a fait le mouvement
            $table->uuid('valide_par')->nullable(); // Utilisateur qui a validé
            $table->timestamp('date_validation')->nullable();
            $table->boolean('valide')->default(false);
            
            $table->uuid('user_creator_id')->nullable();
            $table->timestamps();

            $table->foreign('caisse_id')->references('id')->on('caisses')->onDelete('cascade');
            $table->foreign('mode_paiement_id')->references('id')->on('mode_de_paiements')->onDelete('set null');
            $table->foreign('effectue_par')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('valide_par')->references('id')->on('users')->onDelete('set null');
            $table->foreign('user_creator_id')->references('id')->on('users')->onDelete('set null');
            
            $table->index(['caisse_id', 'date_mouvement']);
            $table->index(['type_mouvement', 'categorie_mouvement']);
            $table->index(['reference_externe', 'type_reference']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mouvement_caisses');
    }
};
