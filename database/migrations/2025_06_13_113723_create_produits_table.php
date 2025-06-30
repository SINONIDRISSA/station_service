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
        Schema::create('produits', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('user_id')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->uuid('categorie_id')->nullable();
            $table->foreign('categorie_id')->references('id')->on('categories')->cascadeOnDelete();
            $table->string('nom');
            $table->string('code');
            $table->string('image');
            $table->string('type')->nullable();
            $table->string('prixUnitaire');
            $table->string('prixAchat');
            $table->string('prixVente');
            $table->string('stockMinimum');
            $table->string('margePourcentage');
            $table->string('stockMaximum');
            $table->string('actif');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produits');
    }
};
