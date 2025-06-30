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
        Schema::create('cuves', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->uuid('produit_id')->nullable();
            $table->foreign('produit_id')->references('id')->on('produits')->cascadeOnDelete();
            $table->string('nom')->nullable();
            $table->string('numero')->nullable();
            $table->string('capacite')->nullable();
            $table->decimal('quantiteAlerte',12,5)->nullable();
            $table->decimal('quantiteNiveauActuel',12,5)->nullable();
            $table->decimal('quantiteDerniereMesure',12,5)->nullable();
            $table->string('actif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cuves');
    }
};
