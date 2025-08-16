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
        Schema::create('transfert_fonds', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('numero_transfert')->unique(); // TF-2024-0001
            $table->enum('type_transfert', [
                'caisse_vers_banque',
                'banque_vers_caisse',
                'caisse_vers_caisse',
                'depot_initial',
                'retrait_urgence'
            ]);

            // Source et Destination
            $table->uuid('caisse_source_id')->nullable();
            $table->uuid('banque_source_id')->nullable();
            $table->uuid('caisse_destination_id')->nullable();
            $table->uuid('banque_destination_id')->nullable();

            $table->decimal('montant', 15, 2);
            $table->date('date_transfert');
            $table->time('heure_transfert')->nullable();

            $table->enum('statut', [
                'en_attente',
                'en_cours',
                'valide',
                'rejete',
                'annule'
            ])->default('en_attente');

            $table->string('motif'); // Dépôt journalier, Approvisionnement caisse, etc.
            $table->text('description')->nullable();
            $table->string('reference_bancaire')->nullable(); // Numéro de bordereau
            $table->string('justificatif_path')->nullable(); // Document de preuve

            // Workflow de validation
            $table->uuid('demande_par')->nullable(); // Qui a fait la demande
            $table->uuid('autorise_par')->nullable(); // Qui a autorisé
            $table->uuid('execute_par')->nullable(); // Qui a exécuté
            $table->timestamp('date_demande')->nullable();
            $table->timestamp('date_autorisation')->nullable();
            $table->timestamp('date_execution')->nullable();

            $table->text('notes')->nullable();
            $table->decimal('frais_transfert', 10, 2)->default(0); // Frais bancaires
            $table->uuid('user_creator_id')->nullable();
            $table->timestamps();

            $table->foreign('caisse_source_id')->references('id')->on('caisses')->onDelete('set null');
            $table->foreign('caisse_destination_id')->references('id')->on('caisses')->onDelete('set null');
            $table->foreign('banque_source_id')->references('id')->on('banques')->onDelete('set null');
            $table->foreign('banque_destination_id')->references('id')->on('banques')->onDelete('set null');
            $table->foreign('demande_par')->references('id')->on('users')->onDelete('set null');
            $table->foreign('autorise_par')->references('id')->on('users')->onDelete('set null');
            $table->foreign('execute_par')->references('id')->on('users')->onDelete('set null');
            $table->foreign('user_creator_id')->references('id')->on('users')->onDelete('set null');

            $table->index(['type_transfert', 'statut']);
            $table->index(['date_transfert', 'statut']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transfert_fonds');
    }
};
