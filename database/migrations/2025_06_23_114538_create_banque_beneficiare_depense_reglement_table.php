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
        Schema::create('banque_beneficiare_depense_reglement', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // Clés étrangères avec UUID
            $table->foreignUuid('user_id')->nullable();
            $table->foreignUuid('depense_id')->nullable();
            $table->foreignUuid('banque_id')->nullable();
            $table->foreignUuid('beneficiere_id')->nullable();
            $table->foreignUuid('reglement_id')->nullable();

            // Champs supplémentaires
            $table->date('dateDepense')->nullable();
            $table->date('dateDeSaisie')->nullable();
            $table->string('numeroFacture')->nullable();
            $table->string('justificatifUrl')->nullable();
            $table->decimal('montant', 12, 5)->nullable();
            $table->string('actif')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banque_beneficiare_depense_reglement');
    }
};
