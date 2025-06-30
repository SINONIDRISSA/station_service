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

            $table->Uuid('user_id')->nullable();
            $table->Uuid('pompiste_id')->nullable();
            $table->Uuid('pompe_id')->nullable();
            $table->Uuid('equipe_id')->nullable();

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
