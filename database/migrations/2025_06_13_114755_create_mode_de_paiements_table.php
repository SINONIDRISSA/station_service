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
        Schema::create('mode_de_paiements', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // Clé étrangère vers users
            $table->foreignUuid('user_id')->nullable()->constrained()->onDelete('cascade');

            // Colonnes métiers
            $table->string('modeDePaiement_nom');
            $table->string('modeDePaiement_type');
            $table->string('actif');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mode_de_paiements');
    }
};
