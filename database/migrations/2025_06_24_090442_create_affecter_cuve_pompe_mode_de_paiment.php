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
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('cuve_id')->references('id')->on('cuves')->cascadeOnDelete();
            $table->foreign('pompe_id')->references('id')->on('pompes')->cascadeOnDelete();
            $table->foreign('equipe_id')->references('id')->on('equipes')->cascadeOnDelete();
            $table->foreign('modeDePaiment_id')->references('id')->on('mode_de_paiements')->cascadeOnDelete();
            $table->string('affecter_id');
            $table->string('dateBranchement');
            $table->string('prixVenteCourant');
            $table->decimal('prix_subvention_etat',12,5);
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
