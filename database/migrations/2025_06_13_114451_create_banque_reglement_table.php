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
        Schema::create('banque_reglement', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('reglement_id')->references('id')->on('reglements')->cascadeOnDelete();
            $table->foreign('banque_id')->references('id')->on('banques')->cascadeOnDelete();
            $table->string('cuve_pompe_modeDePaiment_affecter_vente_id')->nullable();
            $table->string('dateVersement')->nullable();
            $table->decimal('MontantVerse',12,5)->nullable();
            $table->string('actif')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banque_reglement');
    }
};
