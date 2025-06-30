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
        Schema::create('affecter_cuve_pompe_mode_de_paiment', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->Uuid('user_id')->nullable();
            $table->Uuid('cuve_id')->nullable();
            $table->Uuid('pompe_id')->nullable();
            $table->Uuid('equipe_id')->nullable();
            $table->Uuid('mode_de_paiement_id')->nullable();

            $table->string('affecter_id');
            $table->string('dateBranchement');
            $table->string('prixVenteCourant');
            $table->decimal('prix_subvention_etat', 12, 5);
            $table->string('dateFinSubventionEtat');
            $table->string('quantiteTotaleVendue');
            $table->string('index_debut');
            $table->string('index_fin');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affecter_cuve_pompe_mode_de_paiment');
    }
};
