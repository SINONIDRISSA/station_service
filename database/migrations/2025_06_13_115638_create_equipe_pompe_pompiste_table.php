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
        Schema::create('equipe_pompe_pompiste', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('pompiste_id')->references('id')->on('pompistes')->cascadeOnDelete();
            $table->foreign('pompe_id')->references('id')->on('pompes')->cascadeOnDelete();
            $table->foreign('equipe_id')->references('id')->on('equipes')->cascadeOnDelete();
            $table->string('affectationDateDebutA');
            $table->string('affectationDateFin');
            $table->string('affectationActif');
            $table->string('affectationIndexArrivee');
            $table->string('affectationIndexDepart');
            $table->string('affectationEtatComplet');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipe_pompe_pompiste');
    }
};
