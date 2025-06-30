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
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('depense_id')->references('id')->on('depenses')->cascadeOnDelete();
            $table->string('banque_id');
            $table->string('beneficiere_id')->nullable();
            $table->string('reglement_id')->nullable();
            $table->string('dateDepense')->nullable();
            $table->string('dateDeSaisie')->nullable();
            $table->string('numeroFacture')->nullable();
            $table->string('justificatifUrl')->nullable();
            $table->string('montant')->nullable();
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
